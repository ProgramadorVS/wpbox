<?php

namespace Modules\Wpbox\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Wpbox\Models\Template;
use Modules\Wpbox\Traits\Whatsapp;

class TemplatesController extends Controller
{
    use Whatsapp;

    /**
     * Provide class.
     */
    private $provider = Template::class;

    /**
     * Web RoutePath for the name of the routes.
     */
    private $webroute_path = 'templates.';

    /**
     * View path.
     */
    private $view_path = 'wpbox::templates.';

    /**
     * Parameter name.
     */
    private $parameter_name = 'templates';

    /**
     * Title of this crud.
     */
    private $title = 'plantilla';

    /**
     * Title of this crud in plural.
     */
    private $titlePlural = 'plantillas';

    public function index(Request $request)
    {
        $this->authChecker();

        $company = $this->getCompany();
        if ($company->getConfig('whatsapp_webhook_verified', 'no') != 'yes' || $company->getConfig('whatsapp_settings_done', 'no') != 'yes') {
            return redirect(route('whatsapp.setup'));
        }

        $nameFilter = trim((string) $request->query('name', ''));
        $statusFilter = trim((string) $request->query('status', ''));
        $categoryFilter = trim((string) $request->query('category', ''));
        $hasFilters = ($nameFilter !== '' || $statusFilter !== '' || $categoryFilter !== '');

        // Sincronizar antes de consultar cuando se pide refresh o en la carga inicial sin filtros/paginación
        if ($request->query('refresh') === 'yes' || (! $hasFilters && ! $request->filled('page'))) {
            try {
                $this->loadTemplatesFromWhatsApp();
            } catch (\Throwable $th) {
                Log::error('Error cargando Plantillas desde WhatsApp API', [
                    'status' => $th->getCode(),
                    'message' => $th->getMessage(),
                ]);
            }
        }

        // KPIs globales de plantillas de la compañía (1 sola consulta GROUP BY)
        $statusCounts = $this->provider::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $approvedCount = (int) ($statusCounts['APPROVED'] ?? 0);
        $rejectedCount = (int) ($statusCounts['REJECTED'] ?? 0);
        $totalCount = (int) array_sum($statusCounts);
        $pendingCount = max(0, $totalCount - $approvedCount - $rejectedCount);

        $query = $this->provider::orderBy('name', 'asc');

        if ($nameFilter !== '') {
            $query->where(function ($q) use ($nameFilter) {
                $q->where('name', 'like', '%'.$nameFilter.'%')
                    ->orWhere('components', 'like', '%'.$nameFilter.'%');
            });
        }

        if ($statusFilter !== '') {
            if ($statusFilter === 'PENDING') {
                $query->whereNotIn('status', ['APPROVED', 'REJECTED']);
            } else {
                $query->where('status', $statusFilter);
            }
        }

        if ($categoryFilter !== '') {
            $query->where('category', $categoryFilter);
        }

        $perPage = (int) $company->getConfig('company_paginate', config('settings.paginate', 20));
        $perPage = $perPage >= 5 ? min($perPage, 200) : 20;

        $items = $query->paginate($perPage)->appends($request->query());

        $setup = [
            'title' => __('crud.item_managment', ['item' => __($this->titlePlural)]),
            'iscontent' => true,
            'tpl_sync_link' => route($this->webroute_path.'load'),
            'tpl_sync_name' => __('Sincronizar Plantillas'),
            'tpl_meta_link' => 'https://business.facebook.com/wa/manage/message-templates/',
            'tpl_meta_name' => __('WhatsApp Manager'),
            'tpl_create_link' => route($this->webroute_path.'create'),
            'tpl_create_name' => __('Crear Plantilla'),
            'kpis' => [
                'total' => $totalCount,
                'approved' => $approvedCount,
                'pending' => $pendingCount,
                'rejected' => $rejectedCount,
            ],
            'contact_template_id' => trim((string) $company->getConfig('whatsapp_contact_template_id', '')),
            'items' => $items,
            'item_names' => $this->titlePlural,
            'webroute_path' => $this->webroute_path,
            'fields' => [],
            'custom_table' => true,
            'parameter_name' => $this->parameter_name,
            'parameters' => $hasFilters,
        ];

        return view($this->view_path.'index', ['setup' => $setup]);
    }

    /**
     * Auth checker function for the crud.
     */
    private function authChecker()
    {
        $this->ownerAndClientOnly();
    }

    public function loadTemplates()
    {
        if ($this->loadTemplatesFromWhatsApp()) {
            return redirect()->route($this->webroute_path.'index')->withStatus(__('crud.item_has_been_updated', ['item' => __($this->titlePlural)]));
        } else {
            return redirect()->route($this->webroute_path.'index')->withStatus(__('crud.error', ['error' => 'Error']));
        }
    }

    public function create()
    {
        $this->authChecker();

        $languages = 'Español (MEX),es_MX';
        $languages = explode(',', $languages);
        $languages = array_chunk($languages, 2);

        return view($this->view_path.'create', ['languages' => $languages, 'isDemo' => config('settings.is_demo', false)]);
    }

    public function submit(Request $request)
    {
        $this->authChecker();
        $result = $this->submitWhatsAppTemplate($request->all());

        if ($result['status'] == 200) {
            return response()->json(['status' => 'success']);
        } else {
            return response()->json(['status' => 'error', 'response' => $result]);
        }
    }

    public function uploadImage(Request $request)
    {
        $this->authChecker();
        try {
            $handle = $this->uploadDocumentToFacebook($request->imageupload);
            $imageURL = $this->saveDocument('media', $request->imageupload);

            return response()->json(['status' => 'success', 'url' => $imageURL, 'handle' => $handle]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'response' => $e->getMessage()]);
        }
    }

    public function uploadVideo(Request $request)
    {
        $this->authChecker();
        try {
            $handle = $this->uploadDocumentToFacebook($request->videoupload);
            $videoURL = $this->saveDocument('media', $request->videoupload);

            return response()->json(['status' => 'success', 'url' => $videoURL, 'handle' => $handle]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'response' => $e->getMessage()]);
        }
    }

    public function uploadPdf(Request $request)
    {
        $this->authChecker();
        try {
            $handle = $this->uploadDocumentToFacebook($request->pdfupload);
            $pdfURL = $this->saveDocument('media', $request->pdfupload);

            return response()->json(['status' => 'success', 'url' => $pdfURL, 'handle' => $handle]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'response' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        $this->authChecker();

        if (config('settings.is_demo', false)) {
            return redirect()->route($this->webroute_path.'index', ['refresh' => 'yes'])->withStatus(__('crud.error', ['error' => 'Disabled in demo']));
        }

        $item = $this->provider::withoutGlobalScopes()->find($id);
        if ($item) {
            $result = $this->deleteWhatsAppTemplate($item->name);
            if ($result['status'] == 200) {
                return redirect()->route($this->webroute_path.'index', ['refresh' => 'yes'])->withStatus(__('crud.item_has_been_deleted', ['item' => __($this->title)]));
            } else {
                return redirect()->route($this->webroute_path.'index', ['refresh' => 'yes'])->withStatus(__('crud.error', ['error' => 'Error']));
            }
        } else {
            return redirect()->route($this->webroute_path.'index', ['refresh' => 'yes'])->withStatus(__('crud.error', ['error' => 'Error']));
        }
    }
}
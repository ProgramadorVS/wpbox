<?php

namespace Modules\Embedwhatsapp\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Embedwhatsapp\Models\Whatsappwidget;

class Main extends Controller
{
    public function index(Request $request)
    {
        $widget = Whatsappwidget::where('id', $request->id)->first();
        if (! $widget) {
            return response()->json(['error' => 'Widget no encontrado'], 404);
        }

        $imageLink = $widget->getImageLinkAttribute();
        $data = $widget->toArray();

        $data['message'] = $data['widget_text'];
        $data['url'] = rtrim((string) config('app.url'), '/').'/uploads/default/wpbox/widget/';
        $data['logo'] = $imageLink ? rtrim((string) config('app.url'), '/').$imageLink : '';
        $cleanPhone = preg_replace('/\D+/', '', (string) ($data['phone_number'] ?? ''));
        $data['chatlink'] = 'https://wa.me/'.$cleanPhone;

        return response()
            ->view('embedwhatsapp::dynamic_js', $data)
            ->header('Content-Type', 'application/javascript; charset=UTF-8');
    }

    private function generateRandomString(int $length = 10): string
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }

        return $randomString;
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'phone_number' => 'required|string|max:30',
            'header_text' => 'required|string|max:120',
            'header_subtext' => 'required|string|max:120',
            'widget_text' => 'required|string|max:500',
            'button_text' => 'required|string|max:80',
            'widget_type' => 'required|in:1,2',
            'input_field_placeholder' => 'nullable|string|max:120',
            'button_color' => 'required|string|max:20',
            'header_color' => 'required|string|max:20',
            'logo' => 'nullable|image|max:4096',
        ], [
            'phone_number.required' => 'El número de WhatsApp es obligatorio.',
            'header_text.required' => 'El título de la cabecera es obligatorio.',
            'header_subtext.required' => 'El subtítulo de la cabecera es obligatorio.',
            'widget_text.required' => 'El mensaje de bienvenida es obligatorio.',
            'button_text.required' => 'El texto del botón es obligatorio.',
            'logo.image' => 'El logo debe ser una imagen válida (PNG, JPG o WEBP).',
        ]);

        $company = $this->getCompany();
        if (! $company) {
            abort(403, 'No se encontró la empresa asociada a tu cuenta.');
        }

        $widget = Whatsappwidget::where('company_id', $company->id)->first();
        if (! $widget) {
            $widget = new Whatsappwidget();
            $widget->id = $this->generateRandomString(10);
            $widget->company_id = $company->id;
        }

        $widget->phone_number = trim($validatedData['phone_number']);
        $widget->header_text = trim($validatedData['header_text']);
        $widget->header_subtext = trim($validatedData['header_subtext']);
        $widget->widget_text = trim($validatedData['widget_text']);
        $widget->button_text = trim($validatedData['button_text']);
        $widget->widget_type = (string) $validatedData['widget_type'];
        $widget->input_field_placeholder = trim((string) ($validatedData['input_field_placeholder'] ?? '')) ?: 'Escribe tu mensaje...';
        $widget->button_color = $validatedData['button_color'];
        $widget->header_color = $validatedData['header_color'];
        $widget->company_id = $company->id;

        if ($request->hasFile('logo')) {
            $widget->logo = $this->saveImageVersions(
                'uploads/companies/',
                $request->file('logo'),
                [
                    ['name' => 'large'],
                ]
            );
        }

        $widget->save();

        return redirect()
            ->route('admin.apps.company', ['tab' => 'web_widget'])
            ->withStatus('Widget Web de WhatsApp guardado correctamente.');
    }

    public function edit()
    {
        return redirect()->route('admin.apps.company', ['tab' => 'web_widget']);
    }
}
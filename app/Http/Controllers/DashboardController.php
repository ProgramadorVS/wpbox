<?php

namespace App\Http\Controllers;

use Akaunting\Module\Facade as Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\App;

class DashboardController extends Controller
{
    public function dashboard($lang = null)
    {
        if (config('settings.ownerAdmin', 'default') != 'default' && auth()->user()->hasRole('owner')) {
            return redirect()->route(config('settings.ownerAdmin'));
        }

        $locale = 'es';
        App::setLocale($locale);
        session(['applocale_change' => $locale]);

        $dataToDisplay = [
            'locale' => $locale,
        ];

        foreach (config('global.modulesWithDashboardInfo') as $moduleWithDashboardInfo) {
            $generatedClass = Module::get($moduleWithDashboardInfo)->get('nameSpace').'\Http\Controllers\DashboardController';
            $dataFromModule = (new $generatedClass())->index();
            if ($dataFromModule != null) {
                if ($dataFromModule instanceof RedirectResponse) {
                    return $dataFromModule;
                }
                $dataToDisplay[$moduleWithDashboardInfo] = $dataFromModule;
            }
        }

        $currentUser = auth()->user();

        if (isset($_GET['task_done'])) {
            $currentUser->setConfig('task_done_'.$_GET['task_done'], true);
        }

        $taskToBeDone = [];

        if ($currentUser->hasRole('admin')) {
            for ($i = 1; $i < 7; $i++) {
                if (config('settings.task_'.$i, null)) {
                    if (! $currentUser->getConfig('task_done_'.$i, false)) {
                        array_push($taskToBeDone, [
                            'task' => config('settings.task_'.$i, ''),
                            'id' => $i,
                            'task_docs' => config('settings.task_'.$i.'_docs', ''),
                            'task_info' => str_replace('{url}', config('app.url'), config('settings.task_'.$i.'_info', '')),
                        ]);
                    }
                }
            }
        }
        $dataToDisplay['tasks'] = $taskToBeDone;

        $response = new \Illuminate\Http\Response(view('dashboard::index', $dataToDisplay));
        $response->withCookie(cookie('lang', $locale, 120));

        return $response;
    }
}
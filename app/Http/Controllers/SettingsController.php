<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Image;

class SettingsController extends Controller
{
    protected $imagePath = '/uploads/settings/';

    private function validateAccess()
    {
        if (!auth()->user()->hasRole('admin')) {
            abort(404);
        }
    }

    /**
     * Lee los valores reales directo del archivo .env para evitar valores viejos en memoria.
     */
    private function readEnvFile(): array
    {
        $envFile = app()->environmentFilePath();
        $values = [];

        if (!file_exists($envFile)) {
            return $values;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }

            [$key, $val] = explode('=', $trimmed, 2);
            $key = trim($key);
            $val = trim($val);

            // Quitar comillas envolventes si existen
            if ((str_starts_with($val, '"') && str_ends_with($val, '"')) ||
                (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
                $val = substr($val, 1, -1);
            }

            $values[$key] = $val;
        }

        return $values;
    }

    /**
     * Carga la estructura limpia de configuración desde config/config.php.
     */
    public function getCurrentEnv(): array
    {
        $envConfigs = config('config.env', []);
        $liveEnv = $this->readEnvFile();
        $envMerged = [];

        foreach ($envConfigs as $group) {
            if (empty($group) || empty($group['fields'])) {
                continue;
            }

            $mergedFields = [];
            foreach ($group['fields'] as $field) {
                $key = $field['key'];
                $currentValue = array_key_exists($key, $liveEnv)
                    ? $liveEnv[$key]
                    : env($key, $field['value'] ?? '');

                $mergedFields[] = [
                    'ftype' => $field['ftype'] ?? 'input',
                    'type' => $field['type'] ?? 'text',
                    'key' => $key,
                    'id' => 'env[' . $key . ']',
                    'name' => !empty($field['title']) ? $field['title'] : $key,
                    'placeholder' => $field['placeholder'] ?? '',
                    'value' => $currentValue,
                    'required' => false,
                    'separator' => $field['separator'] ?? null,
                    'additionalInfo' => $field['help'] ?? null,
                    'data' => $field['data'] ?? [],
                ];
            }

            $envMerged[] = [
                'name' => $group['name'],
                'slug' => $group['slug'],
                'icon' => $group['icon'] ?? 'bi bi-sliders',
                'fields' => $mergedFields,
            ];
        }

        return $envMerged;
    }

    /**
     * Muestra la pantalla de configuración del sistema.
     */
    public function index(Request $request)
    {
        if (!auth()->user()->hasRole('admin')) {
            return redirect()->route('dashboard')->withStatus('Sin acceso.');
        }

        $liveEnv = $this->readEnvFile();
        $siteLogo = $liveEnv['LOGO_URL'] ?? config('settings.logo', '/uploads/settings/logo.jpg');
        $favicon = '/apple-touch-icon.png';

        $addVersion = function ($url) {
            if (empty($url)) {
                return '';
            }
            $path = parse_url($url, PHP_URL_PATH) ?: $url;
            $cleanPath = ltrim(preg_replace('#^/public/#', '/', $path), '/');
            $fullPath = public_path($cleanPath);
            $v = file_exists($fullPath) ? filemtime($fullPath) : time();
            return $url . (str_contains($url, '?') ? '&' : '?') . 'v=' . $v;
        };

        return view('settings.index', [
            'envConfigs' => $this->getCurrentEnv(),
            'siteLogoUrl' => $addVersion($siteLogo),
            'faviconUrl' => $addVersion($favicon),
            'activeTab' => session('active_tab', $request->get('tab', 'setup')),
        ]);
    }

    /**
     * Actualiza las variables en el archivo .env de forma segura (por línea exacta).
     */
    public function setEnvironmentValue(array $values): bool
    {
        $envFile = app()->environmentFilePath();
        if (!file_exists($envFile)) {
            return false;
        }

        $content = file_get_contents($envFile);
        $content = str_replace("\r\n", "\n", $content);

        foreach ($values as $envKey => $envValue) {
            $envKey = trim((string) $envKey);
            if ($envKey === '') {
                continue;
            }

            $raw = (string) ($envValue ?? '');
            $needsQuotes = preg_match('/[\s#"\'\$]/', $raw) === 1;
            $formattedValue = $needsQuotes
                ? '"' . str_replace('"', '\"', $raw) . '"'
                : $raw;

            $pattern = '/^' . preg_quote($envKey, '/') . '=.*$/m';
            $replacement = $envKey . '=' . $formattedValue;

            if (preg_match($pattern, $content)) {
                $content = preg_replace($pattern, $replacement, $content, 1);
            } else {
                $content = rtrim($content, "\n") . "\n" . $replacement . "\n";
            }
        }

        return file_put_contents($envFile, $content) !== false;
    }

    /**
     * Guarda cambios de configuración e imágenes del administrador.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $this->validateAccess();

        if (config('settings.is_demo')) {
            return redirect()->route('admin.settings.index')
                ->withStatus('No se permite modificar la configuración en modo DEMO.');
        }

        $activeTab = $request->input('active_tab', 'setup');
        $envs = $request->input('env', []);

        // Normalizar checkboxes booleanos (si no vienen marcados, guardar false)
        $boolKeys = ['APP_DEBUG', 'DISABLE_LANDING'];
        foreach ($boolKeys as $boolKey) {
            $val = $envs[$boolKey] ?? null;
            $envs[$boolKey] = ($val === 'true' || $val === '1' || $val === 'on' || $val === true) ? 'true' : 'false';
        }

        // Subir Logo del Administrador con nombre único (elimina caché del navegador al instante)
        if ($request->hasFile('site_logo')) {
            $request->validate([
                'site_logo' => ['image', 'max:4096'],
            ]);

            $uploadDir = public_path(trim($this->imagePath, '/'));
            if (!File::exists($uploadDir)) {
                File::makeDirectory($uploadDir, 0755, true);
            }

            $logoFile = $request->file('site_logo');
            $ext = strtolower($logoFile->getClientOriginalExtension() ?: 'png');
            $newFilename = 'site_logo_' . time() . '.' . $ext;
            $logoFile->move($uploadDir, $newFilename);

            $envs['LOGO_URL'] = $this->imagePath . $newFilename;
        }

        // Subir Favicon (genera los tamaños estándar)
        if ($request->hasFile('favicons')) {
            $request->validate([
                'favicons' => ['image', 'max:4096'],
            ]);

            $realPath = $request->file('favicons')->getRealPath();
            Image::make($realPath)->fit(512, 512)->save(public_path('android-chrome-512x512.png'));
            Image::make($realPath)->fit(192, 192)->save(public_path('android-chrome-192x192.png'));
            Image::make($realPath)->fit(150, 150)->save(public_path('mstile-150x150.png'));
            Image::make($realPath)->fit(120, 120)->save(public_path('apple-touch-icon.png'));
            Image::make($realPath)->fit(32, 32)->save(public_path('favicon-32x32.png'));
            Image::make($realPath)->fit(16, 16)->save(public_path('favicon-16x16.png'));
        }

        if (!empty($envs)) {
            $this->setEnvironmentValue($envs);
        }

        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Cache::flush();

        return redirect()
            ->route('admin.settings.index')
            ->with('active_tab', $activeTab)
            ->withStatus('Configuración actualizada correctamente.');
    }

    public function create() {}
    public function store(Request $request) {}
    public function show(int $id) {}
    public function edit(int $id) {}
    public function destroy(int $id) {}

    public function landing(): View
    {
        $locale = Cookie::get('lang') ? Cookie::get('lang') : config('settings.app_locale');
        if (isset($_GET['lang'])) {
            app()->setLocale($_GET['lang']);
            $locale = $_GET['lang'];
            session(['applocale_change' => $_GET['lang']]);
        }

        $this->validateAccess();

        $availableLanguagesENV = config('settings.front_languages');
        $exploded = explode(',', $availableLanguagesENV);
        $availableLanguages = [];
        for ($i = 0; $i < count($exploded); $i += 2) {
            if (isset($exploded[$i + 1])) {
                $availableLanguages[$exploded[$i]] = $exploded[$i + 1];
            }
        }

        $sections = [];
        $landingPageFunctions = explode(',', config('settings.landing_page_functions'));
        $landingPageTitles = explode(',', config('settings.landing_page_titles'));
        foreach ($landingPageFunctions as $key => $value) {
            if (isset($landingPageTitles[$key])) {
                $sections[$landingPageTitles[$key]] = $value;
            }
        }

        return view('settings.landing.index', [
            'sections' => $sections,
            'locale' => $locale,
            'availableLanguages' => $availableLanguages,
            'currentLanguage' => strtoupper(config('app.locale', 'ES')),
        ]);
    }
}
<?php

namespace App\Services\Ai;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AudioMediaLoader
{
    public const MAX_BYTES = 5242880; // 5 MB (~3 a 5 min de audio WhatsApp)

    /**
     * Carga el archivo de audio desde disco local o URL pública y devuelve mime_type + base64.
     *
     * @return array{ok: bool, mime_type?: string, data?: string, size?: int, error?: string}
     */
    public function loadForGemini(string $audioUrl): array
    {
        $url = trim($audioUrl);
        if ($url === '') {
            return ['ok' => false, 'error' => 'URL de audio vacía.'];
        }

        try {
            $binary = null;
            $detectedMime = null;

            // 1. Intentar lectura directa en disco si apunta a /uploads/media/
            $path = (string) parse_url($url, PHP_URL_PATH);
            if ($path !== '' && str_contains($path, '/uploads/media/')) {
                $relative = ltrim(substr($path, strpos($path, '/uploads/media/')), '/');
                $localPath = public_path($relative);

                if (is_file($localPath) && is_readable($localPath)) {
                    $size = filesize($localPath);
                    if ($size === false || $size === 0) {
                        return ['ok' => false, 'error' => 'El archivo de audio está vacío.'];
                    }
                    if ($size > self::MAX_BYTES) {
                        return ['ok' => false, 'error' => 'El audio excede el tamaño máximo permitido (5 MB).'];
                    }

                    $binary = file_get_contents($localPath);
                    $detectedMime = $this->detectMimeFromPath($localPath);
                }
            }

            // 2. Respaldo vía HTTP (ej. almacenamiento en S3)
            if ($binary === null) {
                $response = Http::timeout(20)->get($url);
                if (! $response->successful()) {
                    return ['ok' => false, 'error' => 'No se pudo descargar el audio (HTTP '.$response->status().').'];
                }

                $binary = $response->body();
                if ($binary === '' || strlen($binary) === 0) {
                    return ['ok' => false, 'error' => 'El audio descargado está vacío.'];
                }
                if (strlen($binary) > self::MAX_BYTES) {
                    return ['ok' => false, 'error' => 'El audio excede el tamaño máximo permitido (5 MB).'];
                }

                $headerMime = $response->header('Content-Type');
                $detectedMime = $this->normalizeMime($headerMime, $path);
            }

            return [
                'ok' => true,
                'mime_type' => $detectedMime ?: 'audio/ogg',
                'data' => base64_encode((string) $binary),
                'size' => strlen((string) $binary),
            ];
        } catch (\Throwable $e) {
            Log::error('[GEMINI][AUDIO] Error cargando audio para Gemini', [
                'url' => $url,
                'error' => $e->getMessage(),
            ]);

            return ['ok' => false, 'error' => 'Error interno leyendo el audio.'];
        }
    }

    private function detectMimeFromPath(string $localPath): string
    {
        if (function_exists('mime_content_type')) {
            $mime = @mime_content_type($localPath);
            if (is_string($mime) && $mime !== '' && $mime !== 'application/octet-stream') {
                return $this->normalizeMime($mime, $localPath);
            }
        }

        return $this->normalizeMime(null, $localPath);
    }

    private function normalizeMime(?string $mime, string $pathOrUrl): string
    {
        $clean = strtolower(trim(explode(';', (string) $mime)[0]));

        if (in_array($clean, ['audio/ogg', 'audio/mpeg', 'audio/mp3', 'audio/mp4', 'audio/aac', 'audio/wav', 'audio/amr', 'audio/webm'], true)) {
            return $clean === 'audio/mp3' ? 'audio/mpeg' : $clean;
        }

        if ($clean === 'application/ogg' || $clean === 'video/ogg') {
            return 'audio/ogg';
        }

        $ext = strtolower(pathinfo($pathOrUrl, PATHINFO_EXTENSION));

        return match ($ext) {
            'ogg', 'oga', 'opus' => 'audio/ogg',
            'mp3' => 'audio/mpeg',
            'm4a', 'mp4', 'aac' => 'audio/mp4',
            'wav' => 'audio/wav',
            'amr' => 'audio/amr',
            default => 'audio/ogg',
        };
    }
}
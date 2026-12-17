<?php

namespace App\Services\Ai\Providers;

use App\Contracts\AiProviderInterface;
use App\Services\Ai\DTOs\AiTurnRequest;
use App\Services\Ai\DTOs\AiTurnResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiProvider implements AiProviderInterface
{
    public const DEFAULT_MODEL = 'gemini-3.5-flash-lite';

    private const BASE_URL = 'https://generativelanguage.googleapis.com/v1beta/models/';

    public function getProviderName(): string
    {
        return 'gemini';
    }

    /**
     * Resuelve la API Key soportando almacenamiento cifrado (Crypt) y texto plano retrocompatible.
     */
    public static function resolveApiKey(?string $storedValue): string
    {
        $raw = trim((string) $storedValue);
        if ($raw === '') {
            return '';
        }

        try {
            return trim(Crypt::decryptString($raw));
        } catch (\Throwable $e) {
            return $raw;
        }
    }

    public function generateTurn(AiTurnRequest $request): AiTurnResponse
    {
        $apiKey = self::resolveApiKey($request->apiKey);
        if ($apiKey === '') {
            return new AiTurnResponse(
                ok: false,
                errorMessage: 'La compañía no tiene configurada la clave gemini_api_key.'
            );
        }

        $model = trim($request->model) !== '' ? trim($request->model) : self::DEFAULT_MODEL;
        $endpoint = self::BASE_URL.rawurlencode($model).':generateContent';

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $request->systemPrompt],
                ],
            ],
            'contents' => $this->normalizeContents($request->contents),
            'generationConfig' => [
                'temperature' => $request->temperature,
                'maxOutputTokens' => $request->maxOutputTokens,
            ],
        ];

        if (! empty($request->toolDeclarations)) {
            $payload['tools'] = [
                [
                    'function_declarations' => $request->toolDeclarations,
                ],
            ];
            $payload['tool_config'] = [
                'function_calling_config' => [
                    'mode' => 'AUTO',
                ],
            ];
        }

        try {
$response = Http::connectTimeout(10)
    ->timeout(25)
    ->withOptions([
        'curl' => [
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
        ],
    ])
    ->retry(1, 500)
    ->withHeaders([
        'x-goog-api-key' => $apiKey,
        'Content-Type' => 'application/json',
    ])
    ->post($endpoint, $payload);
            if (! $response->successful()) {
                $body = $response->json();
                $errMsg = $body['error']['message'] ?? ('HTTP '.$response->status());

                Log::error('[GEMINI] Error en API generateContent', [
                    'model' => $model,
                    'status' => $response->status(),
                    'error' => $errMsg,
                ]);

                return new AiTurnResponse(
                    ok: false,
                    errorMessage: 'Error Gemini API: '.$errMsg
                );
            }

            $json = $response->json() ?? [];
            $candidate = $json['candidates'][0] ?? null;

            if (! is_array($candidate)) {
                $blockReason = $json['promptFeedback']['blockReason'] ?? 'Sin candidatos en respuesta';

                return new AiTurnResponse(
                    ok: false,
                    errorMessage: 'Gemini no devolvió respuesta válida ('.$blockReason.').'
                );
            }

            $rawModelContent = $candidate['content'] ?? null;
            $parts = is_array($rawModelContent['parts'] ?? null) ? $rawModelContent['parts'] : [];

            $textChunks = [];
            $toolCalls = [];

            foreach ($parts as $part) {
                if (isset($part['text']) && is_string($part['text'])) {
                    $textChunks[] = $part['text'];
                }

                if (isset($part['functionCall']) && is_array($part['functionCall'])) {
                    $fnName = (string) ($part['functionCall']['name'] ?? '');
                    $fnArgs = $part['functionCall']['args'] ?? [];
                    if ($fnName !== '') {
                        $toolCalls[] = [
                            'name' => $fnName,
                            'args' => is_array($fnArgs) ? $fnArgs : [],
                        ];
                    }
                }
            }

            $usage = $json['usageMetadata'] ?? [];

            return new AiTurnResponse(
                ok: true,
                text: trim(implode("\n", $textChunks)),
                toolCalls: $toolCalls,
                rawModelContent: is_array($rawModelContent) ? $rawModelContent : null,
                promptTokens: (int) ($usage['promptTokenCount'] ?? 0),
                completionTokens: (int) ($usage['candidatesTokenCount'] ?? 0),
                totalTokens: (int) ($usage['totalTokenCount'] ?? 0),
                finishReason: isset($candidate['finishReason']) ? (string) $candidate['finishReason'] : null
            );
        } catch (\Throwable $e) {
            Log::error('[GEMINI] Excepción llamando a Gemini API', [
                'model' => $model,
                'error' => $e->getMessage(),
            ]);

            return new AiTurnResponse(
                ok: false,
                errorMessage: 'Excepción de conexión con Gemini: '.$e->getMessage()
            );
        }
    }

    /**
     * Garantiza que los campos protobuf de tipo Struct (como functionCall.args)
     * se serialicen como objeto JSON `{}` y nunca como lista `[]` cuando están vacíos.
     *
     * @param  array<int, array<string, mixed>>  $contents
     * @return array<int, array<string, mixed>>
     */
    private function normalizeContents(array $contents): array
    {
        foreach ($contents as &$content) {
            if (! isset($content['parts']) || ! is_array($content['parts'])) {
                continue;
            }

            foreach ($content['parts'] as &$part) {
                if (! is_array($part)) {
                    continue;
                }

                if (isset($part['functionCall']) && is_array($part['functionCall'])) {
                    $args = $part['functionCall']['args'] ?? [];
                    if (is_array($args) && empty($args)) {
                        $part['functionCall']['args'] = new \stdClass();
                    }
                }

                if (isset($part['functionResponse']) && is_array($part['functionResponse'])) {
                    $resp = $part['functionResponse']['response'] ?? [];
                    if (is_array($resp) && empty($resp)) {
                        $part['functionResponse']['response'] = new \stdClass();
                    }
                }
            }
            unset($part);
        }
        unset($content);

        return $contents;
    }
}
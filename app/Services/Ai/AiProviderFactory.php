<?php

namespace App\Services\Ai;

use App\Contracts\AiProviderInterface;
use App\Services\Ai\Providers\GeminiProvider;

class AiProviderFactory
{
    public function make(?string $provider = 'gemini'): AiProviderInterface
    {
        $key = strtolower(trim((string) $provider));

        return match ($key) {
            'gemini', '' => app(GeminiProvider::class),
            default => app(GeminiProvider::class),
        };
    }
}
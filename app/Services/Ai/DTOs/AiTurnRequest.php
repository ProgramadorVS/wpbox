<?php

namespace App\Services\Ai\DTOs;

class AiTurnRequest
{
    /**
     * @param  array<int, array<string, mixed>>  $contents
     * @param  array<int, array<string, mixed>>  $toolDeclarations
     */
    public function __construct(
        public readonly string $apiKey,
        public readonly string $model,
        public readonly string $systemPrompt,
        public readonly array $contents,
        public readonly array $toolDeclarations = [],
        public readonly float $temperature = 0.2,
        public readonly int $maxOutputTokens = 1024
    ) {
    }
}
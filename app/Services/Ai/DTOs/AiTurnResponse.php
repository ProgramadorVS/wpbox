<?php

namespace App\Services\Ai\DTOs;

class AiTurnResponse
{
    /**
     * @param  array<int, array{name: string, args: array<string, mixed>}>  $toolCalls
     * @param  array<string, mixed>|null  $rawModelContent
     */
    public function __construct(
        public readonly bool $ok,
        public readonly string $text = '',
        public readonly array $toolCalls = [],
        public readonly ?array $rawModelContent = null,
        public readonly int $promptTokens = 0,
        public readonly int $completionTokens = 0,
        public readonly int $totalTokens = 0,
        public readonly ?string $finishReason = null,
        public readonly ?string $errorMessage = null
    ) {
    }

    public function hasToolCalls(): bool
    {
        return ! empty($this->toolCalls);
    }
}
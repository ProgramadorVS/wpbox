<?php

namespace App\Contracts;

use App\Services\Ai\DTOs\AiTurnRequest;
use App\Services\Ai\DTOs\AiTurnResponse;

interface AiProviderInterface
{
    public function getProviderName(): string;

    public function generateTurn(AiTurnRequest $request): AiTurnResponse;
}
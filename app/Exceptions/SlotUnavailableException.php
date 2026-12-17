<?php

namespace App\Exceptions;

use RuntimeException;

class SlotUnavailableException extends RuntimeException
{
    public const REASON_OVERLAP = 'overlap';
    public const REASON_BLOCKED_DAY = 'blocked_day';
    public const REASON_BLOCKED_SLOT = 'blocked_slot';
    public const REASON_OUTSIDE_SCHEDULE = 'outside_schedule';
    public const REASON_VACCINE_NOT_ALLOWED = 'vaccine_not_allowed';
    public const REASON_DUPLICATE_VACCINE = 'duplicate_vaccine';
    public const REASON_INVALID_ENTITY = 'invalid_entity';
    public const REASON_INVALID_TIME = 'invalid_time';

    private string $reasonCode;

    /** @var array<int, array<string, string>> */
    private array $overlapDetails;

    /**
     * @param  array<int, array<string, string>>  $overlapDetails
     */
    public function __construct(
        string $message,
        string $reasonCode = self::REASON_OVERLAP,
        array $overlapDetails = []
    ) {
        parent::__construct($message);
        $this->reasonCode = $reasonCode;
        $this->overlapDetails = $overlapDetails;
    }

    public function getReasonCode(): string
    {
        return $this->reasonCode;
    }

    /**
     * @return array<int, array<string, string>>
     */
    public function getOverlapDetails(): array
    {
        return $this->overlapDetails;
    }

    public function isOverlap(): bool
    {
        return $this->reasonCode === self::REASON_OVERLAP;
    }
}
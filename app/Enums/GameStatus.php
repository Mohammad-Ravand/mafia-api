<?php

namespace App\Enums;

enum GameStatus: int
{
    case WAITING = 1;
    case PROCESSING = 2;
    case ENDED = 3;

    /**
     * Get the label for the game status.
     */
    public function label(): string
    {
        return match ($this) {
            self::WAITING => 'در انتظار',
            self::PROCESSING => 'در حال انجام',
            self::ENDED => 'پایان یافته',
        };
    }

    /**
     * Get the English label for the game status.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::WAITING => 'Waiting',
            self::PROCESSING => 'Processing',
            self::ENDED => 'Ended',
        };
    }

    /**
     * Get all game statuses as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::WAITING->value => self::WAITING->label(),
            self::PROCESSING->value => self::PROCESSING->label(),
            self::ENDED->value => self::ENDED->label(),
        ];
    }

    /**
     * Get all game statuses for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return [
            [
                'value' => self::WAITING->value,
                'label' => self::WAITING->label(),
                'english_label' => self::WAITING->englishLabel(),
            ],
            [
                'value' => self::PROCESSING->value,
                'label' => self::PROCESSING->label(),
                'english_label' => self::PROCESSING->englishLabel(),
            ],
            [
                'value' => self::ENDED->value,
                'label' => self::ENDED->label(),
                'english_label' => self::ENDED->englishLabel(),
            ],
        ];
    }

    /**
     * Check if the game is waiting.
     */
    public function isWaiting(): bool
    {
        return $this === self::WAITING;
    }

    /**
     * Check if the game is processing.
     */
    public function isProcessing(): bool
    {
        return $this === self::PROCESSING;
    }

    /**
     * Check if the game is ended.
     */
    public function isEnded(): bool
    {
        return $this === self::ENDED;
    }

    /**
     * Check if the game can be started.
     */
    public function canBeStarted(): bool
    {
        return $this === self::WAITING;
    }

    /**
     * Check if the game can be ended.
     */
    public function canBeEnded(): bool
    {
        return $this === self::PROCESSING;
    }

    /**
     * Get the next valid status.
     */
    public function next(): ?self
    {
        return match ($this) {
            self::WAITING => self::PROCESSING,
            self::PROCESSING => self::ENDED,
            self::ENDED => null,
        };
    }

    /**
     * Get the badge color for UI representation.
     */
    public function badgeColor(): string
    {
        return match ($this) {
            self::WAITING => 'warning',
            self::PROCESSING => 'primary',
            self::ENDED => 'success',
        };
    }
}

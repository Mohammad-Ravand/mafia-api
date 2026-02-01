<?php

namespace App\Enums;

enum PlayerStatus: int
{
    case PENDING = 1;
    case CONFIRMED = 2;

    /**
     * Get the label for the player status.
     */
    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'در انتظار',
            self::CONFIRMED => 'تایید شده',
        };
    }

    /**
     * Get the English label for the player status.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::CONFIRMED => 'Confirmed',
        };
    }

    /**
     * Get all player statuses as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::PENDING->value => self::PENDING->label(),
            self::CONFIRMED->value => self::CONFIRMED->label(),
        ];
    }

    /**
     * Get all player statuses for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return [
            [
                'value' => self::PENDING->value,
                'label' => self::PENDING->label(),
                'english_label' => self::PENDING->englishLabel(),
            ],
            [
                'value' => self::CONFIRMED->value,
                'label' => self::CONFIRMED->label(),
                'english_label' => self::CONFIRMED->englishLabel(),
            ],
        ];
    }

    /**
     * Check if the player is pending.
     */
    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    /**
     * Check if the player is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this === self::CONFIRMED;
    }

    /**
     * Try to get a PlayerStatus from a value.
     */
    public static function tryFromValue(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}


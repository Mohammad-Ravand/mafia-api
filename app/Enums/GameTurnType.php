<?php

namespace App\Enums;

enum GameTurnType: int
{
    case DAY = 1;
    case NIGHT = 2;

    /**
     * Get the label for the game turn type.
     */
    public function label(): string
    {
        return match ($this) {
            self::DAY => 'روز',
            self::NIGHT => 'شب',
        };
    }

    /**
     * Get the English label for the game turn type.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::DAY => 'Day',
            self::NIGHT => 'Night',
        };
    }

    /**
     * Get all game turn types as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::DAY->value => self::DAY->label(),
            self::NIGHT->value => self::NIGHT->label(),
        ];
    }

    /**
     * Get all game turn types for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return [
            [
                'value' => self::DAY->value,
                'label' => self::DAY->label(),
                'english_label' => self::DAY->englishLabel(),
            ],
            [
                'value' => self::NIGHT->value,
                'label' => self::NIGHT->label(),
                'english_label' => self::NIGHT->englishLabel(),
            ],
        ];
    }

    /**
     * Check if the turn is day.
     */
    public function isDay(): bool
    {
        return $this === self::DAY;
    }

    /**
     * Check if the turn is night.
     */
    public function isNight(): bool
    {
        return $this === self::NIGHT;
    }

    /**
     * Try to get a GameTurnType from a value.
     */
    public static function tryFromValue(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}


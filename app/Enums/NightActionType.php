<?php

namespace App\Enums;

enum NightActionType: int
{
    case KILL = 1;
    case SAVE = 2;

    /**
     * Get the label for the night action type.
     */
    public function label(): string
    {
        return match ($this) {
            self::KILL => 'کشتن',
            self::SAVE => 'نجات',
        };
    }

    /**
     * Get the English label for the night action type.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::KILL => 'Kill',
            self::SAVE => 'Save',
        };
    }

    /**
     * Get all night action types as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::KILL->value => self::KILL->label(),
            self::SAVE->value => self::SAVE->label(),
        ];
    }

    /**
     * Get all night action types for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return [
            [
                'value' => self::KILL->value,
                'label' => self::KILL->label(),
                'english_label' => self::KILL->englishLabel(),
            ],
            [
                'value' => self::SAVE->value,
                'label' => self::SAVE->label(),
                'english_label' => self::SAVE->englishLabel(),
            ],
        ];
    }

    /**
     * Check if the action is kill.
     */
    public function isKill(): bool
    {
        return $this === self::KILL;
    }

    /**
     * Check if the action is save.
     */
    public function isSave(): bool
    {
        return $this === self::SAVE;
    }

    /**
     * Try to get a NightActionType from a value.
     */
    public static function tryFromValue(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}


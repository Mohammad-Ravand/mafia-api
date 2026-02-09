<?php

namespace App\Enums;

enum VoteType: int
{
    case DEFENDING = 1;
    case FINAL = 2;

    /**
     * Get the label for the vote type.
     */
    public function label(): string
    {
        return match ($this) {
            self::DEFENDING => 'دفاع',
            self::FINAL => 'نهایی',
        };
    }

    /**
     * Get the English label for the vote type.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::DEFENDING => 'Defending',
            self::FINAL => 'Final',
        };
    }

    /**
     * Get all vote types as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::DEFENDING->value => self::DEFENDING->label(),
            self::FINAL->value => self::FINAL->label(),
        ];
    }

    /**
     * Get all vote types for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return [
            [
                'value' => self::DEFENDING->value,
                'label' => self::DEFENDING->label(),
                'english_label' => self::DEFENDING->englishLabel(),
            ],
            [
                'value' => self::FINAL->value,
                'label' => self::FINAL->label(),
                'english_label' => self::FINAL->englishLabel(),
            ],
        ];
    }

    /**
     * Check if the vote type is defending.
     */
    public function isDefending(): bool
    {
        return $this === self::DEFENDING;
    }

    /**
     * Check if the vote type is final.
     */
    public function isFinal(): bool
    {
        return $this === self::FINAL;
    }

    /**
     * Try to get a VoteType from a value.
     */
    public static function tryFromValue(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}

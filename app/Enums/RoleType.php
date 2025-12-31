<?php

namespace App\Enums;

enum RoleType: int
{
    case CITIZEN = 1;
    case MAFIA = 2;

    /**
     * Get the label for the role type.
     */
    public function label(): string
    {
        return match ($this) {
            self::CITIZEN => 'شهروند',
            self::MAFIA => 'مافیا',
        };
    }

    /**
     * Get the English label for the role type.
     */
    public function englishLabel(): string
    {
        return match ($this) {
            self::CITIZEN => 'Citizen',
            self::MAFIA => 'Mafia',
        };
    }

    /**
     * Get all role types as an array.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::CITIZEN->value => self::CITIZEN->label(),
            self::MAFIA->value => self::MAFIA->label(),
        ];
    }

    /**
     * Get all role types for select options.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function options(): array
    {
        return array_map(
            fn (self $type) => [
                'value' => $type->value,
                'label' => $type->label(),
                'english_label' => $type->englishLabel(),
            ],
            self::cases()
        );
    }

    /**
     * Try to get a RoleType from a value.
     */
    public static function tryFromValue(?int $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom($value);
    }
}

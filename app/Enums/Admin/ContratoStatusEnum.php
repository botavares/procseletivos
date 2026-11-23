<?php

declare(strict_types=1);

namespace App\Enums\Admin;

enum ContratoStatusEnum: int
{
    case ATIVO      = 1;
    case RESCINDIDO = 2;
    case ADITIVADO  = 3;

    public function label(): string
    {
        return match ($this) {
            self::ATIVO      => 'Ativo',
            self::RESCINDIDO => 'Rescindido',
            self::ADITIVADO  => 'Aditivado',
        };
    }

    public static function options(): array
    {
        $list = [];
        foreach (self::cases() as $case) {
            $list[] = [
                'value' => $case->value,
                'label' => $case->label(),
            ];
        }
        return $list;
    }
}

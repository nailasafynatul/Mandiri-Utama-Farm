<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum PaymentStatus: string implements HasLabel, HasColor {
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Expired = 'expired';
    case Failed = 'failed';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Unpaid => 'Belum Dibayar',
            self::Paid => 'Sudah Dibayar',
            self::Expired => 'Kedaluwarsa',
            self::Failed => 'Gagal',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Unpaid => 'warning',
            self::Paid => 'success',
            self::Expired => 'gray',
            self::Failed => 'danger',
        };
    }
}
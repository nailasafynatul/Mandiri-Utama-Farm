<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Enums\PaymentStatus;
use App\Enums\OrderStatus;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::latest()->limit(5))
            ->heading('Antrean Pesanan Terbaru')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan'),

                TextColumn::make('user.name')
                    ->label('Nama Pembeli'),

                TextColumn::make('total_amount')
                    ->money('IDR')
                    ->label('Total Belanja'),

                TextColumn::make('status')
                    ->label('Logistik'),

                TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (PaymentStatus $state): string => match ($state) {
                        PaymentStatus::Paid => 'success',
                        PaymentStatus::Unpaid => 'warning',
                        PaymentStatus::Failed, PaymentStatus::Expired => 'danger',
                    })
                    ->label('Status Bayar'),

                TextColumn::make('created_at')
                    ->dateTime('d M Y, H:i')
                    ->label('Tanggal'),
            ]);
    }
}
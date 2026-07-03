<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Resources\Orders\OrderResource;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([

                Section::make('Informasi Pelanggan')
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Lengkap'),
                        TextEntry::make('email')
                            ->label('Alamat Email'),
                        TextEntry::make('no_telepon')
                            ->label('No. Telepon')
                            ->placeholder('-'),
                        TextEntry::make('address')
                            ->label('Alamat')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Ringkasan Belanja')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('orders_count')
                            ->label('Total Pesanan')
                            ->state(fn ($record) => number_format($record->orders_count ?? 0, 0, ',', '.')),
                        TextEntry::make('orders_sum_total_amount')
                            ->label('Total Belanja')
                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state ?? 0, 0, ',', '.')),
                        TextEntry::make('created_at')
                            ->label('Terdaftar Sejak')
                            ->dateTime('d M Y'),
                    ]),

                Section::make('Riwayat Pesanan')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('orders')
                            ->label('')
                            ->columns(5)
                            ->schema([
                                TextEntry::make('order_number')
                                    ->label('No. Order')
                                    ->url(fn ($record) => OrderResource::getUrl('view', ['record' => $record]))
                                    ->color('primary'),
                                TextEntry::make('status')
                                    ->label('Status')
                                    ->badge(),
                                TextEntry::make('payment_status')
                                    ->label('Pembayaran')
                                    ->badge(),
                                TextEntry::make('total_amount')
                                    ->label('Total')
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                                TextEntry::make('created_at')
                                    ->label('Tanggal')
                                    ->dateTime('d M Y, H:i'),
                            ]),
                    ]),

            ]);
    }
}

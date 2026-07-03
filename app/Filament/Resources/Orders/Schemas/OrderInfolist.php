<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([

                Section::make('Detail Produk Dipesan')
                    ->columnSpanFull()
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->columns(5)
                            ->schema([
                                ImageEntry::make('product.image_path')
                                    ->label('Foto')
                                    ->size(50)
                                    ->square()
                                    ->getStateUsing(fn ($record) => $record->product?->image_path ? asset('storage/' . $record->product->image_path) : null),
                                TextEntry::make('product.name')
                                    ->label('Nama Produk'),
                                TextEntry::make('price')
                                    ->label('Harga Satuan')
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                                TextEntry::make('quantity')
                                    ->label('Jumlah'),
                                TextEntry::make('subtotal')
                                    ->label('Subtotal')
                                    ->state(fn ($record) => $record->price * $record->quantity)
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                            ]),
                    ]),

                Section::make('Pelanggan & Pemesanan')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Nama Pelanggan'),
                        TextEntry::make('user.address')
                            ->label('Alamat')
                            ->placeholder('-'),
                        TextEntry::make('order_number')
                            ->label('No. Order')
                            ->copyable(),
                        TextEntry::make('created_at')
                            ->label('Tanggal Order')
                            ->dateTime('d M Y, H:i'),
                        TextEntry::make('status')
                            ->label('Status Order')
                            ->badge(),
                        TextEntry::make('payment_status')
                            ->label('Status Pembayaran')
                            ->badge(),
                    ]),

                Section::make('Pembayaran & Pengiriman')
                    ->columnSpan(1)
                    ->schema([
                        TextEntry::make('total_amount')
                            ->label('Total Harga Produk')
                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        TextEntry::make('shipping_cost')
                            ->label('Ongkos Kirim')
                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                        TextEntry::make('grand_total')
                            ->label('Grand Total')
                            ->state(fn (Order $record) => $record->total_amount + $record->shipping_cost)
                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                            ->weight('bold'),
                        TextEntry::make('courier')
                            ->label('Kurir')
                            ->formatStateUsing(fn ($state) => strtoupper($state ?? '-'))
                            ->placeholder('-'),
                        TextEntry::make('service')
                            ->label('Layanan')
                            ->formatStateUsing(fn ($state) => strtoupper($state ?? '-'))
                            ->placeholder('-'),
                        TextEntry::make('waybill_number')
                            ->label('No. Resi')
                            ->placeholder('Belum ada resi')
                            ->copyable(),
                    ]),

            ]);
    }
}

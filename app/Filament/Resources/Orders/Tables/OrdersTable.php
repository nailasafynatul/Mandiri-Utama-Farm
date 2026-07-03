<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->searchOnBlur()
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Order')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Nama Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->searchable(),
                TextColumn::make('grand_total')
                    ->label('Total')
                    ->state(fn ($record) => $record->total_amount + $record->shipping_cost)
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(query: fn ($q, $direction) => $q->orderByRaw('total_amount + shipping_cost ' . $direction)),
                TextColumn::make('courier')
                    ->label('Kurir')
                    ->searchable(),
                TextColumn::make('waybill_number')
                    ->label('No. Resi')
                    ->searchable(),
                TextColumn::make('deleted_at')
                    ->label('Dihapus Pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                \pxlrbt\FilamentExcel\Actions\Tables\ExportAction::make()
                    ->label('Export Excel')
                    ->color('success')
                    ->icon('heroicon-o-document-arrow-down')
                    ->exports([
                        \pxlrbt\FilamentExcel\Exports\ExcelExport::make('orders')
                            ->withFilename('Laporan-Pesanan-' . date('Y-m-d'))
                            ->withColumns([
                                \pxlrbt\FilamentExcel\Columns\Column::make('order_number')->heading('No. Order'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('user.name')->heading('Nama Customer'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status Pesanan')->formatStateUsing(fn ($state) => $state?->getLabel() ?? '-'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('payment_status')->heading('Status Pembayaran')->formatStateUsing(fn ($state) => $state?->getLabel() ?? '-'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('grand_total')->heading('Total')->formatStateUsing(fn ($record) => 'Rp ' . number_format($record->total_amount + $record->shipping_cost, 0, ',', '.')),
                                \pxlrbt\FilamentExcel\Columns\Column::make('courier')->heading('Kurir'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('waybill_number')->heading('No. Resi'),
                                \pxlrbt\FilamentExcel\Columns\Column::make('created_at')->heading('Tanggal Order'),
                            ]),
                    ]),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    \pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction::make()
                        ->label('Export Excel')
                        ->color('success')
                        ->icon('heroicon-o-document-arrow-down')
                        ->exports([
                            \pxlrbt\FilamentExcel\Exports\ExcelExport::make('orders')
                                ->withFilename('Laporan-Pesanan-' . date('Y-m-d'))
                                ->withColumns([
                                    \pxlrbt\FilamentExcel\Columns\Column::make('order_number')->heading('No. Order'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('user.name')->heading('Nama Customer'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('status')->heading('Status Pesanan')->formatStateUsing(fn ($state) => $state?->getLabel() ?? '-'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('payment_status')->heading('Status Pembayaran')->formatStateUsing(fn ($state) => $state?->getLabel() ?? '-'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('grand_total')->heading('Total')->formatStateUsing(fn ($record) => 'Rp ' . number_format($record->total_amount + $record->shipping_cost, 0, ',', '.')),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('courier')->heading('Kurir'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('waybill_number')->heading('No. Resi'),
                                    \pxlrbt\FilamentExcel\Columns\Column::make('created_at')->heading('Tanggal Order'),
                                ]),
                        ]),
                ]),
            ])
            ->recordActionsColumnLabel('Aksi')
            ->recordActions([
                \Filament\Actions\Action::make('cetak_invoice')
                    ->iconButton()
                    ->tooltip('Cetak PDF')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn ($record) => route('admin.orders.invoice', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}

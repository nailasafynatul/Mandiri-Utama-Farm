<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\Pages\EditOrder;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'order_number';

    protected static ?string $modelLabel = 'Pesanan';
    protected static ?string $pluralModelLabel = 'Pesanan';
    protected static ?string $navigationLabel = 'Pesanan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Order')
                ->columns(2)
                ->schema([

                    Placeholder::make('user_name')
                        ->label('Nama Pelanggan')
                        ->content(fn ($record) => $record?->user?->name ?? '-'),

                    Placeholder::make('order_number')
                        ->label('Nomor Order')
                        ->content(fn ($record) => $record?->order_number ?? '-'),

                    Placeholder::make('total_amount')
                        ->label('Total Harga')
                        ->content(fn ($record) => $record
                            ? 'Rp '.number_format($record->total_amount, 0, ',', '.')
                            : '-'
                        ),

                    Placeholder::make('shipping_cost')
                        ->label('Ongkos Kirim')
                        ->content(fn ($record) => $record
                            ? 'Rp '.number_format($record->shipping_cost, 0, ',', '.')
                            : '-'
                        ),

                    Placeholder::make('courier')
                        ->label('Kurir')
                        ->content(fn ($record) => $record
                            ? strtoupper($record->courier ?? '-').' — '.strtoupper($record->service ?? '')
                            : '-'
                        ),

                    Placeholder::make('created_at')
                        ->label('Tanggal Order')
                        ->content(fn ($record) => $record?->created_at?->format('d M Y, H:i') ?? '-'),

                ]),

            Section::make('Update Order')
                ->columns(2)
                ->schema([

                    Select::make('status')
                        ->label('Status Order')
                        ->options(OrderStatus::class)
                        ->required()
                        ->native(false),

                    Select::make('payment_status')
                        ->label('Status Pembayaran')
                        ->options(PaymentStatus::class)
                        ->required()
                        ->native(false),

                    Placeholder::make('waybill_number')
                        ->label('Nomor Resi')
                        ->content(fn ($record) => $record?->waybill_number ?? 'Menunggu pembayaran'),

                ]),

        ]);
    }

    public static function infolist(Schema $infolist): Schema
    {
        return OrderInfolist::configure($infolist);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}

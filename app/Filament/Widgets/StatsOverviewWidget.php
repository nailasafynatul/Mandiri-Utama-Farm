<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Enums\PaymentStatus;
use Illuminate\Support\Facades\DB;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalOmzet = (int) Order::where('payment_status', PaymentStatus::Paid)
            ->sum(DB::raw('total_amount + shipping_cost'));

        $totalPesanan = Order::count();
        $totalProduk = Product::count();

        return [
            Stat::make('Total Pendapatan (Lunas)', 'Rp ' . number_format($totalOmzet, 0, ',', '.'))
                ->description()
                ->color('success'),

            Stat::make( 'Total Pesanan Masuk', $totalPesanan . ' Transaksi')
                ->description('')
                ->color(''),

            Stat::make('Total Inventaris Produk', $totalProduk . ' Item')
                ->description('')
                ->color(''),
        ];
    }
}

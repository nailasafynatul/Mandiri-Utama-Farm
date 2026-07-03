<?php

use function Livewire\Volt\{computed, state};
use App\Models\Order;
use App\Enums\OrderStatus;

// State untuk menyimpan filter status aktif
state(['statusFilter' => '']);

// Mengambil seluruh riwayat transaksi milik user yang sedang aktif secara realtime
$orders = computed(fn() => Order::where('user_id', auth()->id())
    ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
    ->latest()
    ->get()
);

?>

<div class="py-6 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

    <flux:main>
        <div class="py-6 bg-gray-50 min-h-screen rounded-2xl">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Judul Utama -->
                <h1 class="text-2xl font-black text-gray-900 mb-4">Pesanan Anda</h1>

                <!-- Tombol Filter Status -->
                <div class="flex gap-2 overflow-x-auto pb-4 mb-4 no-scrollbar">
                    <button wire:click="$set('statusFilter', '')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === '' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Semua</button>
                    <button wire:click="$set('statusFilter', 'pending')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === 'pending' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Belum Bayar</button>
                    <button wire:click="$set('statusFilter', 'diproses')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === 'diproses' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Diproses</button>
                    <button wire:click="$set('statusFilter', 'shipped')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === 'shipped' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Dikirim</button>
                    <button wire:click="$set('statusFilter', 'completed')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === 'completed' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Selesai</button>
                    <button wire:click="$set('statusFilter', 'cancelled')" class="px-5 py-2 whitespace-nowrap rounded-full text-xs font-bold transition {{ $statusFilter === 'cancelled' ? 'bg-green-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">Dibatalkan</button>
                </div>

                <!-- Kondisi Jika Keranjang Belanja / Riwayat Transaksi Masih Kosong -->
                @if($this->orders->isEmpty())
                    <div class="bg-white rounded-3xl p-12 text-center border shadow-sm">
                        <p class="text-gray-500 font-medium">Tidak ada pesanan yang ditemukan untuk status ini.</p>
                        @if($statusFilter === '')
                            <a href="/catalog" class="inline-flex mt-4 px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-xl text-sm transition shadow-sm">
                                Mulai Belanja Sekarang
                            </a>
                        @endif
                    </div>
                @else
                    <!-- Daftar Kartu Transaksi Pesanan -->
                    <div class="space-y-4">
                        @foreach($this->orders as $order)
                            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 hover:border-green-100 transition duration-200">
                                
                                <!-- Informasi Ringkas Nota Transaksi -->
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="font-black text-gray-900 text-base tracking-tight">{{ $order->order_number }}</span>
                                        <span class="text-xs text-gray-400">({{ $order->created_at->format('d M Y, H:i') }} WIB)</span>
                                    </div>
                                    <p class="text-base font-black text-green-600 mt-1.5">
                                        Rp {{ number_format($order->total_amount + $order->shipping_cost, 0, ',', '.') }}
                                    </p>
                                    <span class="text-xs text-gray-500 block mt-1">
                                        Ekspedisi: {{ strtoupper($order->courier) }} - Layanan Paket {{ $order->service }}
                                    </span>
                                </div>

                                <!-- Status Badge & Tombol Navigasi Detail -->
                                <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end border-t sm:border-t-0 pt-3 sm:pt-0">
                                    
                                    <div class="flex flex-col gap-1 items-end">
                                        <!-- Status Pintar (Unified Status) -->
                                        <span class="px-3 py-1 text-[11px] font-bold rounded-full uppercase tracking-wider border {{ $order->customer_status_color }}">
                                            {{ $order->customer_status_label }}
                                        </span>
                                    </div>
                                    
                                    <!-- Tombol Link Menuju Halaman Nota Detail Transaksi -->
                                    <a href="/orders/{{ $order->id }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-xl transition shadow-sm" wire:navigate>
                                        Lihat Detail
                                    </a>
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    </flux:main>

</div>


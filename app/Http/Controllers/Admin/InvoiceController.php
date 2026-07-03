<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function __invoke(Order $order)
    {
        // Pastikan relasi yang dibutuhkan dimuat
        $order->load(['user', 'items.product']);

        // Konfigurasi kertas dan orientasi
        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order
        ])->setPaper('a4', 'portrait');

        // Kembalikan PDF untuk ditampilkan di browser (streaming)
        // Nama file menyesuaikan nomor order
        $filename = 'Invoice-' . $order->order_number . '.pdf';
        
        return $pdf->stream($filename);
    }
}

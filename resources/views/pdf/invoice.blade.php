<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        @page { margin: 20px 25px; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }

        .header {
            border-bottom: 3px solid #166534;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }
        .header td { vertical-align: top; }

        .logo-cell { width: 70px; }
        .logo { width: 55px; height: auto; }

        .company-name { font-size: 20px; font-weight: bold; color: #166534; margin-bottom: 2px; }
        .company-desc { font-size: 9px; color: #525252; margin-bottom: 4px; }
        .company-info { font-size: 9px; color: #737373; line-height: 1.6; }

        .invoice-label {
            font-size: 24px;
            font-weight: bold;
            text-align: right;
            color: #166534;
        }
        .invoice-detail { font-size: 10px; color: #525252; text-align: right; line-height: 1.8; }

        .section { margin-bottom: 18px; }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #737373;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            border-bottom: 1px solid #e5e5e5;
            padding-bottom: 4px;
        }

        .customer-info td { font-size: 10px; vertical-align: top; width: 50%; padding-right: 10px; }
        .customer-name { font-size: 13px; font-weight: bold; margin-bottom: 3px; }
        .customer-detail { color: #525252; line-height: 1.7; }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-unpaid { background: #fef9c3; color: #854d0e; }
        .badge-processing { background: #dbeafe; color: #1e40af; }
        .badge-shipped { background: #e0e7ff; color: #3730a3; }
        .badge-completed { background: #dcfce7; color: #166534; }
        .badge-cancelled { background: #fee2e2; color: #991b1b; }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.items th {
            background: #f3f4f6;
            padding: 9px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            color: #525252;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #d1d5db;
        }
        table.items td {
            padding: 9px 8px;
            font-size: 10px;
            border-bottom: 1px solid #f3f4f6;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .summary {
            width: 45%;
            margin-left: auto;
        }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary td { padding: 5px 0; font-size: 10px; }
        .summary .total-row { font-size: 14px; font-weight: bold; color: #166534; border-top: 2px solid #166534; padding-top: 8px !important; margin-top: 4px; }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #a3a3a3;
            border-top: 1px solid #e5e5e5;
            padding-top: 12px;
            line-height: 1.8;
        }
    </style>
</head>
<body>

    <table class="header" width="100%">
        <tr>
            <td class="logo-cell">
                <img src="{{ public_path('img/logo.png') }}" class="logo" alt="Logo">
            </td>
            <td>
                <div class="company-name">Mandiri Utama Farm</div>
                <div class="company-desc">Penyedia Hewan Ternak Sehat & Produk Susu Olahan Murni</div>
                <div class="company-info">
                    Jl. H. Amin I No.90, RT.4/RW.2, Lenteng Agung, Jagakarsa<br>
                    Jakarta Selatan, DKI Jakarta 12610<br>
                    📞 +62 8567288694 &nbsp;|&nbsp; 📸 @mandiriutamafarm
                </div>
            </td>
            <td width="180">
                <div class="invoice-label">INVOICE</div>
                <div class="invoice-detail">
                    <strong>No:</strong> {{ $order->order_number }}<br>
                    <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}<br>
                    <strong>Status:</strong>
                    <span class="badge
                        @if($order->status->value === 'completed') badge-completed
                        @elseif($order->status->value === 'processing') badge-processing
                        @elseif($order->status->value === 'shipped') badge-shipped
                        @elseif($order->status->value === 'cancelled') badge-cancelled
                        @else badge-unpaid
                        @endif
                    ">{{ $order->status->getLabel() }}</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="section">
        <div class="section-title">Ditagihkan Kepada</div>
        <table class="customer-info" width="100%">
            <tr>
                <td>
                    <div class="customer-name">{{ $order->user->name ?? 'Pelanggan' }}</div>
                    <div class="customer-detail">
                        {{ $order->user->email ?? '-' }}<br>
                        @if($order->user && $order->user->no_telepon)
                            {{ $order->user->no_telepon }}
                        @endif
                    </div>
                </td>
                <td>
                    <div class="customer-detail">
                        <strong>Alamat Pengiriman:</strong><br>
                        {{ $order->user->address ?? 'Tidak tersedia' }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Pengiriman</div>
        <table class="customer-info" width="100%">
            <tr>
                <td>
                    <div class="customer-detail">
                        <strong>Kurir:</strong> {{ strtoupper($order->courier ?? '-') }} &mdash; {{ strtoupper($order->service ?? '-') }}
                    </div>
                </td>
                <td>
                    <div class="customer-detail">
                        <strong>No. Resi:</strong> {{ $order->waybill_number ?? 'Belum tersedia' }}
                    </div>
                </td>
                <td>
                    <div class="customer-detail">
                        <strong>Pembayaran:</strong>
                        <span class="badge
                            @if($order->payment_status->value === 'paid') badge-paid
                            @elseif($order->payment_status->value === 'expired') badge-cancelled
                            @elseif($order->payment_status->value === 'failed') badge-cancelled
                            @else badge-unpaid
                            @endif
                        ">{{ $order->payment_status->getLabel() }}</span>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="45%">Produk</th>
                <th width="12%" class="text-center">Qty</th>
                <th width="18%" class="text-right">Harga Satuan</th>
                <th width="20%" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->product->name }}</td>
                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <td>Subtotal Produk</td>
                <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Ongkos Kirim</td>
                <td class="text-right">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="total-row">Grand Total</td>
                <td class="text-right total-row">Rp {{ number_format($order->total_amount + $order->shipping_cost, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Terima kasih telah berbelanja di <strong>Mandiri Utama Farm</strong>.<br>
        Dokumen ini dicetak otomatis oleh sistem dan merupakan bukti transaksi yang sah.<br>
        {{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB
    </div>

</body>
</html>

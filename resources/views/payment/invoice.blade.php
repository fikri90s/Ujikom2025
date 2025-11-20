<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $payment->getInvoiceNumber() }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 0;
            color: #000;
            font-size: 13px;
            line-height: 1.3;
            background: #f5f5f5;
        }

        /* CONTAINER UTAMA - SIZE PAS */
        .invoice-container {
            background: white;
            width: 100%;
            max-width: 600px; /* DIKECILKAN JADI 600px */
            padding: 25px;
            margin: 20px auto;
            border: 1px solid #e0e0e0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-radius: 6px;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .store-name {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #0f1a30;
        }

        .store-address {
            font-size: 12px;
            margin-bottom: 4px;
            color: #666;
        }

        .receipt-title {
            font-size: 16px;
            font-weight: bold;
            margin: 12px 0 6px 0;
            color: #0f1a30;
        }

        .receipt-number {
            font-size: 12px;
            margin-bottom: 4px;
            color: #666;
        }

        .receipt-date {
            font-size: 12px;
            color: #666;
        }

        .receipt-info {
            margin: 15px 0;
            padding-bottom: 12px;
            border-bottom: 1px dashed #000;
        }

        .info-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .info-label {
            font-weight: bold;
            color: #333;
        }

        .info-value {
            color: #666;
        }

        .receipt-items {
            margin: 15px 0;
            padding-bottom: 12px;
            border-bottom: 1px dashed #000;
        }

        .item-line {
            margin-bottom: 10px;
        }

        .item-name {
            font-weight: bold;
            margin-bottom: 4px;
            color: #0f1a30;
            font-size: 14px;
        }

        .item-details {
            font-size: 12px;
            margin-bottom: 3px;
            color: #666;
        }

        .item-price {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-top: 6px;
            padding-top: 4px;
            border-top: 1px dotted #ccc;
            font-size: 13px;
        }

        .receipt-total {
            margin: 15px 0;
            padding-bottom: 12px;
            border-bottom: 1px dashed #000;
        }

        .total-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .total-final {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #0f1a30;
            padding-top: 8px;
            margin-top: 8px;
            color: #0f1a30;
        }

        .status-line {
            margin: 15px 0;
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            padding: 12px;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            border-radius: 6px;
            border: 1px solid #c3e6cb;
        }

        .status-pending {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border-color: #ffeaa7;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 11px;
        }

        .thank-you {
            margin: 4px 0;
        }

        /* ==========================
           PRINT OPTIMIZATION
           ========================== */
        @media print {
            @page {
                size: A4;
                margin: 0.8cm;
            }

            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 11pt;
                line-height: 1.2;
            }

            .invoice-container {
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 15px !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                border: 1px solid #000 !important;
                page-break-after: avoid;
                page-break-inside: avoid;
            }

            /* Pastikan semua konten dalam satu halaman */
            .receipt-header,
            .receipt-info,
            .receipt-items,
            .receipt-total,
            .status-line,
            .receipt-footer {
                page-break-inside: avoid;
                break-inside: avoid-page;
            }

            /* Hilangkan elemen yang tidak perlu di print */
            .no-print,
            .print-button,
            .btn-print {
                display: none !important;
            }

            /* Optimalkan font size untuk print */
            .store-name { font-size: 16pt !important; }
            .receipt-title { font-size: 14pt !important; }
            .item-name { font-size: 12pt !important; }
            .total-final { font-size: 13pt !important; }
        }

        /* Tombol hanya untuk screen */
        .print-button {
            text-align: center;
            margin-top: 20px;
        }

        .btn-print {
            background: #0f1a30;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            margin: 3px;
        }

        .btn-print:hover {
            background: #1e2f4d;
        }

        @media screen and (max-width: 600px) {
            .invoice-container {
                margin: 10px;
                padding: 20px;
                width: calc(100% - 20px);
            }
        }
    </style>
</head>
<body>

    <div class="invoice-container">
        <div class="receipt-header">
            <div class="store-name">CRYSTAL HOTEL</div>
            <div class="store-address">Jl. Kemewahan No.88</div>
            <div class="store-address">Jakarta - Tel: (021) 8888-7777</div>
            <div class="receipt-title">INVOICE</div>
            <div class="receipt-number">#{{ $payment->getInvoiceNumber() }}</div>
            <div class="receipt-date">{{ $payment->created_at->format('d/m/Y H:i') }}</div>
        </div>

        <div class="receipt-info">
            <div class="info-line">
                <span class="info-label">Tamu:</span>
                <span class="info-value">{{ $payment->booking->user->name }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">Check-in:</span>
                <span class="info-value">{{ $payment->booking->check_in }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">Check-out:</span>
                <span class="info-value">{{ $payment->booking->check_out }}</span>
            </div>
            <div class="info-line">
                <span class="info-label">Jumlah Tamu:</span>
                <span class="info-value">{{ $payment->booking->guests }} orang</span>
            </div>
        </div>

        <div class="receipt-items">
            <div class="item-line">
                <div class="item-name">{{ $payment->booking->kamar->hotel->nama_hotel }}</div>
                <div class="item-details">{{ $payment->booking->kamar->nama_kamar }}</div>
                <div class="item-details">{{ $payment->booking->kamar->tipe_kamar }}</div>
                <div class="item-price">
                    <span>1x Rp{{ number_format($payment->booking->kamar->harga_per_malam, 0, ',', '.') }}</span>
                    <span>Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="receipt-total">
            <div class="total-line">
                <span>Subtotal:</span>
                <span>Rp{{ number_format($payment->booking->subtotal ?? $payment->amount, 0, ',', '.') }}</span>
            </div>

            @if($payment->booking->tax_amount)
            <div class="total-line">
                <span>Pajak ({{ $payment->booking->tax_rate * 100 }}%):</span>
                <span>Rp{{ number_format($payment->booking->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif

            @if($payment->booking->admin_fee)
            <div class="total-line">
                <span>Biaya Admin:</span>
                <span>Rp{{ number_format($payment->booking->admin_fee, 0, ',', '.') }}</span>
            </div>
            @endif

            <div class="total-line total-final">
                <span>TOTAL:</span>
                <span>Rp{{ number_format($payment->amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="status-line {{ $payment->status === 'pending' ? 'status-pending' : '' }}">
            STATUS: {{ strtoupper($payment->status) }}
            @if($payment->status === 'paid')
                ✓ LUNAS
            @else
                ⏳ MENUNGGU PEMBAYARAN
            @endif
        </div>

        <div class="receipt-footer">
            <div class="thank-you">Terima kasih atas kunjungan Anda</div>
            <div class="thank-you">CRYSTAL HOTEL</div>
            <div style="border-bottom: 1px dashed #000; margin: 6px 0;"></div>
            <div style="font-size: 10px;">{{ $payment->created_at->format('d/m/Y H:i:s') }}</div>
        </div>
    </div>

</body>
</html>

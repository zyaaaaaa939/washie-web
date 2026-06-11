<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $transaction->invoice_code }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; color: #1e293b; background: #fff; padding: 40px; font-size: 14px; }
        .invoice { max-width: 700px; margin: 0 auto; }

        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; padding-bottom: 24px; border-bottom: 2px solid #e2e8f0; }
        .brand h1 { font-size: 22px; font-weight: 800; color: #2C3E50; }
        .brand p { font-size: 12px; color: #64748b; margin-top: 2px; }
        .invoice-meta { text-align: right; }
        .invoice-meta h2 { font-size: 11px; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; font-weight: 600; }
        .invoice-meta .code { font-size: 18px; font-weight: 700; color: #2C3E50; margin-top: 4px; }
        .invoice-meta .date { font-size: 12px; color: #64748b; margin-top: 4px; }

        .parties { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-bottom: 32px; }
        .party-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; color: #94a3b8; font-weight: 600; margin-bottom: 8px; }
        .party-name { font-size: 15px; font-weight: 700; color: #1e293b; }
        .party-detail { font-size: 12px; color: #64748b; margin-top: 3px; line-height: 1.5; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        thead th { background: #f8fafc; padding: 10px 14px; text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 600; border-bottom: 1px solid #e2e8f0; }
        tbody td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .text-right { text-align: right; }
        .font-bold { font-weight: 700; }

        .totals { display: flex; justify-content: flex-end; margin-bottom: 32px; }
        .totals-box { width: 260px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 13px; color: #475569; }
        .total-row.grand { border-top: 2px solid #1e293b; padding-top: 12px; margin-top: 8px; font-size: 16px; font-weight: 700; color: #1e293b; }

        .status-section { display: flex; gap: 16px; margin-bottom: 32px; }
        .status-badge { display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 8px; font-size: 12px; font-weight: 600; }
        .badge-status { background: #eff6ff; color: #1d4ed8; }
        .badge-payment { background: #f0fdf4; color: #166534; }
        .badge-pending { background: #fff7ed; color: #c2410c; }

        .footer { padding-top: 24px; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; }
        .footer p { font-size: 11px; color: #94a3b8; }
        .footer .thanks { font-size: 13px; font-weight: 600; color: #475569; }

        .no-print { margin-bottom: 24px; text-align: center; }
        .btn-print { display: inline-flex; align-items: center; gap: 8px; padding: 10px 24px; background: #7DA4FF; color: #fff; border: none; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; }
        .btn-print:hover { background: #6b94f0; }
        .btn-back { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; background: #f1f5f9; color: #475569; border: none; border-radius: 10px; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: none; margin-left: 8px; }

        @media print {
            body { padding: 20px; }
            .no-print { display: none; }
            .invoice { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="btn-print" onclick="window.print()">🖨️ Print Invoice</button>
    <a href="{{ route('admin.transaction.show', $transaction) }}" class="btn-back">← Kembali</a>
</div>

<div class="invoice">

    {{-- Header --}}
    <div class="header">
        <div class="brand">
            <h1>Washie</h1>
            <p>Laundry Management System</p>
        </div>
        <div class="invoice-meta">
            <h2>Invoice</h2>
            <div class="code">{{ $transaction->invoice_code }}</div>
            <div class="date">{{ $transaction->created_at->format('d F Y, H:i') }}</div>
        </div>
    </div>

    {{-- Parties --}}
    <div class="parties">
        <div>
            <div class="party-label">Dari</div>
            <div class="party-name">Washie Laundry</div>
            <div class="party-detail">Admin: {{ $transaction->admin->name ?? '-' }}</div>
        </div>
        <div>
            <div class="party-label">Kepada</div>
            <div class="party-name">{{ $transaction->customer->user->name ?? '-' }}</div>
            <div class="party-detail">
                {{ $transaction->customer->phone ?? '-' }}<br>
                {{ $transaction->customer->address ?? '-' }}
            </div>
        </div>
    </div>

    {{-- Items --}}
    <table>
        <thead>
            <tr>
                <th>Layanan</th>
                <th>Harga Satuan</th>
                <th>Unit</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="font-bold">{{ $transaction->service->service_name ?? '-' }}</td>
                <td>Rp {{ number_format($transaction->service->price ?? 0, 0, ',', '.') }}</td>
                <td>{{ $transaction->service->unit ?? '-' }}</td>
                <td class="text-right font-bold">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    {{-- Totals --}}
    <div class="totals">
        <div class="totals-box">
            <div class="total-row">
                <span>Subtotal</span>
                <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Metode Bayar</span>
                <span style="text-transform:capitalize">{{ $transaction->payment_method }}</span>
            </div>
            <div class="total-row grand">
                <span>Total</span>
                <span>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- Status --}}
    <div class="status-section">
        <span class="status-badge badge-status">Status: {{ ucfirst($transaction->status) }}</span>
        <span class="status-badge {{ $transaction->payment_status === 'paid' ? 'badge-payment' : 'badge-pending' }}">
            Pembayaran: {{ $transaction->payment_status === 'paid' ? 'Lunas' : 'Belum Bayar' }}
        </span>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
        <div class="thanks">Terima kasih telah menggunakan Washie! 🧺</div>
    </div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kwitansi - {{ $order->order_id }}</title>
    <style>
        @page {
            margin: 30px 40px;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            background-color: #fff;
            margin: 0;
            padding: 0;
            font-size: 12px;
            line-height: 1.5;
        }

        .header-table {
            width: 100%;
            margin-bottom: 25px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: bold;
            color: #111;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .receipt-title {
            font-size: 28px;
            font-weight: bold;
            color: #111;
            letter-spacing: 6px;
            text-transform: uppercase;
            text-align: right;
        }

        .info-table {
            width: 100%;
            margin-bottom: 25px;
            border-top: 2px solid #111;
            padding-top: 12px;
        }

        .label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding-bottom: 2px;
        }

        .value {
            font-size: 12px;
            color: #111;
            font-weight: 600;
            padding-bottom: 12px;
        }

        .amount-box {
            border: 2px solid #111;
            padding: 20px;
            text-align: center;
            margin: 25px 0;
        }

        .amount-label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 6px;
        }

        .amount-value {
            font-size: 28px;
            font-weight: bold;
            color: #111;
            letter-spacing: 1px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .details-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        .details-table td:first-child {
            color: #888;
            width: 40%;
        }

        .details-table td:last-child {
            color: #111;
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 16px;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            border: 2px solid;
        }

        .status-paid {
            border-color: #16a34a;
            color: #16a34a;
        }

        .status-dp {
            border-color: #f59e0b;
            color: #f59e0b;
        }

        .status-unpaid {
            border-color: #ef4444;
            color: #ef4444;
        }

        .signature-section {
            width: 100%;
            margin-top: 40px;
        }

        .sign-box {
            text-align: center;
            padding: 10px;
        }

        .sign-line {
            border-bottom: 1px solid #ccc;
            width: 200px;
            margin: 60px auto 8px;
        }

        .sign-name {
            font-size: 11px;
            color: #555;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 12px;
            text-align: center;
            color: #aaa;
            font-size: 9px;
        }
    </style>
</head>

<body>
    @php($brandLogoPdfPath = \App\Models\SiteSetting::brandLogoPdfPath($settings['brand_logo'] ?? null))
    {{-- Header --}}
    <table class="header-table">
        <tr>
            <td width="50%" style="vertical-align: top;">
                @if($brandLogoPdfPath)
                    <img src="{{ $brandLogoPdfPath }}" alt="{{ $brandName }}" style="max-height: 50px; width: auto;">
                @else
                    <div class="brand-name">{{ $brandName }}</div>
                @endif
                @if($settings['business_address'] ?? '')
                <p style="margin: 4px 0 0; font-size: 10px; color: #888;">{{ $settings['business_address'] }}</p>
                @endif
            </td>
            <td width="50%" style="vertical-align: top;">
                <div class="receipt-title">KWITANSI</div>
            </td>
        </tr>
    </table>

    {{-- Client & Order Info --}}
    <table class="info-table">
        <tr>
            <td width="50%" style="vertical-align: top;">
                <p class="label">Diterima Dari</p>
                <p class="value" style="font-size: 15px;">{{ $order->client_name }}</p>

                <p class="label">Untuk Pembayaran</p>
                <p class="value">{{ $order->project_title ?? 'Produksi Video' }}
                    @if($order->package)
                    — {{ $order->package->name }}
                    @endif
                </p>
            </td>
            <td width="50%" style="vertical-align: top; text-align: right;">
                <p class="label">No. Kwitansi</p>
                <p class="value">KW-{{ $order->order_id }}</p>

                <p class="label">Tanggal</p>
                <p class="value">{{ now()->format('d F Y') }}</p>

                <p class="label">ID Pesanan</p>
                <p class="value">{{ $order->order_id }}</p>
            </td>
        </tr>
    </table>

    {{-- Amount Box --}}
    <div class="amount-box">
        <div class="amount-label">Jumlah Yang Dibayarkan</div>
        @if($order->payment_status === 'paid')
        <div class="amount-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
        @elseif($order->payment_status === 'dp_paid')
        <div class="amount-value">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</div>
        <p style="font-size: 10px; color: #888; margin-top: 4px;">(Down Payment)</p>
        @else
        <div class="amount-value">Rp 0</div>
        <p style="font-size: 10px; color: #888; margin-top: 4px;">(Belum ada pembayaran)</p>
        @endif
    </div>

    {{-- Payment Details Table --}}
    <table class="details-table">
        @if($order->package)
        <tr>
            <td>Paket</td>
            <td>{{ $order->package->name }}</td>
        </tr>
        <tr>
            <td>Harga Paket</td>
            <td>{{ $order->package->formattedPrice() }}</td>
        </tr>
        @endif
        @if($order->duration_days > 0)
        <tr>
            <td>Durasi</td>
            <td>{{ $order->duration_days }} hari</td>
        </tr>
        @endif
        @if($order->accommodation_cost > 0)
        <tr>
            <td>Akomodasi</td>
            <td>Rp {{ number_format($order->accommodation_cost, 0, ',', '.') }} × {{ $order->accommodation_days }} hari = Rp {{ number_format($order->accommodationTotal(), 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td>Total Harga</td>
            <td style="font-size: 13px;">{{ $order->formattedTotalPrice() }}</td>
        </tr>
        @if($order->dp_amount > 0)
        <tr>
            <td>DP Dibayar</td>
            <td>{{ $order->formattedDpAmount() }}</td>
        </tr>
        <tr>
            <td>Sisa Pembayaran</td>
            <td>Rp {{ number_format($order->remainingPayment(), 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td>Status Pembayaran</td>
            <td>
                @if($order->payment_status === 'paid')
                <span class="status-badge status-paid">LUNAS</span>
                @elseif($order->payment_status === 'dp_paid')
                <span class="status-badge status-dp">DP DIBAYAR</span>
                @else
                <span class="status-badge status-unpaid">BELUM BAYAR</span>
                @endif
            </td>
        </tr>
    </table>

    {{-- Bank Info --}}
    @if(($settings['bank_name'] ?? '') || ($settings['bank_account_number'] ?? ''))
    <div style="margin-top: 15px; padding: 12px; background: #f9f9f9; border: 1px solid #eee;">
        <p style="font-size: 10px; color: #888; text-transform: uppercase; letter-spacing: 1px; margin: 0 0 6px;">Metode Pembayaran</p>
        <p style="font-size: 12px; color: #111; margin: 0;">
            @if($settings['bank_name'] ?? '')
            Bank <strong>{{ $settings['bank_name'] }}</strong>
            @endif
            @if($settings['bank_account_number'] ?? '')
            — {{ $settings['bank_account_number'] }}
            @if($settings['bank_account_holder'] ?? '')
            <strong>({{ $settings['bank_account_holder'] }})</strong>
            @endif
            @endif
        </p>
    </div>
    @endif

    {{-- Signature --}}
    <table class="signature-section">
        <tr>
            <td width="50%" class="sign-box">
                <div class="sign-line"></div>
                <div class="sign-name">Penerima</div>
            </td>
            <td width="50%" class="sign-box">
                <div class="sign-line"></div>
                <div class="sign-name">{{ $settings['bank_account_holder'] ?? $brandName }}</div>
            </td>
        </tr>
    </table>

    {{-- Footer --}}
    <div class="footer">
        <p>{{ $brandName }} &mdash; Cinematic Videography</p>
        <p>Kwitansi #KW-{{ $order->order_id }} &bull; Digenerate pada {{ now()->format('d F Y, H:i') }} WIB</p>
    </div>
</body>

</html>

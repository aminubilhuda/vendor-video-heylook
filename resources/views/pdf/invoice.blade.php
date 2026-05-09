<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $order->order_id }}</title>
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

        .invoice-title {
            font-size: 28px;
            font-weight: bold;
            color: #111;
            letter-spacing: 8px;
            text-transform: uppercase;
            text-align: right;
        }

        .invoice-subtitle {
            font-size: 13px;
            font-weight: bold;
            font-style: italic;
            text-align: right;
            color: #555;
        }

        .info-section {
            width: 100%;
            margin-bottom: 20px;
            border-top: 2px solid #111;
            padding-top: 12px;
        }

        .info-label {
            font-size: 10px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-value {
            font-size: 12px;
            color: #111;
            font-weight: 600;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background-color: #111;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 10px 12px;
            text-align: left;
        }

        .items-table th:last-child,
        .items-table th:nth-child(3),
        .items-table th:nth-child(2) {
            text-align: right;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .items-table td:last-child,
        .items-table td:nth-child(3),
        .items-table td:nth-child(2) {
            text-align: right;
            white-space: nowrap;
        }

        .item-name {
            font-weight: bold;
            font-size: 13px;
            color: #111;
        }

        .item-desc {
            font-size: 11px;
            color: #666;
            margin-top: 4px;
        }

        .feature-list {
            margin: 6px 0 0 0;
            padding: 0 0 0 18px;
            font-size: 11px;
            color: #555;
        }

        .feature-list li {
            margin-bottom: 2px;
        }

        .total-section {
            width: 100%;
            margin-top: 10px;
        }

        .total-box {
            float: right;
            width: 280px;
        }

        .total-row {
            padding: 6px 12px;
            border-bottom: 1px solid #eee;
        }

        .total-row-label {
            color: #555;
            font-size: 11px;
        }

        .total-row-value {
            float: right;
            color: #111;
            font-weight: 600;
            font-size: 12px;
        }

        .grand-total {
            background-color: #111;
            color: #fff;
            padding: 10px 12px;
            margin-top: 3px;
        }

        .grand-total-label {
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .grand-total-value {
            float: right;
            font-size: 16px;
            font-weight: bold;
        }

        .payment-section {
            margin-top: 30px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .section-title {
            font-size: 11px;
            font-weight: bold;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .payment-info {
            font-size: 11px;
            color: #555;
            line-height: 1.6;
        }

        .bank-info {
            font-size: 11px;
            color: #555;
        }

        .bank-info strong {
            color: #111;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #eee;
            padding-top: 12px;
            text-align: center;
            color: #aaa;
            font-size: 9px;
        }

        .clear { clear: both; }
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
            </td>
            <td width="50%" style="vertical-align: top;">
                <div class="invoice-title">INVOICE</div>
                <div class="invoice-subtitle">{{ $order->project_title ?? 'Video Production' }}</div>
            </td>
        </tr>
    </table>

    {{-- Info Section --}}
    <table class="info-section">
        <tr>
            <td width="50%" style="vertical-align: top; padding-right: 20px;">
                <p class="info-label">Invoice To :</p>
                <p class="info-value" style="font-size: 14px;">{{ $order->client_name }}</p>
            </td>
            <td width="50%" style="vertical-align: top; text-align: right;">
                @if($settings['business_email'] ?? '')
                <p style="margin: 0; font-size: 11px; color: #555;">Email : {{ $settings['business_email'] }}</p>
                @endif
                @if($settings['business_phone'] ?? '')
                <p style="margin: 0; font-size: 11px; color: #555;">Telp : {{ $settings['business_phone'] }}</p>
                @endif
                @if($settings['business_address'] ?? '')
                <p style="margin: 0; font-size: 11px; color: #555;">{{ $settings['business_address'] }}</p>
                @endif
            </td>
        </tr>
    </table>

    {{-- Items Table --}}
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 50%;">Deskripsi Item</th>
                <th style="width: 18%;">Harga</th>
                <th style="width: 12%;">Hari</th>
                <th style="width: 20%;">Total</th>
            </tr>
        </thead>
        <tbody>
            {{-- Package Line Item --}}
            <tr>
                <td>
                    <div class="item-name">{{ $order->package ? $order->package->name : ($order->project_title ?? 'Produksi Video') }}</div>
                    @if($order->package && $order->package->description)
                    <div class="item-desc">{{ $order->package->description }}</div>
                    @endif

                    @if($order->package && $order->package->features && count($order->package->features) > 0)
                    <ul class="feature-list">
                        @foreach($order->package->features as $feature)
                        <li>{{ $feature }}</li>
                        @endforeach
                    </ul>
                    @endif
                </td>
                <td>Rp {{ number_format($order->package ? $order->package->price : ($order->total_price - $order->accommodationTotal()), 0, ',', '.') }}</td>
                <td>{{ $order->duration_days }}</td>
                <td>Rp {{ number_format($order->package ? $order->package->price : ($order->total_price - $order->accommodationTotal()), 0, ',', '.') }}</td>
            </tr>

            {{-- Accommodation Line Item (if applicable) --}}
            @if($order->accommodation_cost > 0 && $order->accommodation_days > 0)
            <tr>
                <td>
                    <div class="item-name">Akomodasi</div>
                    <div class="item-desc">Transport dan Penginapan</div>
                </td>
                <td>Rp {{ number_format($order->accommodation_cost, 0, ',', '.') }}</td>
                <td>{{ $order->accommodation_days }}</td>
                <td>Rp {{ number_format($order->accommodationTotal(), 0, ',', '.') }}</td>
            </tr>
            @endif
        </tbody>
    </table>

    {{-- Total Section --}}
    <div class="total-section">
        <div class="total-box">
            @if($order->dp_amount > 0)
            <div class="total-row">
                <span class="total-row-label">Subtotal</span>
                <span class="total-row-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                <div class="clear"></div>
            </div>
            <div class="total-row">
                <span class="total-row-label">DP Dibayar</span>
                <span class="total-row-value" style="color: #16a34a;">- Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</span>
                <div class="clear"></div>
            </div>
            <div class="total-row">
                <span class="total-row-label">Sisa Pembayaran</span>
                <span class="total-row-value">Rp {{ number_format($order->remainingPayment(), 0, ',', '.') }}</span>
                <div class="clear"></div>
            </div>
            @endif

            <div class="grand-total">
                <span class="grand-total-label">TOTAL</span>
                <span class="grand-total-value">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                <div class="clear"></div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    {{-- Payment & Bank Info --}}
    <div class="payment-section">
        <table width="100%">
            <tr>
                <td width="50%" style="vertical-align: top;">
                    <div class="section-title">Pembayaran & Termin</div>
                    <div class="payment-info">
                        @if($order->dp_amount > 0)
                        Down Payment <strong>Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</strong><br>
                        @endif
                        Pelunasan saat selesai <strong>Take video</strong>
                    </div>
                </td>
                <td width="50%" style="vertical-align: top;">
                    @if(($settings['bank_name'] ?? '') || ($settings['bank_account_number'] ?? ''))
                    <div class="section-title">Metode Pembayaran</div>
                    <div class="bank-info">
                        @if($settings['bank_name'] ?? '')
                        Bank <strong>{{ $settings['bank_name'] }}</strong><br>
                        @endif
                        @if($settings['bank_account_number'] ?? '')
                        {{ $settings['bank_account_number'] }}
                        @if($settings['bank_account_holder'] ?? '')
                        <strong>({{ $settings['bank_account_holder'] }})</strong>
                        @endif
                        @endif
                    </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- Status Badge --}}
    @if($order->payment_status === 'paid')
    <div style="text-align: center; margin-top: 20px;">
        <span style="display: inline-block; border: 2px solid #16a34a; color: #16a34a; padding: 5px 20px; font-size: 12px; font-weight: bold; letter-spacing: 3px; text-transform: uppercase;">LUNAS</span>
    </div>
    @elseif($order->payment_status === 'dp_paid')
    <div style="text-align: center; margin-top: 20px;">
        <span style="display: inline-block; border: 2px solid #f59e0b; color: #f59e0b; padding: 5px 20px; font-size: 12px; font-weight: bold; letter-spacing: 3px; text-transform: uppercase;">DP DIBAYAR</span>
    </div>
    @endif

    {{-- Footer --}}
    <div class="footer">
        <p>{{ $brandName }} &mdash; Cinematic Videography</p>
        <p>Invoice #INV-{{ $order->order_id }} &bull; Digenerate pada {{ now()->format('d F Y, H:i') }} WIB</p>
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice #DEC-{{ str_pad($consultation->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 28px 34px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            color: #1F2937;
            font-size: 11px;
            line-height: 1.55;
            margin: 0;
            padding: 0;
            background: #FFFFFF;
        }
        .accent-bar {
            height: 6px;
            background-color: #B5733A;
            width: 100%;
            margin-bottom: 24px;
            border-radius: 3px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .header-table td {
            vertical-align: top;
        }
        .brand-title {
            font-size: 26px;
            font-weight: bold;
            color: #B5733A;
            letter-spacing: 2px;
            line-height: 1.1;
            margin: 0;
        }
        .brand-subtitle {
            font-size: 10px;
            color: #6B7280;
            margin-top: 4px;
        }
        .invoice-label {
            font-size: 10px;
            font-weight: bold;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .invoice-number {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
            margin-top: 2px;
        }
        .invoice-date {
            font-size: 10px;
            color: #6B7280;
            margin-top: 3px;
        }
        .status-badge {
            display: inline-block;
            margin-top: 8px;
            padding: 4px 10px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-radius: 4px;
            border: 1px solid #D1FAE5;
        }
        .badge-paid {
            background-color: #ECFDF5;
            color: #047857;
            border-color: #A7F3D0;
        }
        .badge-pending {
            background-color: #FFFBEB;
            color: #B45309;
            border-color: #FDE68A;
        }
        .badge-rejected {
            background-color: #FEF2F2;
            color: #B91C1C;
            border-color: #FECACA;
        }
        .info-box {
            width: 100%;
            border-collapse: collapse;
            background-color: #FAF8F6;
            border: 1px solid #EDE7E1;
            margin-bottom: 24px;
        }
        .info-box td {
            width: 50%;
            padding: 14px 16px;
            vertical-align: top;
        }
        .info-box td.divider {
            border-left: 1px solid #EDE7E1;
        }
        .info-heading {
            font-size: 9px;
            font-weight: bold;
            color: #B5733A;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }
        .info-name {
            font-size: 12px;
            font-weight: bold;
            color: #111827;
            margin-bottom: 3px;
        }
        .info-meta {
            font-size: 10px;
            color: #6B7280;
            line-height: 1.5;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table thead th {
            background-color: #FAF5EF;
            color: #8A5229;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 10px 12px;
            text-align: left;
            border-top: 1px solid #E8D5B7;
            border-bottom: 1px solid #E8D5B7;
        }
        .items-table thead th.text-right,
        .items-table tbody td.text-right {
            text-align: right;
        }
        .items-table thead th.text-center,
        .items-table tbody td.text-center {
            text-align: center;
        }
        .items-table tbody td {
            padding: 12px;
            border-bottom: 1px solid #F3F4F6;
            vertical-align: top;
        }
        .item-title {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
        }
        .item-desc {
            font-size: 10px;
            color: #6B7280;
            margin-top: 3px;
        }
        .amount-cell {
            font-size: 11px;
            font-weight: bold;
            color: #111827;
            white-space: nowrap;
        }
        .summary-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 4px;
        }
        .summary-wrap td {
            vertical-align: top;
        }
        .note-box {
            padding-right: 24px;
            font-size: 10px;
            color: #6B7280;
        }
        .note-title {
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #9CA3AF;
            margin-bottom: 4px;
        }
        .total-table {
            width: 260px;
            border-collapse: collapse;
            margin-left: auto;
        }
        .total-table td {
            padding: 7px 12px;
            font-size: 11px;
        }
        .total-table tr.subtotal td {
            color: #6B7280;
            border-bottom: 1px solid #F3F4F6;
        }
        .total-table tr.grand-total td {
            background-color: #FAF5EF;
            border-top: 2px solid #B5733A;
            border-bottom: 1px solid #E8D5B7;
            font-size: 13px;
            font-weight: bold;
            color: #8A5229;
            padding: 10px 12px;
        }
        .footer {
            margin-top: 42px;
            padding-top: 14px;
            border-top: 1px solid #EDE7E1;
            text-align: center;
            font-size: 9px;
            color: #9CA3AF;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    @php
        $invoiceNumber = 'DEC-' . str_pad($consultation->id, 5, '0', STR_PAD_LEFT);
        $isChat = $consultation->consultation_type === 'chat_consultation';
        $serviceLabel = $isChat ? 'Konsultasi Chat (1 Menit 30 Detik)' : 'Proyek Desain Interior & RAB';
        $consultFee = (float) ($consultation->consultation_fee ?? ($isChat ? 50000 : 250000));

        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $createdAt = $consultation->created_at ?? now();
        $formattedDate = $createdAt->format('d') . ' ' . ($bulan[(int) $createdAt->format('n')] ?? $createdAt->format('M')) . ' ' . $createdAt->format('Y');

        $status = (int) $consultation->status;
        if ($status === 4) {
            $payBadgeText = 'LUNAS';
            $payBadgeClass = 'badge-paid';
        } elseif ($status === 6) {
            $payBadgeText = 'DIBATALKAN';
            $payBadgeClass = 'badge-rejected';
        } elseif (in_array($status, [1, 2, 3, 8], true)) {
            $payBadgeText = 'BIAYA KONSULTASI LUNAS';
            $payBadgeClass = 'badge-paid';
        } elseif ($status === 9) {
            $payBadgeText = 'MENUNGGU PELUNASAN';
            $payBadgeClass = 'badge-pending';
        } else {
            $payBadgeText = 'MENUNGGU PEMBAYARAN';
            $payBadgeClass = 'badge-pending';
        }

        $designerName = $consultation->designer->studio_name
            ?? ($consultation->designer->user->full_name ?? 'Mitra Desainer DECOR');
        $designerSpecialty = $consultation->designer->specialty ?: 'Desain Interior';
        $customerName = $consultation->customer->user->full_name ?? 'Pelanggan DECOR';
        $customerEmail = $consultation->customer->user->email ?? '-';

        $acceptedQuotes = $consultation->quotes->where('status', 'accepted');
        $total = $consultFee + $acceptedQuotes->sum('amount');
        $rowNo = 1;
    @endphp

    <div class="accent-bar"></div>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td style="width: 55%;">
                <div class="brand-title">DECOR</div>
                <div class="brand-subtitle">Platform Desain Interior &amp; Furnitur Terpadu</div>
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="invoice-label">Faktur Konsultasi</div>
                <div class="invoice-number">#{{ $invoiceNumber }}</div>
                <div class="invoice-date">Tanggal Terbit: {{ $formattedDate }}</div>
                <div>
                    <span class="status-badge {{ $payBadgeClass }}">{{ $payBadgeText }}</span>
                </div>
            </td>
        </tr>
    </table>

    <!-- Info 2 Kolom -->
    <table class="info-box">
        <tr>
            <td>
                <div class="info-heading">Diterbitkan Oleh</div>
                <div class="info-name">{{ $designerName }}</div>
                <div class="info-meta">
                    Spesialisasi: {{ $designerSpecialty }}<br>
                    Mitra Desainer Resmi DECOR
                </div>
            </td>
            <td class="divider">
                <div class="info-heading">Ditagihkan Kepada</div>
                <div class="info-name">{{ $customerName }}</div>
                <div class="info-meta">
                    {{ $customerEmail }}<br>
                    Layanan: {{ $serviceLabel }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Tabel Rincian -->
    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">No</th>
                <th style="width: 67%;">Deskripsi Layanan</th>
                <th style="width: 25%;" class="text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">{{ $rowNo++ }}</td>
                <td>
                    <div class="item-title">{{ $consultation->title ?: 'Konsultasi Desain Interior' }}</div>
                    <div class="item-desc">Biaya Komitmen Awal — {{ $serviceLabel }}</div>
                </td>
                <td class="text-right amount-cell">Rp {{ number_format($consultFee, 0, ',', '.') }}</td>
            </tr>

            @foreach($acceptedQuotes as $quote)
                <tr>
                    <td class="text-center">{{ $rowNo++ }}</td>
                    <td>
                        <div class="item-title">Biaya Proyek &amp; Implementasi Desain</div>
                        <div class="item-desc">
                            @if($quote->proposal_number)
                                No. Surat RAB: <strong>{{ $quote->proposal_number }}</strong><br>
                            @endif
                            {{ $quote->notes ?: 'Sesuai kesepakatan RAB dan penawaran proyek yang disetujui.' }}
                        </div>
                    </td>
                    <td class="text-right amount-cell">Rp {{ number_format($quote->amount, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Catatan & Ringkasan Total -->
    <table class="summary-wrap">
        <tr>
            <td class="note-box">
                <div class="note-title">Keterangan</div>
                Dokumen ini merupakan bukti tagihan resmi untuk layanan konsultasi desain interior melalui platform DECOR.
                Pembayaran diproses dan diverifikasi langsung melalui sistem DECOR.
            </td>
            <td style="width: 265px;">
                <table class="total-table">
                    <tr class="subtotal">
                        <td>Subtotal</td>
                        <td style="text-align: right;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td>Total Tagihan</td>
                        <td style="text-align: right; white-space: nowrap;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer">
        Terima kasih telah mempercayakan kebutuhan desain interior Anda kepada <strong>DECOR</strong>.<br>
        Faktur ini diterbitkan secara elektronik oleh sistem dan sah tanpa tanda tangan basah.
    </div>
</body>
</html>

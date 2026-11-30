<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Template RAB — {{ $proposalNumber }}</title>
    <style>
        @page { margin: 26px 32px 34px 32px; }
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif; color: #1F2937; font-size: 10px; line-height: 1.5; margin: 0; padding: 0; }
        .accent-bar { height: 5px; background: #B5733A; width: 100%; margin-bottom: 18px; border-radius: 3px; }
        .page-break { page-break-before: always; }
        table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: top; }
        .brand-name { font-size: 22px; font-weight: bold; color: #B5733A; letter-spacing: 2px; line-height: 1.1; }
        .brand-sub { font-size: 9px; color: #6B7280; margin-top: 2px; }
        .designer-head { font-size: 13px; font-weight: bold; color: #111827; text-transform: uppercase; }
        .designer-meta { font-size: 9px; color: #6B7280; margin-top: 2px; }
        .eyebrow { font-size: 8.5px; font-weight: bold; color: #B5733A; text-transform: uppercase; letter-spacing: 1.2px; margin-top: 14px; }
        .doc-title { font-size: 18px; font-weight: bold; color: #111827; margin: 4px 0 12px 0; }
        .meta-strip { background: #FAF8F6; border: 1px solid #EDE7E1; margin-bottom: 14px; }
        .meta-strip td { padding: 9px 12px; width: 25%; border-right: 1px solid #EDE7E1; }
        .meta-strip td:last-child { border-right: none; }
        .meta-label { font-size: 8px; color: #9CA3AF; text-transform: uppercase; font-weight: bold; letter-spacing: 0.6px; }
        .meta-val { font-size: 9.5px; color: #111827; font-weight: bold; margin-top: 2px; }
        .info-two-col { border: 1px solid #EDE7E1; margin-bottom: 14px; }
        .info-two-col td { width: 50%; padding: 11px 14px; vertical-align: top; }
        .info-two-col td.right-col { border-left: 1px solid #EDE7E1; }
        .sec-label { font-size: 8.5px; font-weight: bold; color: #B5733A; text-transform: uppercase; letter-spacing: 0.9px; margin-bottom: 5px; }
        .party-name { font-size: 11px; font-weight: bold; color: #111827; margin-bottom: 2px; }
        .party-meta { font-size: 9.5px; color: #6B7280; line-height: 1.45; }
        .detail-table { border: 1px solid #EDE7E1; margin-bottom: 16px; }
        .detail-table td { padding: 7px 12px; border-bottom: 1px solid #F3F4F6; font-size: 9.5px; }
        .detail-table tr:last-child td { border-bottom: none; }
        .detail-table td.lbl { width: 32%; color: #6B7280; background: #FAF8F6; font-weight: bold; }
        .detail-table td.val { color: #111827; font-weight: bold; }
        .sec-heading { font-size: 11px; font-weight: bold; color: #8A5229; text-transform: uppercase; letter-spacing: 0.6px; padding-bottom: 5px; border-bottom: 1.5px solid #E8D5B7; margin: 0 0 10px 0; }
        .bullet-list { margin: 0 0 10px 0; padding-left: 16px; }
        .bullet-list li { margin-bottom: 4px; font-size: 9.5px; color: #374151; }
        .note-italic { font-size: 8.5px; color: #6B7280; font-style: italic; background: #FAF8F6; border-left: 3px solid #B5733A; padding: 7px 10px; margin-top: 6px; }
        .data-table { border: 1px solid #EDE7E1; margin-bottom: 14px; }
        .data-table thead th { background: #FAF5EF; color: #8A5229; font-size: 8.5px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; padding: 8px 9px; text-align: left; border-bottom: 1px solid #E8D5B7; }
        .data-table tbody td { padding: 7px 9px; border-bottom: 1px solid #F3F4F6; font-size: 9.2px; vertical-align: top; }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tfoot td { background: #FAF5EF; border-top: 1.5px solid #B5733A; padding: 9px 9px; font-size: 10.5px; font-weight: bold; color: #8A5229; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .nowrap { white-space: nowrap; }
        .material-grid { border: 1px solid #EDE7E1; margin-bottom: 16px; }
        .material-grid td { width: 33.33%; padding: 10px 12px; vertical-align: top; border-right: 1px solid #EDE7E1; }
        .material-grid td:last-child { border-right: none; }
        .mat-tag { font-size: 8px; font-weight: bold; color: #B5733A; text-transform: uppercase; letter-spacing: 0.6px; }
        .mat-name { font-size: 10px; font-weight: bold; color: #111827; margin-top: 3px; }
        .mat-desc { font-size: 8.8px; color: #6B7280; margin-top: 2px; }
        .mat-price { font-size: 9px; font-weight: bold; color: #374151; margin-top: 4px; }
        .sign-table { margin-top: 16px; }
        .sign-table td { width: 50%; vertical-align: top; padding-right: 24px; }
        .sign-line { border-bottom: 1px solid #9CA3AF; height: 48px; margin-bottom: 6px; width: 82%; }
        .sign-role { font-size: 8.5px; font-weight: bold; color: #9CA3AF; text-transform: uppercase; letter-spacing: 0.7px; }
        .sign-name { font-size: 10.5px; font-weight: bold; color: #111827; }
        .sign-date { font-size: 8.8px; color: #6B7280; margin-top: 2px; }
        .doc-footer { margin-top: 18px; padding-top: 8px; border-top: 1px solid #EDE7E1; text-align: center; font-size: 8px; color: #9CA3AF; }
        .blank-line { color: #9CA3AF; letter-spacing: 0.5px; }
    </style>
</head>
<body>
    <!-- HALAMAN 1 -->
    <div class="accent-bar"></div>
    <table class="header-table">
        <tr>
            <td style="width: 60%;">
                <div class="designer-head">{{ $designerName }}</div>
                <div class="designer-meta">Mitra Desainer DECOR · {{ $designerEmail }}<br>Spesialisasi: {{ $designerSpecialty }}</div>
            </td>
            <td style="width: 40%; text-align: right;">
                <div class="brand-name">DECOR</div>
                <div class="brand-sub">Platform Desain Interior &amp; Furnitur</div>
            </td>
        </tr>
    </table>

    <div class="eyebrow">Proposal &amp; Rencana Anggaran Biaya (RAB)</div>
    <div class="doc-title">{{ $projectTitle }}</div>

    <table class="meta-strip">
        <tr>
            <td><div class="meta-label">No. Surat RAB</div><div class="meta-val">{{ $proposalNumber }}</div></td>
            <td><div class="meta-label">Tanggal</div><div class="meta-val">{{ $dateLabel }}</div></td>
            <td><div class="meta-label">Berlaku Hingga</div><div class="meta-val">{{ $validUntilLabel }}</div></td>
            <td><div class="meta-label">Status</div><div class="meta-val" style="color: #B5733A;">Menunggu Persetujuan</div></td>
        </tr>
    </table>

    <table class="info-two-col">
        <tr>
            <td>
                <div class="sec-label">Kepada (Klien)</div>
                <div class="party-name">{{ $clientName }}</div>
                <div class="party-meta">{{ $clientEmail }}<br>Kode Konsultasi: {{ $consultationCode }}</div>
            </td>
            <td class="right-col">
                <div class="sec-label">Dari (Mitra Desainer)</div>
                <div class="party-name">{{ $designerName }}</div>
                <div class="party-meta">Spesialis: {{ $designerSpecialty }}<br>{{ $designerEmail }}</div>
            </td>
        </tr>
    </table>

    <div class="sec-label" style="margin-bottom: 6px;">Detail Proyek</div>
    <table class="detail-table">
        <tr><td class="lbl">Judul Proyek</td><td class="val">{{ $projectTitle }}</td></tr>
        <tr><td class="lbl">Ukuran Ruangan</td><td class="val blank-line">.......... × .......... meter (.......... m²)</td></tr>
        <tr><td class="lbl">Gaya Desain</td><td class="val blank-line">........................................................................</td></tr>
        <tr><td class="lbl">Estimasi Anggaran Klien</td><td class="val" style="color: #B5733A;">{{ $budgetRange }}</td></tr>
        <tr><td class="lbl">Lokasi Proyek</td><td class="val blank-line">........................................................................</td></tr>
    </table>

    <div class="sec-heading">1. Ruang Lingkup Pekerjaan</div>
    <ul class="bullet-list">
        <li class="blank-line">....................................................................................................................................</li>
        <li class="blank-line">....................................................................................................................................</li>
        <li class="blank-line">....................................................................................................................................</li>
        <li class="blank-line">....................................................................................................................................</li>
        <li class="blank-line">....................................................................................................................................</li>
        <li class="blank-line">....................................................................................................................................</li>
    </ul>
    <div class="note-italic">
        Catatan: Ruang lingkup di atas belum termasuk pengerjaan fisik, pembelian material, maupun biaya kontraktor. Seluruh komponen tersebut tercantum pada estimasi RAB di halaman berikutnya.
    </div>

    <!-- HALAMAN 2 -->
    <div class="page-break"></div>
    <div class="accent-bar"></div>
    <div class="sec-heading">2. Estimasi RAB (Rencana Anggaran Biaya)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;" class="text-center">No</th>
                <th style="width: 36%;">Item Pekerjaan</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 12%;" class="text-center">Qty</th>
                <th style="width: 16%;" class="text-right">Harga Satuan</th>
                <th style="width: 16%;" class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @for($i = 1; $i <= 7; $i++)
                <tr>
                    <td class="text-center">{{ $i }}</td>
                    <td class="blank-line">................................................</td>
                    <td class="blank-line">................</td>
                    <td class="text-center blank-line">............</td>
                    <td class="text-right blank-line">Rp ..................</td>
                    <td class="text-right blank-line">Rp ..................</td>
                </tr>
            @endfor
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5">TOTAL ESTIMASI RAB</td>
                <td class="text-right nowrap">Rp ........................</td>
            </tr>
        </tfoot>
    </table>

    <div class="sec-heading">3. Rekomendasi Material</div>
    <table class="material-grid">
        <tr>
            <td>
                <div class="mat-tag">Material 1</div>
                <div class="mat-name blank-line">............................</div>
                <div class="mat-desc blank-line">Merek / Spesifikasi: ............</div>
                <div class="mat-price blank-line">Rp .................... / ......</div>
            </td>
            <td>
                <div class="mat-tag">Material 2</div>
                <div class="mat-name blank-line">............................</div>
                <div class="mat-desc blank-line">Merek / Spesifikasi: ............</div>
                <div class="mat-price blank-line">Rp .................... / ......</div>
            </td>
            <td>
                <div class="mat-tag">Material 3</div>
                <div class="mat-name blank-line">............................</div>
                <div class="mat-desc blank-line">Merek / Spesifikasi: ............</div>
                <div class="mat-price blank-line">Rp .................... / ......</div>
            </td>
        </tr>
    </table>

    <div class="sec-heading">4. Estimasi Jadwal Pengerjaan</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 18%;">Periode</th>
                <th style="width: 30%;">Tahapan</th>
                <th style="width: 52%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @for($j = 1; $j <= 5; $j++)
                <tr>
                    <td class="blank-line">Minggu ......</td>
                    <td class="blank-line">....................................</td>
                    <td class="blank-line">........................................................................</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <!-- HALAMAN 3 -->
    <div class="page-break"></div>
    <div class="accent-bar"></div>
    <div class="sec-heading">5. Hasil Akhir (Deliverables)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">No</th>
                <th style="width: 62%;">Dokumen / Berkas</th>
                <th style="width: 30%;">Format</th>
            </tr>
        </thead>
        <tbody>
            @for($k = 1; $k <= 5; $k++)
                <tr>
                    <td class="text-center">{{ $k }}</td>
                    <td class="blank-line">........................................................................</td>
                    <td class="blank-line">........................</td>
                </tr>
            @endfor
        </tbody>
    </table>

    <div class="sec-heading">6. Ketentuan Revisi</div>
    <ul class="bullet-list">
        <li>Jumlah revisi yang termasuk dalam paket ini: <strong>..........</strong> kali revisi.</li>
        <li>Revisi mencakup penyesuaian tata letak, warna, atau pilihan material.</li>
        <li>Biaya revisi tambahan di luar kuota: <strong>Rp ........................</strong> per sesi.</li>
        <li>Perubahan ruang lingkup pekerjaan secara mendasar dihitung sebagai penyesuaian proyek baru.</li>
    </ul>

    <div class="sec-heading" style="margin-top: 12px;">7. Rincian Biaya Jasa Desainer</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 34%;">Layanan</th>
                <th style="width: 44%;">Keterangan</th>
                <th style="width: 22%;" class="text-right">Biaya</th>
            </tr>
        </thead>
        <tbody>
            <tr><td><strong>Biaya Konsultasi Awal</strong></td><td>Sudah dibayarkan melalui platform DECOR</td><td class="text-right nowrap">Rp 250.000</td></tr>
            <tr><td class="blank-line">Biaya Desain &amp; RAB</td><td class="blank-line">....................................................</td><td class="text-right blank-line">Rp ..................</td></tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">TOTAL BIAYA JASA DESAINER</td>
                <td class="text-right nowrap">Rp ........................</td>
            </tr>
        </tfoot>
    </table>

    <div class="sec-heading" style="margin-top: 14px;">Persetujuan</div>
    <p style="font-size: 9.2px; color: #4B5563; margin: 0 0 8px 0;">
        Dengan menyetujui dokumen ini, kedua belah pihak menyatakan telah membaca, memahami, dan menyetujui seluruh ketentuan yang tercantum dalam proposal dan RAB ini.
    </p>
    <table class="sign-table">
        <tr>
            <td>
                <div class="sign-role">Mitra Desainer</div>
                <div class="sign-line"></div>
                <div class="sign-name">{{ $designerName }}</div>
                <div class="sign-date">{{ $dateLabel }}</div>
            </td>
            <td>
                <div class="sign-role">Klien</div>
                <div class="sign-line"></div>
                <div class="sign-name">{{ $clientName }}</div>
                <div class="sign-date">Tanggal: ............................</div>
            </td>
        </tr>
    </table>

    <div class="doc-footer">
        Dokumen resmi diterbitkan melalui platform <strong>DECOR</strong> · {{ $proposalNumber }}
    </div>
</body>
</html>

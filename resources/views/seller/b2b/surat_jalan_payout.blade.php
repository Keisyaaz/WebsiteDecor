<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>Decor Seller - Surat Jalan & Pencairan Dana</title>
 <script src="https://cdn.tailwindcss.com"></script>
 <script>
 tailwind.config = {
 theme: {
 extend: {
 colors: {
 primary: '#B5733A',
 'primary-dark': '#8A5229',
 secondary: '#E3DCD6',
 },
 fontFamily: {
 sans: ['"Plus Jakarta Sans"', 'sans-serif'],
 heading: ['"Poppins"', 'sans-serif'],
 },
 letterSpacing: {
 tight: '-0.02em',
 }
 }
 }
 }
 </script>
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
 <style>
 @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
 body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; color: #1F2937; }
 h1, h2, h3, h4, h5, h6, .font-heading, .hero-banner-text { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
 p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
 p { line-height: 1.6; }
 a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .cta-button, .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
 .bg-primary { background-color: #B5733A; }
 .text-primary { color: #B5733A; }
 .border-primary { border-color: #B5733A; }
 .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
 .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
 @media (max-width: 767px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 768px) {
 #sidebar.sidebar-hidden { transform: translateX(-100%); }
 #main-content.main-expanded { margin-left: 0 !important; }
 }

 /* Shipping status radio card checked styling */
 .ship-radio:checked + .ship-card { border-color: #B5733A; background-color: #FAF5EF; color: #261911; }
 .ship-radio:checked + .ship-card .ship-icon { background-color: #B5733A; color: #FFFFFF; border-color: #B5733A; }
 .ship-radio:checked + .ship-card .ship-dot { background-color: #B5733A; border-color: #B5733A; color: #FFFFFF; }
 .ship-radio:checked + .ship-card .ship-check { opacity: 1; }

 /* KHUSUS CETAK DOKUMEN SURAT JALAN RESMI */
 @media print {
 @page {
 size: A4 portrait;
 margin: 12mm;
 }
 body {
 background: #ffffff !important;
 color: #000000 !important;
 -webkit-print-color-adjust: exact !important;
 print-color-adjust: exact !important;
 }
 #sidebar, header, .no-print, button, #right-column, #header-banner, #escrow-summary-cards {
 display: none !important;
 }
 #main-content {
 margin-left: 0 !important;
 padding: 0 !important;
 min-height: auto !important;
 }
 .page-container {
 padding: 0 !important;
 max-width: 100% !important;
 }
 #surat-jalan-document {
 width: 100% !important;
 max-width: 100% !important;
 box-shadow: none !important;
 border: 2px solid #000000 !important;
 padding: 24px !important;
 border-radius: 0 !important;
 page-break-inside: avoid;
 }
 #surat-jalan-document table {
 border-collapse: collapse !important;
 }
 #surat-jalan-document th, #surat-jalan-document td {
 border: 1px solid #444444 !important;
 color: #000000 !important;
 }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('seller.partials.sidebar')

 <!-- Main Content -->
 <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
 @php
 $rfq = $order->rfq;
 $seller = $rfq->seller;
 $designerUser = $rfq->designer->user ?? null;
 $quotation = $order->quotation;
 $delivery = $order->delivery;
 $bast = $order->bast;
 $items = collect(($quotation && !empty($quotation->items)) ? $quotation->items : ($rfq->items ?? []));
 $totalUnits = $items->sum('qty');
 $dpAmount = (float) ($quotation->dp_amount ?? 0);
 $remainingAmount = (float) ($quotation->remaining_amount ?? 0);
 $statusLabels = [
 'PREPARING' => ['label' => 'Disiapkan', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
 'IN_TRANSIT' => ['label' => 'Dalam Perjalanan', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
 'DELIVERED' => ['label' => 'Tiba di Lokasi', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
 ];
 $orderStatusLabels = [
 'AWAITING_DP' => 'Menunggu DP',
 'IN_PRODUCTION' => 'Dalam Produksi',
 'READY_FOR_DELIVERY' => 'Siap Dikirim',
 'DELIVERED' => 'Tiba di Lokasi',
 'COMPLETED' => 'Selesai',
 'CANCELLED' => 'Dibatalkan',
 ];
 $payoutStatusLabels = [
 'NOT_ELIGIBLE' => ['label' => 'Belum Tersedia', 'class' => 'bg-gray-50 text-gray-600 border-gray-200'],
 'NOT_AVAILABLE' => ['label' => 'Belum Tersedia', 'class' => 'bg-gray-50 text-gray-600 border-gray-200'],
 'AVAILABLE' => ['label' => 'Siap Dicairkan', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
 'REQUESTED' => ['label' => 'Sedang Diproses', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
 'PAID' => ['label' => 'Sudah Ditransfer', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
 ];
 $orderStatusLabel = $orderStatusLabels[$order->status] ?? str_replace('_', ' ', $order->status);
 $payoutStatus = $payoutStatusLabels[$order->payout_status] ?? ['label' => str_replace('_', ' ', $order->payout_status), 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
 $deliveryStatus = $delivery ? ($statusLabels[$delivery->status] ?? ['label' => $delivery->status, 'class' => 'bg-gray-50 text-gray-700 border-gray-200']) : null;
 @endphp

 <!-- Topbar Header -->
 @include('seller.partials.header', ['title' => 'Surat Jalan & Pencairan Dana'])

 <!-- Body Container -->
 <div class="page-container p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
 @if(session('success'))
 <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold no-print">
 <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
 </div>
 @endif
 @if($errors->any())
 <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs no-print">
 <ul class="list-disc list-inside space-y-0.5">
 @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
 </ul>
 </div>
 @endif

 <!-- Page Header -->
 <div id="header-banner" class="flex flex-col md:flex-row md:items-center justify-between gap-4 no-print">
 <div class="flex items-center gap-3.5 min-w-0">
 <a href="{{ b2b_route('seller.b2b.produksi', $order) }}" title="Kembali ke Manajemen Produksi"
 class="w-10 h-10 rounded-xl bg-white border border-gray-200 hover:border-primary/40 hover:text-primary text-gray-600 flex items-center justify-center shrink-0 shadow-xs transition-colors">
 <i class="fa-solid fa-arrow-left text-xs"></i>
 </a>
 <div class="min-w-0">
 <div class="flex flex-wrap items-center gap-2.5">
 <h1 class="text-xl font-bold text-gray-900 leading-tight">{{ $rfq->project_name }}</h1>
 @if($delivery)
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $deliveryStatus['class'] }}">
 {{ $deliveryStatus['label'] }}
 </span>
 @else
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $order->status === 'READY_FOR_DELIVERY' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
 {{ $orderStatusLabel }}
 </span>
 @endif
 </div>
 <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-xs text-gray-500">
 <span class="inline-flex items-center gap-1.5 font-medium text-gray-700 tabular-nums">
 <i class="fa-solid fa-hashtag text-[10px] text-primary"></i>{{ $delivery ? $delivery->surat_jalan_number : $order->order_number }}
 </span>
 @if($delivery)
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-truck text-[10px] text-gray-400"></i>{{ $delivery->courier_service }}
 </span>
 @if($delivery->vehicle_plate)
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-id-card text-[10px] text-gray-400"></i>{{ $delivery->vehicle_plate }}
 </span>
 @endif
 @else
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-cubes text-[10px] text-gray-400"></i>{{ $totalUnits ?: $items->count() }} Unit
 </span>
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-regular fa-user text-[10px] text-gray-400"></i>{{ $designerUser->full_name ?? 'Desainer' }}
 </span>
 @if($rfq->delivery_address)
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-location-dot text-[10px] text-gray-400"></i>{{ \Illuminate\Support\Str::limit($rfq->delivery_address, 42) }}
 </span>
 @endif
 @endif
 </div>
 </div>
 </div>

 @if($delivery)
 <div class="flex items-center shrink-0">
 <button onclick="window.print()" class="h-10 px-4 rounded-xl bg-primary text-white text-xs font-bold hover:bg-[#8C4E1E] transition-all shadow-sm inline-flex items-center cursor-pointer">
 <i class="fa-solid fa-print mr-2"></i> Cetak Surat Jalan (A4)
 </button>
 </div>
 @endif
 </div>

 <!-- Ringkasan Pembayaran & Pencairan -->
 <div id="escrow-summary-cards" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6 no-print">
 <!-- Tahap 1: DP -->
 <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between gap-2">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">DP {{ $quotation->dp_percentage ?? 0 }}%</span>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $order->dp_paid_at ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-50 text-gray-500 border-gray-200' }}">
 {{ $order->dp_paid_at ? 'Telah Disetor' : 'Belum Disetor' }}
 </span>
 </div>
 <p class="text-2xl font-bold text-emerald-600 tabular-nums">Rp {{ number_format($dpAmount, 0, ',', '.') }}</p>
 <p class="text-xs text-gray-500">
 {{ $order->dp_paid_at ? 'Masuk pada ' . $order->dp_paid_at->format('d M Y') : 'Menunggu pembayaran DP' }}
 </p>
 </div>

 <!-- Tahap 2: Pelunasan -->
 <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between gap-2">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pelunasan</span>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $order->payment_status === 'RELEASED_TO_SELLER' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
 {{ $order->payment_status === 'RELEASED_TO_SELLER' ? 'Dicairkan' : 'Ditahan Sistem' }}
 </span>
 </div>
 <p class="text-2xl font-bold text-primary tabular-nums">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</p>
 <p class="text-xs text-gray-500">
 {{ $order->payment_status === 'RELEASED_TO_SELLER' ? 'Telah diteruskan ke saldo toko' : 'Diteruskan saat barang diterima' }}
 </p>
 </div>

 <!-- Pencairan Dana -->
 <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-2">
 <div class="flex items-center justify-between gap-2">
 <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Pencairan</span>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $payoutStatus['class'] }}">
 {{ $payoutStatus['label'] }}
 </span>
 </div>
 <p class="text-2xl font-bold text-gray-900 tabular-nums">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</p>
 <p class="text-xs text-gray-500">
 @if($order->payout_status === 'REQUESTED')
 Diajukan {{ $order->payout_requested_at?->format('d M Y H:i') ?? '' }}
 @elseif($order->payout_status === 'PAID')
 Telah ditransfer ke rekening toko
 @elseif($order->payout_status === 'AVAILABLE')
 Dana siap dicairkan
 @else
 Tersedia setelah konfirmasi desainer
 @endif
 </p>
 </div>
 </div>

 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
 <!-- Kolom Kiri: Dokumen Fisik Surat Jalan / Form Pembuatan -->
 @if($delivery)
 <div id="surat-jalan-document" class="xl:col-span-8 bg-white p-4 sm:p-8 rounded-xl border border-gray-100 shadow-sm space-y-6">
 <!-- Kop Surat Jalan -->
 <div class="border-b-2 border-gray-800 pb-6 flex items-start justify-between">
 <div>
 <h3 class="text-base sm:text-lg font-bold text-gray-900 tracking-wider">SURAT JALAN PENGIRIMAN FURNITUR PROYEK</h3>
 <p class="text-xs text-gray-500 font-mono mt-0.5">NOMOR: {{ $delivery->surat_jalan_number }}</p>
 </div>
 <div class="text-right">
 <span class="text-base sm:text-lg font-bold tracking-widest text-primary uppercase">DECOR</span>
 <p class="text-[10px] text-gray-400">Pengiriman Proyek Terintegrasi</p>
 </div>
 </div>

 <!-- Detail Pengirim & Penerima -->
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 text-xs">
 <div class="p-4 bg-gray-50 rounded-xl space-y-1">
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pengirim / Workshop:</p>
 <p class="font-bold text-gray-900">{{ $seller->store_name }}</p>
 <p class="text-gray-600">{{ $seller->store_address ?: ($seller->city ?: 'Indonesia') }}</p>
 <p class="text-gray-500">PIC: {{ $seller->phone_number ?: '-' }}</p>
 </div>
 <div class="p-4 bg-gray-50 rounded-xl space-y-1">
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tujuan Penerima:</p>
 <p class="font-bold text-gray-900">{{ $delivery->recipient_name ?: ($designerUser->full_name ?? 'Desainer') }}</p>
 <p class="text-gray-600">{{ $delivery->destination_address }}</p>
 <p class="text-gray-500">PIC Lapangan: {{ $delivery->recipient_phone ?: '-' }}</p>
 </div>
 </div>

 <!-- Info Ekspedisi -->
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[9px] text-gray-400 uppercase font-bold">Ekspedisi</p>
 <p class="font-bold text-gray-800">{{ $delivery->courier_service }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[9px] text-gray-400 uppercase font-bold">Driver</p>
 <p class="font-bold text-gray-800">{{ $delivery->driver_name ?: '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[9px] text-gray-400 uppercase font-bold">Nopol</p>
 <p class="font-bold text-gray-800">{{ $delivery->vehicle_plate ?: '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[9px] text-gray-400 uppercase font-bold">Tanggal Kirim</p>
 <p class="font-bold text-gray-800">{{ $delivery->delivery_date?->format('d M Y') ?? '-' }}</p>
 </div>
 </div>

 <!-- Tabel Manifes Muatan -->
 <div>
 <h4 class="text-xs font-bold text-gray-900 mb-3 uppercase tracking-wider">Daftar Barang Muatan Truk:</h4>
 <div class="overflow-x-auto border border-gray-200 rounded-xl">
 <table class="w-full text-left text-xs min-w-[540px]">
 <thead class="bg-gray-100 text-gray-600 font-bold border-b border-gray-200">
 <tr>
 <th class="p-3">No</th>
 <th class="p-3">Item Furnitur</th>
 <th class="p-3">Keterangan / Harga</th>
 <th class="p-3 text-center">Jumlah</th>
 <th class="p-3">Packaging & Segel</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse($items as $index => $item)
 <tr>
 <td class="p-3 font-bold text-gray-500">{{ $index + 1 }}</td>
 <td class="p-3 font-bold text-gray-900">{{ $item['name'] ?? 'Item furnitur' }}</td>
 <td class="p-3 text-gray-600">{{ !empty($item['note']) ? $item['note'] : (isset($item['unit_price']) ? 'Rp ' . number_format((float) $item['unit_price'], 0, ',', '.') . ' / unit' : '-') }}</td>
 <td class="p-3 text-center font-bold text-primary">{{ $item['qty'] ?? 0 }} {{ $item['unit'] ?? 'Unit' }}</td>
 <td class="p-3 text-emerald-700 font-medium">Corner Foam + Segel (Aman)</td>
 </tr>
 @empty
 <tr><td colspan="5" class="p-4 text-center text-gray-500">Tidak ada rincian item.</td></tr>
 @endforelse
 </tbody>
 <tfoot class="bg-gray-50 font-bold text-gray-800 border-t border-gray-200">
 <tr>
 <td colspan="3" class="p-3 text-right">Total Muatan Fisik:</td>
 <td class="p-3 text-center text-primary text-sm font-bold">{{ $totalUnits ?: $items->count() }} Unit</td>
 <td class="p-3 text-gray-500 font-normal">Kondisi 100% Baru & Tersegel</td>
 </tr>
 </tfoot>
 </table>
 </div>
 </div>

 <!-- Tanda Tangan Digital -->
 @php
 $signers = [
 [
 'role' => 'workshop',
 'label' => 'Petugas Workshop',
 'name' => $seller->store_name,
 'url' => $delivery->workshop_signature_url,
 'at' => $delivery->workshop_signed_at,
 'tone' => 'primary',
 'can_sign' => true,
 'pending' => 'Belum ditandatangani',
 ],
 [
 'role' => 'driver',
 'label' => 'Driver Ekspedisi Kargo',
 'name' => $delivery->driver_name ?: '-',
 'url' => $delivery->driver_signature_url,
 'at' => $delivery->driver_signed_at,
 'tone' => 'gray',
 'can_sign' => false,
 'pending' => 'Ditandatangani driver saat barang tiba',
 ],
 [
 'role' => 'recipient',
 'label' => 'Penerima Lokasi Proyek',
 'name' => $delivery->recipient_name ?: ($designerUser->full_name ?? 'Desainer'),
 'url' => $delivery->recipient_signature_url,
 'at' => $delivery->recipient_signed_at,
 'tone' => 'gray',
 'can_sign' => false,
 'pending' => 'Ditandatangani saat konfirmasi terima barang',
 ],
 ];
 @endphp
 <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-gray-100 text-center text-xs"
 data-signature-url="{{ b2b_route('seller.b2b.surat_jalan.signature', $delivery) }}">
 @foreach($signers as $signer)
 <div class="p-4 rounded-xl border space-y-2 {{ $signer['url'] ? 'bg-emerald-50/40 border-emerald-200' : ($signer['tone'] === 'primary' ? 'bg-[#FAF8F6] border-primary/30' : 'bg-gray-50 border-gray-100') }}">
 <p class="font-bold text-gray-600">{{ $signer['label'] }}</p>
 <div class="h-16 flex items-center justify-center">
 @if($signer['url'])
 <img src="{{ asset('storage/' . $signer['url']) }}" alt="Tanda tangan {{ $signer['label'] }}" class="max-h-16 object-contain">
 @elseif($signer['can_sign'])
 <button type="button"
 class="sig-open inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-dashed border-gray-300 text-[11px] font-bold text-gray-500 hover:border-primary hover:text-primary transition-all"
 data-role="{{ $signer['role'] }}"
 data-label="{{ $signer['label'] }}"
 data-name="{{ $signer['name'] }}">
 <i class="fa-solid fa-signature"></i> Tanda Tangan
 </button>
 @else
 <div class="no-print flex flex-col items-center gap-1 text-gray-400">
 <i class="fa-solid fa-lock text-base"></i>
 <span class="text-[9px] font-bold uppercase tracking-wider">Saat Barang Tiba</span>
 </div>
 <div class="hidden print:block w-32 border-b border-gray-400 mt-10"></div>
 @endif
 </div>
 <p class="font-bold text-gray-800">{{ $signer['name'] }}</p>
 @if($signer['url'])
 <p class="text-[9px] font-bold text-emerald-600">
 <i class="fa-solid fa-circle-check"></i> Ditandatangani {{ $signer['at']?->format('d M Y H:i') }}
 </p>
 @if($signer['can_sign'])
 <button type="button"
 class="sig-open text-[9px] text-gray-400 underline hover:text-primary"
 data-role="{{ $signer['role'] }}"
 data-label="{{ $signer['label'] }}"
 data-name="{{ $signer['name'] }}">
 Ganti tanda tangan
 </button>
 @endif
 @else
 <p class="text-[9px] text-gray-400">{{ $signer['pending'] }}</p>
 @endif
 </div>
 @endforeach
 </div>
 </div>
 @else
 <div class="xl:col-span-8 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-2">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-file-invoice text-primary mr-2"></i> Terbitkan Surat Jalan
 </h3>
 @if($order->status === 'READY_FOR_DELIVERY')
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap bg-blue-50 text-blue-700 border-blue-200">Siap Dikirim</span>
 @endif
 </div>

 <div class="p-6 space-y-5">
 @if($order->status === 'READY_FOR_DELIVERY')
 @php
 $courierPresets = [
 ['name' => 'Armada Internal Workshop', 'driver' => 'Budi Santoso', 'plate' => 'D 8421 KQ'],
 ['name' => 'JNE Trucking (JTR)', 'driver' => 'Hendra Wijaya', 'plate' => 'B 9104 TUX'],
 ['name' => 'SiCepat Gokil (Kargo)', 'driver' => 'Agus Pratama', 'plate' => 'B 9582 UCD'],
 ['name' => 'Lalamove Engkel / Box', 'driver' => 'Dedi Kurniawan', 'plate' => 'D 8735 FA'],
 ['name' => 'Deliveree Truk Box', 'driver' => 'Slamet Riyadi', 'plate' => 'B 9247 KXA'],
 ];
 $defaultRecipientPhone = $designerUser->phone
 ?? $designerUser->phone_number
 ?? $rfq->designer->phone_number
 ?? $rfq->designer->phone
 ?? '0812-8840-2190';
 @endphp
 <form method="POST" action="{{ b2b_route('seller.b2b.surat_jalan.store') }}" class="space-y-4 text-xs">
 @csrf
 <input type="hidden" name="order_id" value="{{ $order->id }}">

 <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Ekspedisi / Kargo *</label>
 <select id="courier-service-select" name="courier_service" required class="w-full h-10 border border-gray-200 rounded-xl px-3.5 bg-white focus:outline-none focus:border-primary">
 <option value="">-- Pilih Ekspedisi / Armada Kargo --</option>
 @foreach($courierPresets as $preset)
 <option value="{{ $preset['name'] }}"
 data-driver="{{ $preset['driver'] }}"
 data-plate="{{ $preset['plate'] }}"
 @selected(old('courier_service') === $preset['name'])>
 {{ $preset['name'] }}
 </option>
 @endforeach
 </select>
 </div>
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Tanggal Kirim *</label>
 <input type="date" name="delivery_date" value="{{ old('delivery_date', now()->toDateString()) }}" required class="w-full h-10 border border-gray-200 rounded-xl px-3.5 focus:outline-none focus:border-primary">
 </div>
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Nama Driver</label>
 <input id="driver-name-input" type="text" name="driver_name" value="{{ old('driver_name') }}" placeholder="Otomatis terisi saat pilih ekspedisi" class="w-full h-10 border border-gray-200 rounded-xl px-3.5 focus:outline-none focus:border-primary">
 </div>
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Nomor Polisi</label>
 <input id="vehicle-plate-input" type="text" name="vehicle_plate" value="{{ old('vehicle_plate') }}" placeholder="Otomatis terisi saat pilih ekspedisi" class="w-full h-10 border border-gray-200 rounded-xl px-3.5 focus:outline-none focus:border-primary">
 </div>
 <div class="space-y-1.5 sm:col-span-2">
 <label class="font-bold text-gray-700">Alamat Tujuan *</label>
 <textarea name="destination_address" rows="2" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-primary">{{ old('destination_address', $rfq->delivery_address) }}</textarea>
 </div>
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Nama Penerima</label>
 <input type="text" name="recipient_name" value="{{ old('recipient_name', $designerUser->full_name ?? '') }}" placeholder="Nama penerima di lokasi" class="w-full h-10 border border-gray-200 rounded-xl px-3.5 focus:outline-none focus:border-primary">
 </div>
 <div class="space-y-1.5">
 <label class="font-bold text-gray-700">Telepon Penerima</label>
 <input type="text" name="recipient_phone" value="{{ old('recipient_phone', $defaultRecipientPhone) }}" placeholder="cth: 0812xxxxxxxx" class="w-full h-10 border border-gray-200 rounded-xl px-3.5 focus:outline-none focus:border-primary">
 </div>
 </div>

 <button type="submit" class="h-11 bg-primary hover:bg-[#8C4E1E] text-white px-6 rounded-xl font-bold text-xs transition-all shadow-sm inline-flex items-center cursor-pointer">
 <i class="fa-solid fa-truck-fast mr-2"></i> Terbitkan Surat Jalan &amp; Tandai Dikirim
 </button>
 </form>

 <script>
 (function() {
 const courierSelect = document.getElementById('courier-service-select');
 const driverInput = document.getElementById('driver-name-input');
 const plateInput = document.getElementById('vehicle-plate-input');
 if (!courierSelect || !driverInput || !plateInput) return;

 courierSelect.addEventListener('change', function () {
 const opt = this.options[this.selectedIndex];
 if (!opt || !opt.value) return;
 driverInput.value = opt.dataset.driver || '';
 plateInput.value = opt.dataset.plate || '';
 });
 })();
 </script>
 @else
 @php
 $prodDone = (int) $order->progress_percent >= 100;
 $finalPaid = !empty($order->final_paid_at) || in_array($order->payment_status, ['PAID_IN_FULL', 'RELEASED_TO_SELLER'], true);
 @endphp
 <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-xl text-xs text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
 <div class="space-y-0.5">
 <p class="font-bold">Belum Siap Dikirim</p>
 <p class="text-amber-800/90">Selesaikan seluruh 5 tahap produksi (100%) dan pelunasan untuk menerbitkan surat jalan.</p>
 </div>
 <a href="{{ b2b_route('seller.b2b.produksi', $order) }}" class="h-9 inline-flex bg-primary hover:bg-[#8C4E1E] text-white px-4 rounded-lg font-bold text-xs transition-all shadow-xs items-center shrink-0 whitespace-nowrap">
 <i class="fa-solid fa-list-check mr-2"></i> Manajemen Produksi
 </a>
 </div>

 <!-- Syarat Penerbitan Surat Jalan -->
 <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
 <div class="p-3.5 rounded-xl border border-gray-100 bg-[#FCFAF7] flex items-center justify-between gap-3">
 <div class="flex items-center gap-2.5 min-w-0">
 <span class="w-7 h-7 rounded-lg {{ $prodDone ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 'bg-amber-50 text-amber-600 border-amber-200' }} border flex items-center justify-center text-xs shrink-0">
 <i class="fa-solid {{ $prodDone ? 'fa-check' : 'fa-bars-progress' }}"></i>
 </span>
 <div class="min-w-0">
 <p class="font-bold text-gray-800 truncate">Progres Produksi</p>
 <p class="text-[11px] text-gray-500 tabular-nums">{{ (int) $order->progress_percent }}% dari 100%</p>
 </div>
 </div>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $prodDone ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
 {{ $prodDone ? 'Selesai' : 'Berjalan' }}
 </span>
 </div>

 <div class="p-3.5 rounded-xl border border-gray-100 bg-[#FCFAF7] flex items-center justify-between gap-3">
 <div class="flex items-center gap-2.5 min-w-0">
 <span class="w-7 h-7 rounded-lg {{ $finalPaid ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 'bg-gray-100 text-gray-500 border-gray-200' }} border flex items-center justify-center text-xs shrink-0">
 <i class="fa-solid {{ $finalPaid ? 'fa-check' : 'fa-wallet' }}"></i>
 </span>
 <div class="min-w-0">
 <p class="font-bold text-gray-800 truncate">Pelunasan Pesanan</p>
 <p class="text-[11px] text-gray-500 tabular-nums">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</p>
 </div>
 </div>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $finalPaid ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-gray-50 text-gray-600 border-gray-200' }}">
 {{ $finalPaid ? 'Lunas' : 'Menunggu' }}
 </span>
 </div>
 </div>

 <!-- Pratinjau Daftar Barang yang Akan Dikirim -->
 <div class="space-y-2.5">
 <div class="flex items-center justify-between">
 <h4 class="text-xs font-bold text-gray-800">Daftar Barang yang Akan Dikirim</h4>
 <span class="text-[11px] font-semibold text-gray-500 tabular-nums">{{ $totalUnits ?: $items->count() }} Unit</span>
 </div>
 <div class="overflow-x-auto border border-gray-100 rounded-xl">
 <table class="w-full text-left text-xs table-auto">
 <thead class="bg-[#FAF5EF]/70 text-gray-500 font-bold border-b border-gray-100 text-[10px] uppercase tracking-wider">
 <tr>
 <th class="pl-4 pr-3 py-2.5">Item Furnitur</th>
 <th class="px-3 py-2.5">Catatan</th>
 <th class="pl-3 pr-4 py-2.5 text-right">Jumlah</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse($items as $item)
 <tr>
 <td class="pl-4 pr-3 py-3 font-semibold text-gray-900">{{ $item['name'] ?? 'Item furnitur' }}</td>
 <td class="px-3 py-3 text-gray-500">{{ !empty($item['note']) ? $item['note'] : (isset($item['unit_price']) ? 'Rp ' . number_format((float) $item['unit_price'], 0, ',', '.') . ' / unit' : '-') }}</td>
 <td class="pl-3 pr-4 py-3 text-right font-bold text-primary tabular-nums whitespace-nowrap">{{ $item['qty'] ?? 0 }} {{ $item['unit'] ?? 'Unit' }}</td>
 </tr>
 @empty
 <tr>
 <td colspan="3" class="p-4 text-center text-gray-400">Belum ada rincian item.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 @endif
 </div>
 </div>
 @endif

 <!-- Kolom Kanan (Sticky): Tracking & Konfirmasi Terima Barang -->
 <div id="right-column" class="xl:col-span-4 xl:sticky xl:top-24 space-y-6 no-print">
 @if($delivery)
 <!-- Update Status Pengiriman (Berurutan & Tidak Bisa Mundur) -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between gap-2">
 <h4 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-location-dot text-primary mr-2"></i> Status Pengiriman
 </h4>
 @if($order->status === \App\Models\B2bOrder::STATUS_COMPLETED)
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap bg-emerald-50 text-emerald-700 border-emerald-200">Selesai</span>
 @elseif($delivery->status === 'DELIVERED')
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap bg-emerald-50 text-emerald-700 border-emerald-200">Tiba di Lokasi</span>
 @endif
 </div>

 <div class="px-5 pt-3.5 pb-5">
 @if($order->status === \App\Models\B2bOrder::STATUS_COMPLETED)
 <div class="p-3.5 bg-emerald-50/70 border border-emerald-200 rounded-lg text-xs text-emerald-900 space-y-1">
 <p class="font-bold">Barang Sudah Diterima</p>
 <p class="text-[11px] text-emerald-800/90">Pengiriman telah selesai dan dikonfirmasi desainer.</p>
 </div>
 @else
 @php
 $stageOrderMap = ['PREPARING' => 1, 'IN_TRANSIT' => 2, 'DELIVERED' => 3];
 $currentStageIdx = $stageOrderMap[$delivery->status] ?? 1;
 $isDeliveredLocked = $currentStageIdx >= 3;
 $shippingOptions = [
 ['idx' => 1, 'value' => 'PREPARING', 'label' => 'Disiapkan / Muat Barang', 'icon' => 'fa-box-open'],
 ['idx' => 2, 'value' => 'IN_TRANSIT', 'label' => 'Dalam Perjalanan', 'icon' => 'fa-truck-fast'],
 ['idx' => 3, 'value' => 'DELIVERED', 'label' => 'Tiba di Lokasi', 'icon' => 'fa-location-dot'],
 ];
 @endphp
 <form method="POST" action="{{ b2b_route('seller.b2b.surat_jalan.update', $delivery) }}" class="space-y-3.5">
 @csrf
 @method('PUT')

 <!-- 3 Tahap Pengiriman Berurutan (Tidak Bisa Mundur / Lompat) -->
 <div class="space-y-2">
 @foreach($shippingOptions as $opt)
 @php
 $isPast = $opt['idx'] < $currentStageIdx;
 $isCurrent = $opt['idx'] === $currentStageIdx;
 $isNext = $opt['idx'] === $currentStageIdx + 1;
 $isFutureLocked = $opt['idx'] > $currentStageIdx + 1;
 $isDisabled = $isPast || $isFutureLocked || $isDeliveredLocked;
 @endphp
 <label class="block {{ $isDisabled ? 'cursor-not-allowed' : 'cursor-pointer' }}">
 <input type="radio" name="status" value="{{ $opt['value'] }}" class="sr-only ship-radio"
 @checked($isCurrent)
 @disabled($isDisabled)>
 <div class="ship-card px-3 py-2.5 rounded-lg border flex items-center justify-between gap-2.5 transition-all
 {{ $isPast ? 'border-emerald-200/80 bg-emerald-50/40 text-emerald-900/75' : ($isFutureLocked ? 'border-gray-100 bg-gray-50/70 text-gray-400 opacity-65' : 'border-gray-200 bg-white hover:border-primary/50 text-gray-700') }}">
 <span class="flex items-center gap-2.5 min-w-0">
 <span class="ship-icon w-7 h-7 rounded-md border flex items-center justify-center text-[11px] shrink-0 transition-colors
 {{ $isPast ? 'bg-emerald-100 border-emerald-200 text-emerald-700' : 'bg-gray-50 border-gray-200 text-gray-500' }}">
 <i class="fa-solid {{ $isPast ? 'fa-check' : $opt['icon'] }}"></i>
 </span>
 <span class="text-xs font-semibold truncate">{{ $opt['label'] }}</span>
 </span>
 @if($isPast)
 <span class="text-[10px] font-bold text-emerald-700 shrink-0">Selesai</span>
 @elseif($isFutureLocked)
 <i class="fa-solid fa-lock text-[10px] text-gray-300 shrink-0"></i>
 @else
 <span class="ship-dot w-4 h-4 rounded-full border border-gray-300 flex items-center justify-center shrink-0 transition-all">
 <i class="ship-check fa-solid fa-check text-[8px] opacity-0 transition-opacity"></i>
 </span>
 @endif
 </div>
 </label>
 @endforeach
 </div>

 @if($isDeliveredLocked)
 <p class="text-[11px] text-gray-500 bg-[#FAF5EF] border border-[#EFE5DA] rounded-lg px-3 py-2.5">
 Barang telah tiba di lokasi. Menunggu konfirmasi penerimaan dari desainer.
 </p>
 @else
 <!-- Opsional: Ubah Driver / Nomor Polisi (Disembunyikan agar tidak dobel dengan Surat Jalan) -->
 <div>
 <button type="button" onclick="document.getElementById('driver-edit-fields').classList.toggle('hidden')"
 class="text-[11px] font-semibold text-gray-500 hover:text-primary inline-flex items-center gap-1.5 transition-colors cursor-pointer">
 <i class="fa-solid fa-pen text-[9px]"></i>
 <span>Ubah driver / nomor polisi</span>
 </button>
 <div id="driver-edit-fields" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-2.5">
 <div class="space-y-1">
 <label class="block text-[11px] font-semibold text-gray-600">Driver</label>
 <input type="text" name="driver_name" value="{{ $delivery->driver_name }}" placeholder="Nama driver"
 class="w-full h-9 bg-white border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/15 rounded-lg px-3 text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none transition-all">
 </div>
 <div class="space-y-1">
 <label class="block text-[11px] font-semibold text-gray-600">Nomor Polisi</label>
 <input type="text" name="vehicle_plate" value="{{ $delivery->vehicle_plate }}" placeholder="B 1234 XYZ"
 class="w-full h-9 bg-white border border-gray-200 focus:border-primary focus:ring-2 focus:ring-primary/15 rounded-lg px-3 text-xs font-medium uppercase text-gray-800 placeholder:text-gray-400 placeholder:normal-case focus:outline-none transition-all">
 </div>
 </div>
 </div>

 <button type="submit" class="w-full h-10 bg-primary hover:bg-[#8C4E1E] text-white rounded-lg font-bold text-xs transition-all shadow-xs cursor-pointer">
 Simpan Status
 </button>
 @endif
 </form>
 @endif
 </div>
 </div>
 @endif

 <!-- Info Konfirmasi Terima Barang & Pencairan Dana -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-box-open text-primary mr-2"></i> Konfirmasi Penerimaan
 </h3>
 </div>

 <div class="p-6 space-y-4">
 @if($bast?->signed_at)
 <div class="p-4 bg-emerald-50/70 border border-emerald-200 rounded-xl text-xs text-emerald-900 space-y-1">
 <p class="font-bold">Barang Sudah Diterima</p>
 <p class="text-[11px] text-emerald-800">{{ $bast->bast_number }} &bull; {{ $bast->signed_at->format('d M Y H:i') }}</p>
 <p class="text-[11px] text-emerald-800/90">{{ $bast->is_accepted ? 'Diterima dalam kondisi baik.' : 'Diterima dengan catatan perbaikan.' }}</p>
 </div>
 @else
 <div class="p-4 bg-amber-50/70 border border-amber-200 rounded-xl text-xs text-amber-900 space-y-1">
 <p class="font-bold">Menunggu Konfirmasi Desainer</p>
 <p class="text-amber-800/90 leading-relaxed">Pelunasan Rp {{ number_format($remainingAmount, 0, ',', '.') }} diteruskan otomatis setelah {{ $designerUser->full_name ?? 'desainer' }} mengonfirmasi penerimaan {{ $totalUnits ?: $items->count() }} unit barang.</p>
 </div>
 @endif

 @if($order->payout_status === 'AVAILABLE')
 <form method="POST" action="{{ b2b_route('seller.b2b.payout.request', $order) }}">
 @csrf
 <button type="submit" class="w-full h-10 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-sm cursor-pointer">
 <i class="fa-solid fa-money-bill-transfer mr-2"></i> Ajukan Pencairan Dana
 </button>
 </form>
 @endif

 <a href="{{ b2b_route('seller.b2b.negosiasi', $rfq) }}" class="w-full h-10 bg-[#FAF1E8] hover:bg-primary hover:text-white text-primary border border-primary/20 hover:border-primary rounded-xl font-bold text-xs flex items-center justify-center transition-all">
 <i class="fa-solid fa-comments mr-2"></i> Diskusi dengan Desainer
 </a>
 </div>
 </div>
 </div>
 </div>
 </div>
 </main>

 <!-- Modal Tanda Tangan Digital -->
 <div id="signature-modal" class="fixed inset-0 z-[70] hidden items-center justify-center p-4 no-print">
 <div class="absolute inset-0 bg-black/60" data-sig-close></div>
 <div class="relative w-full max-w-lg bg-white rounded-xl shadow-2xl p-6 space-y-4">
 <div>
 <h3 class="font-bold text-sm text-gray-900">
 Tanda Tangan <span id="sig-role-label" class="text-primary"></span>
 </h3>
 <p class="text-[11px] text-gray-500">Nama: <b id="sig-role-name" class="text-gray-700"></b></p>
 </div>

 <div class="border-2 border-dashed border-gray-200 rounded-xl bg-gray-50 p-1">
 <canvas id="signature-canvas" class="w-full bg-white rounded-lg touch-none" style="height: 200px;"></canvas>
 </div>

 <p class="text-[10px] text-gray-400">
 <i class="fa-solid fa-hand-pointer mr-1"></i>
 Gambar tanda tangan menggunakan mouse atau layar sentuh.
 </p>

 <p id="sig-error" class="hidden text-[11px] text-red-600 font-semibold"></p>

 <div class="flex items-center justify-between gap-2 pt-1">
 <button type="button" id="sig-clear" class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all">
 <i class="fa-solid fa-eraser mr-1"></i> Hapus
 </button>
 <div class="flex items-center gap-2">
 <button type="button" data-sig-close class="px-4 py-2.5 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all">
 Batal
 </button>
 <button type="button" id="sig-save" class="px-5 py-2.5 rounded-xl bg-primary hover:bg-[#8C4E1E] text-white text-xs font-bold transition-all shadow-md disabled:opacity-40 disabled:cursor-not-allowed">
 <i class="fa-solid fa-check mr-1"></i> Simpan
 </button>
 </div>
 </div>
 </div>
 </div>

 <script>
 const toggleBtn = document.getElementById('toggle-sidebar');
 const sidebar = document.getElementById('sidebar');
 const main = document.getElementById('main-content');
 const backdrop = document.getElementById('sidebar-backdrop');
 const closeBtns = document.querySelectorAll('.close-sidebar-btn');

 function toggleSidebar() {
 if (window.innerWidth < 1280) {
 sidebar.classList.toggle('sidebar-open');
 if (backdrop) backdrop.classList.toggle('hidden');
 } else {
 sidebar.classList.toggle('sidebar-hidden');
 main.classList.toggle('main-expanded');
 }
 }

 function closeSidebarMobile() {
 if (window.innerWidth < 1280) {
 sidebar.classList.remove('sidebar-open');
 if (backdrop) backdrop.classList.add('hidden');
 }
 }

 if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
 if (backdrop) backdrop.addEventListener('click', closeSidebarMobile);
 closeBtns.forEach(btn => btn.addEventListener('click', closeSidebarMobile));

 // ------------------------------------------------ Tanda tangan digital
 (function () {
 const modal = document.getElementById('signature-modal');
 const canvas = document.getElementById('signature-canvas');
 if (!modal || !canvas) { return; }

 const ctx = canvas.getContext('2d');
 const signatureUrl = document.querySelector('[data-signature-url]')?.dataset.signatureUrl;
 const roleLabel = document.getElementById('sig-role-label');
 const roleName = document.getElementById('sig-role-name');
 const errorBox = document.getElementById('sig-error');
 const saveBtn = document.getElementById('sig-save');

 let role = null;
 let drawing = false;
 let hasInk = false;
 let lastPoint = null;

 function resizeCanvas() {
 const dpr = window.devicePixelRatio || 1;
 const rect = canvas.getBoundingClientRect();
 canvas.width = Math.max(1, Math.round(rect.width * dpr));
 canvas.height = Math.max(1, Math.round(rect.height * dpr));
 ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
 ctx.lineWidth = 2.2;
 ctx.lineCap = 'round';
 ctx.lineJoin = 'round';
 ctx.strokeStyle = '#111827';
 hasInk = false;
 }

 function openModal(button) {
 if (!signatureUrl) { return; }
 role = button.dataset.role;
 roleLabel.textContent = button.dataset.label;
 roleName.textContent = button.dataset.name;
 errorBox.classList.add('hidden');
 saveBtn.disabled = false;
 modal.classList.remove('hidden');
 modal.classList.add('flex');
 requestAnimationFrame(resizeCanvas);
 }

 function closeModal() {
 modal.classList.add('hidden');
 modal.classList.remove('flex');
 role = null;
 }

 function pointFrom(event) {
 const rect = canvas.getBoundingClientRect();
 return { x: event.clientX - rect.left, y: event.clientY - rect.top };
 }

 document.querySelectorAll('.sig-open').forEach(function (button) {
 button.addEventListener('click', function () { openModal(button); });
 });

 modal.querySelectorAll('[data-sig-close]').forEach(function (element) {
 element.addEventListener('click', closeModal);
 });

 canvas.addEventListener('pointerdown', function (event) {
 event.preventDefault();
 drawing = true;
 hasInk = true;
 lastPoint = pointFrom(event);
 ctx.beginPath();
 ctx.moveTo(lastPoint.x, lastPoint.y);
 ctx.lineTo(lastPoint.x + 0.1, lastPoint.y + 0.1);
 ctx.stroke();
 if (canvas.setPointerCapture) { canvas.setPointerCapture(event.pointerId); }
 });

 canvas.addEventListener('pointermove', function (event) {
 if (!drawing || !lastPoint) { return; }
 event.preventDefault();
 const point = pointFrom(event);
 ctx.beginPath();
 ctx.moveTo(lastPoint.x, lastPoint.y);
 ctx.lineTo(point.x, point.y);
 ctx.stroke();
 lastPoint = point;
 });

 ['pointerup', 'pointercancel', 'pointerleave'].forEach(function (eventName) {
 canvas.addEventListener(eventName, function () { drawing = false; });
 });

 document.getElementById('sig-clear').addEventListener('click', function () {
 ctx.clearRect(0, 0, canvas.width, canvas.height);
 hasInk = false;
 });

 saveBtn.addEventListener('click', async function () {
 if (!hasInk || !role) {
 errorBox.textContent = 'Silakan gambar tanda tangan terlebih dahulu.';
 errorBox.classList.remove('hidden');
 return;
 }

 saveBtn.disabled = true;
 errorBox.classList.add('hidden');

 try {
 const response = await fetch(signatureUrl, {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'Accept': 'application/json',
 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
 },
 body: JSON.stringify({
 role: role,
 signature: canvas.toDataURL('image/png'),
 }),
 });

 if (!response.ok) {
 let message = 'Gagal menyimpan tanda tangan.';
 try {
 const data = await response.json();
 message = data.message || message;
 } catch (ignored) {}
 throw new Error(message);
 }

 window.location.reload();
 } catch (error) {
 errorBox.textContent = error.message;
 errorBox.classList.remove('hidden');
 saveBtn.disabled = false;
 }
 });
 })();
 </script>
<script>
(function() {
 const toggleBtn = document.getElementById("toggle-sidebar");
 const sidebar = document.getElementById("sidebar");
 const main = document.getElementById("main-content");
 if (toggleBtn && !toggleBtn.dataset.sellerSidebarBound) {
 toggleBtn.dataset.sellerSidebarBound = "1";
 toggleBtn.addEventListener("click", function(e) {
 e.stopImmediatePropagation();
 if (window.innerWidth < 768) {
 sidebar?.classList.toggle("sidebar-open");
 } else {
 sidebar?.classList.toggle("sidebar-hidden");
 main?.classList.toggle("main-expanded");
 }
 }, true);
 }
 main?.addEventListener("click", function(e) {
 if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar")) {
 sidebar.classList.remove("sidebar-open");
 }
 });
})();
</script>
</body>
</html>

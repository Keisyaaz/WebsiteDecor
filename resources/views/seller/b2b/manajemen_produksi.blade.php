<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Seller - Manajemen Produksi & Pengecekan</title>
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
 input[type=number]::-webkit-inner-spin-button,
 input[type=number]::-webkit-outer-spin-button {
 -webkit-appearance: none;
 margin: 0;
 }
 input[type=number] {
 -moz-appearance: textfield;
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
 $progress = $order->progress_percent;
 $itemSource = ($quotation && !empty($quotation->items)) ? $quotation->items : ($rfq->items ?? []);
 $totalUnits = collect($itemSource)->sum('qty');
 $doneStages = $order->milestones->where('progress_percent', '>=', 100)->count();
 $totalStages = $order->milestones->count();
 $daysLeft = $rfq->deadline ? now()->startOfDay()->diffInDays($rfq->deadline, false) : null;
 $orderStatusLabels = [
 'AWAITING_DP' => ['label' => 'Menunggu DP', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
 'IN_PRODUCTION' => ['label' => 'Dalam Produksi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
 'READY_FOR_DELIVERY' => ['label' => 'Siap Dikirim', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
 'DELIVERED' => ['label' => 'Tiba di Lokasi', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
 'COMPLETED' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
 'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-red-50 text-red-600 border-red-200'],
 ];
 $orderStatus = $orderStatusLabels[$order->status] ?? ['label' => str_replace('_', ' ', $order->status), 'class' => 'bg-amber-50 text-amber-700 border-amber-200'];
 $isProductionLocked = $order->delivery !== null || in_array($order->status, [\App\Models\B2bOrder::STATUS_DELIVERED, \App\Models\B2bOrder::STATUS_COMPLETED], true);
 @endphp

 <!-- Topbar Header -->
 @include('seller.partials.header', ['title' => 'Manajemen Produksi'])

 <!-- Body Container -->
 <div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
 @if(session('success'))
 <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold">
 <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
 </div>
 @endif
 @if($errors->any())
 <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs">
 <ul class="list-disc list-inside space-y-0.5">
 @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
 </ul>
 </div>
 @endif

 <!-- Page Header -->
 <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
 <div class="flex items-center gap-3.5 min-w-0">
 <a href="{{ b2b_route('seller.b2b.inbox') }}" title="Kembali"
 class="w-10 h-10 rounded-xl bg-white border border-gray-200 hover:border-primary/40 hover:text-primary text-gray-600 flex items-center justify-center shrink-0 shadow-xs transition-colors">
 <i class="fa-solid fa-arrow-left text-xs"></i>
 </a>
 <div class="min-w-0">
 <div class="flex flex-wrap items-center gap-2.5">
 <h1 class="text-xl font-bold text-gray-900 leading-tight">{{ $rfq->project_name }}</h1>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $orderStatus['class'] }}">
 {{ $orderStatus['label'] }}
 </span>
 </div>
 <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-xs text-gray-500">
 <span class="inline-flex items-center gap-1.5 font-medium text-gray-700 tabular-nums">
 <i class="fa-solid fa-hashtag text-[10px] text-primary"></i>{{ $order->order_number }}
 </span>
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-cubes text-[10px] text-gray-400"></i>{{ $totalUnits ?: count($itemSource) }} Unit
 </span>
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-regular fa-user text-[10px] text-gray-400"></i>{{ $designerUser->full_name ?? 'Desainer' }}
 </span>
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-solid fa-location-dot text-[10px] text-gray-400"></i>{{ $seller->city ?: 'Indonesia' }}
 </span>
 </div>
 </div>
 </div>

 <a href="{{ b2b_route('seller.b2b.negosiasi', $order->rfq) }}" class="h-10 px-4 rounded-xl bg-white border border-gray-200 hover:border-primary/40 text-xs font-bold text-gray-700 hover:text-primary transition-all inline-flex items-center whitespace-nowrap shadow-xs shrink-0">
 <i class="fa-solid fa-comments mr-2 text-primary"></i> Diskusi Proyek
 </a>
 </div>

 <!-- Overall Progress Widget -->
 @php
 $isAllComplete = $progress >= 100;
 $progressBarClass = $isAllComplete
 ? 'bg-gradient-to-r from-emerald-600 to-emerald-500'
 : 'bg-gradient-to-r from-[#2F4F43] to-[#3B8270]';
 $progressTextClass = $isAllComplete ? 'text-emerald-600' : 'text-[#2F4F43]';
 @endphp
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
 <div class="flex items-center justify-between text-xs font-bold">
 <div class="flex items-center space-x-2">
 <i class="fa-solid fa-chart-pie {{ $progressTextClass }} text-base"></i>
 <span class="text-gray-900">Total Progres Produksi</span>
 </div>
 <span class="{{ $progressTextClass }} text-sm font-bold tabular-nums">{{ $progress }}% Selesai</span>
 </div>
 <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
 <div class="{{ $progressBarClass }} h-3 rounded-full transition-all duration-500" style="width: {{ $progress }}%"></div>
 </div>
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 text-center text-xs">
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Batas Waktu</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $rfq->deadline?->locale('id')->translatedFormat('d M Y') ?? '-' }}</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Sisa Waktu</p>
 <p class="font-bold {{ $daysLeft !== null && $daysLeft >= 0 ? 'text-emerald-600' : 'text-red-600' }} mt-0.5">
 {{ $daysLeft === null ? '-' : ($daysLeft >= 0 ? $daysLeft . ' Hari Lagi' : abs($daysLeft) . ' Hari Lewat') }}
 </p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Tahap Selesai</p>
 <p class="font-bold text-gray-800 mt-0.5">{{ $doneStages }} / {{ $totalStages }} Tahap</p>
 </div>
 <div class="p-3 bg-gray-50 rounded-xl">
 <p class="text-[10px] text-gray-400 uppercase font-bold">Dana Ditahan Sistem</p>
 <p class="font-bold text-primary mt-0.5">Rp {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}</p>
 </div>
 </div>
 </div>

 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
 <!-- Kolom Kiri: Timeline Tahapan Produksi -->
 <div class="xl:col-span-7 space-y-5">
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-2">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-list-check text-primary mr-2"></i> Tahapan Produksi &amp; Pengecekan
 </h3>
 @if($isProductionLocked)
 <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-md inline-flex items-center gap-1">
 <i class="fa-solid fa-lock text-[9px]"></i> Produksi Terkunci
 </span>
 @endif
 </div>

 @if($isProductionLocked)
 <div class="mx-6 mt-4 p-3.5 bg-emerald-50/70 border border-emerald-200 rounded-xl text-xs text-emerald-800 flex items-center gap-2.5">
 <i class="fa-solid fa-circle-check text-emerald-600 shrink-0"></i>
 <span>Tahapan produksi sudah terkunci karena barang telah dikirim atau pesanan selesai.</span>
 </div>
 @endif

 <div class="divide-y divide-gray-100">
 @forelse($order->milestones as $milestone)
 @php
 $done = $milestone->progress_percent >= 100;
 $active = ! $done && $milestone->progress_percent > 0;
 $border = $done ? 'border-l-emerald-500' : ($active ? 'border-l-amber-500' : 'border-l-gray-200');
 $badge = $done ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($active ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-gray-50 text-gray-500 border-gray-200');
 $stageTitle = str_replace('Pemeriksaan Kendali Mutu (QC)', 'Pengecekan Akhir Barang', $milestone->stage_name);
 @endphp
 <div class="p-5 sm:px-6 border-l-4 {{ $border }} space-y-3 {{ $active ? 'bg-amber-50/20' : '' }}">
 <div class="flex items-center justify-between gap-2">
 <div class="flex items-center space-x-3">
 <span class="w-7 h-7 {{ $done ? 'bg-emerald-100 text-emerald-600' : ($active ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-500') }} rounded-full flex items-center justify-center font-bold text-xs shrink-0">
 @if($done)
 <i class="fa-solid fa-check"></i>
 @else
 {{ $milestone->stage_order }}
 @endif
 </span>
 <div>
 <h4 class="font-bold text-xs text-gray-900">Tahap {{ $milestone->stage_order }}: {{ $stageTitle }}</h4>
 <p class="text-[10px] text-gray-400">
 Target: {{ $milestone->target_date?->format('d M Y') ?? '-' }}
 @if($milestone->is_approved_by_designer) &bull; Diverifikasi Desainer @endif
 </p>
 </div>
 </div>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $badge }}">
 {{ $done ? '100% Selesai' : 'Progres: ' . $milestone->progress_percent . '%' }}
 </span>
 </div>

 <div class="pl-0 sm:pl-10">
 <div class="w-full bg-gray-100 rounded-full h-1.5 overflow-hidden">
 <div class="{{ $done ? 'bg-emerald-500' : 'bg-amber-500' }} h-1.5 rounded-full" style="width: {{ $milestone->progress_percent }}%"></div>
 </div>
 </div>

 @if($milestone->qc_notes)
 <p class="text-xs text-gray-600 pl-0 sm:pl-10">{{ $milestone->qc_notes }}</p>
 @endif

 <!-- Form Update Progress & Upload Bukti Pengecekan (Terkunci saat sudah dikirim/selesai) -->
 @if(!$isProductionLocked)
 <form method="POST" action="{{ b2b_route('seller.b2b.produksi.milestone.update', [$order, $milestone]) }}" enctype="multipart/form-data" class="milestone-update-form pl-0 sm:pl-10 pt-2 space-y-2.5" data-has-photo="{{ $milestone->photo_url ? '1' : '0' }}" data-stage="{{ $stageTitle }}">
 @csrf
 <div class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end">
 <div class="sm:col-span-3">
 <label class="block text-[9px] font-bold text-gray-500 uppercase mb-1">Progres %</label>
 <div class="relative flex items-center h-10 border border-gray-200 rounded-lg bg-white focus-within:border-primary transition-colors">
 <input type="text" inputmode="numeric" name="progress_percent" maxlength="3" value="{{ (int) $milestone->progress_percent > 0 ? (int) $milestone->progress_percent : '' }}" placeholder="0" class="progress-percent-input w-full h-full text-xs font-bold text-gray-800 border-0 focus:outline-none bg-transparent pl-3 pr-6" required>
 <span class="text-[10px] font-bold text-gray-400 pr-2.5 select-none">%</span>
 </div>
 </div>
 <div class="sm:col-span-4">
 <label class="block text-[9px] font-bold text-gray-500 uppercase mb-1">Target Tanggal</label>
 <input type="date" name="target_date" value="{{ $milestone->target_date?->format('Y-m-d') }}" class="w-full h-10 text-xs border border-gray-200 rounded-lg px-3 focus:outline-none focus:border-primary bg-white">
 </div>
 <div class="sm:col-span-5">
 <label class="block text-[9px] font-bold text-gray-500 uppercase mb-1">Catatan Pengecekan</label>
 <input type="text" name="qc_notes" value="{{ $milestone->qc_notes }}" placeholder="Catatan singkat" class="w-full h-10 text-xs border border-gray-200 rounded-lg px-3 focus:outline-none focus:border-primary bg-white">
 </div>
 </div>

 <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
 <label class="flex-1 h-10 flex items-center justify-between gap-2 px-3 rounded-lg border {{ $milestone->photo_url ? 'border-emerald-200 bg-emerald-50/60 text-emerald-800' : 'border-dashed border-gray-300 bg-gray-50 hover:border-primary text-gray-600' }} text-[11px] cursor-pointer transition-colors min-w-0">
 <span class="flex items-center gap-2 min-w-0">
 <i class="fa-solid {{ $milestone->photo_url ? 'fa-circle-check text-emerald-600' : 'fa-camera text-primary' }} shrink-0"></i>
 <span class="qc-file-label truncate font-semibold">
 @if($milestone->photo_url)
 Foto bukti pengecekan tersimpan (klik untuk ganti)
 @else
 Unggah Foto Bukti Cek Barang <span class="text-red-500">*</span>
 @endif
 </span>
 </span>
 <span class="text-[10px] font-bold text-gray-400 shrink-0">JPG/PNG</span>
 <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="qc-file-input hidden" @if(!$milestone->photo_url) required @endif>
 </label>
 <button type="submit" class="h-10 bg-primary hover:bg-[#8C4E1E] text-white px-5 rounded-lg text-xs font-bold whitespace-nowrap transition-all shadow-sm cursor-pointer">
 Simpan
 </button>
 </div>
 </form>
 @endif
 </div>
 @empty
 <div class="p-8 text-center text-xs text-gray-500">
 Tahapan produksi belum dibuat. Hubungi desainer atau admin untuk inisialisasi pesanan.
 </div>
 @endforelse
 </div>
 </div>

 <!-- Call to Action Card (Ditempatkan di bawah kolom kiri agar tinggi kiri & kanan seimbang) -->
 <div class="bg-gradient-to-br from-[#8A5229] to-[#B5733A] p-6 rounded-xl text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-md">
 <div class="flex items-start gap-3.5 min-w-0">
 <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center text-lg shrink-0 mt-0.5">
 <i class="fa-solid fa-truck-ramp-box"></i>
 </div>
 <div class="min-w-0">
 <h4 class="font-bold text-sm">{{ $isProductionLocked ? 'Pengiriman & Pencairan Dana' : 'Produksi Siap Dikirim?' }}</h4>
 <p class="text-xs text-white/90 mt-1 leading-relaxed">
 @if($isProductionLocked)
 Lihat dokumen Surat Jalan, status pengiriman, dan pencairan dana proyek ini.
 @else
 Terbitkan Surat Jalan resmi dan ajukan pencairan dana saat barang siap dikirim.
 @endif
 </p>
 </div>
 </div>
 <a href="{{ b2b_route('seller.b2b.surat_jalan', $order) }}" class="h-10 bg-white hover:bg-gray-100 text-primary px-5 rounded-xl font-bold text-xs inline-flex items-center justify-center transition-all shadow-sm shrink-0 whitespace-nowrap">
 {{ $isProductionLocked ? 'Lihat Surat Jalan & Pencairan' : 'Surat Jalan & Pengiriman' }} <i class="fa-solid fa-arrow-right ml-2"></i>
 </a>
 </div>
 </div>

 <!-- Kolom Kanan (Sticky): Galeri Bukti Foto & Catatan -->
 <div class="xl:col-span-5 xl:sticky xl:top-24 space-y-5">
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-2">
 <h3 class="text-sm font-bold text-gray-900 flex items-center">
 <i class="fa-solid fa-images text-primary mr-2"></i> Foto Dokumentasi Workshop
 </h3>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#FAF1E8] text-primary border border-primary/20">
 {{ $order->milestones->whereNotNull('photo_url')->count() }} Foto
 </span>
 </div>

 <div class="p-6 space-y-4">

 <div class="grid grid-cols-2 gap-3">
 @forelse($order->milestones->whereNotNull('photo_url') as $milestone)
 <div class="space-y-1">
 <div class="rounded-xl overflow-hidden aspect-square border border-gray-100 group relative">
 <img src="{{ asset('storage/' . $milestone->photo_url) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
 <span class="absolute bottom-1 left-1 bg-black/70 text-white text-[9px] px-1.5 py-0.5 rounded">Tahap {{ $milestone->stage_order }}</span>
 </div>
 <p class="text-[10px] text-gray-500">{{ \Illuminate\Support\Str::limit(str_replace('Pemeriksaan Kendali Mutu (QC)', 'Pengecekan Akhir Barang', $milestone->stage_name), 28) }}</p>
 </div>
 @empty
 <div class="col-span-2 text-center text-gray-400 py-5 text-xs">
 <i class="fa-solid fa-image text-2xl mb-2 block"></i>
 Belum ada foto pengecekan barang yang diunggah.
 </div>
 @endforelse
 </div>

 <!-- Log Catatan Workshop -->
 <div class="pt-4 border-t border-gray-100 space-y-2">
 <p class="text-[11px] font-bold text-gray-700 uppercase tracking-wider">Catatan Pengecekan Workshop:</p>
 <div class="space-y-1.5 text-xs text-gray-600">
 @forelse($order->milestones->whereNotNull('qc_notes') as $milestone)
 <div class="flex items-center justify-between gap-3 p-2 {{ $milestone->progress_percent >= 100 ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }} rounded-lg">
 <span>
 <i class="fa-solid {{ $milestone->progress_percent >= 100 ? 'fa-circle-check text-emerald-600' : 'fa-spinner fa-spin text-amber-600' }} mr-2"></i>
 {{ $milestone->qc_notes }}
 </span>
 <span class="font-bold text-[10px] whitespace-nowrap">Tahap {{ $milestone->stage_order }}</span>
 </div>
 @empty
 <p class="text-xs text-gray-400">Belum ada catatan pengecekan dari workshop.</p>
 @endforelse
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </main>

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

 // ---- Batasi input Progres % (0-100, tanpa angka 0 bandel) ----
 document.querySelectorAll('.progress-percent-input').forEach(input => {
 input.addEventListener('input', () => {
 let digits = input.value.replace(/\D/g, '');
 if (digits.length > 1) {
 digits = digits.replace(/^0+/, '') || '0';
 }
 if (digits !== '') {
 let num = parseInt(digits, 10);
 if (num > 100) num = 100;
 input.value = String(num);
 } else {
 input.value = '';
 }
 });
 });

 // ---- Custom label file & wajib foto bukti QC ----
 document.querySelectorAll('.qc-file-input').forEach(input => {
 input.addEventListener('change', () => {
 const label = input.closest('label')?.querySelector('.qc-file-label');
 if (!label) return;
 if (input.files && input.files.length > 0) {
 label.textContent = input.files[0].name;
 }
 });
 });

 document.querySelectorAll('.milestone-update-form').forEach(form => {
 form.addEventListener('submit', (e) => {
 const hasPhoto = form.dataset.hasPhoto === '1';
 const fileInput = form.querySelector('.qc-file-input');
 if (!hasPhoto && (!fileInput || !fileInput.files || fileInput.files.length === 0)) {
 e.preventDefault();
 alert(`Harap unggah foto bukti pengecekan untuk "${form.dataset.stage}" sebelum menyimpan progres.`);
 return;
 }
 const progInput = form.querySelector('.progress-percent-input');
 if (progInput && progInput.value.trim() === '') {
 progInput.value = '0';
 }
 });
 });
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

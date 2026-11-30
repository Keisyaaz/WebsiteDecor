<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Seller - Review Spesifikasi Proyek B2B</title>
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
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('seller.partials.sidebar')

 <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
 @include('seller.partials.header', ['title' => 'Detail Spesifikasi Proyek'])

 <div class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1 max-w-7xl w-full">
 <!-- Header Banner -->
 @php
 $rfqStatus = [
 'PENDING' => ['label' => 'Butuh Penawaran', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
 'QUOTED' => ['label' => 'Penawaran Terkirim', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
 'IN_ORDER' => ['label' => 'Dalam Produksi', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
 'REJECTED' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-600 border-red-200'],
 'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-gray-50 text-gray-500 border-gray-200'],
 ][$rfq->status] ?? ['label' => $rfq->status, 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
 $quotation = $rfq->latestQuotation;
 $displayItems = ($quotation && !empty($quotation->items)) ? $quotation->items : ($rfq->items ?? []);
 $totalUnits = collect($displayItems)->sum('qty');
 $displayBudgetLabel = $quotation ? 'Nilai Penawaran Proyek' : 'Estimasi Anggaran Klien';
 $displayBudgetAmount = $quotation ? (float) $quotation->total_price : (float) $rfq->budget_ceiling;
 $daysLeft = $rfq->deadline ? max(0, (int) now()->startOfDay()->diffInDays($rfq->deadline, false)) : null;
 $isImageFile = fn($path) => $path && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
 @endphp
 <div class="flex items-center gap-3.5 min-w-0">
 <a href="{{ b2b_route('seller.b2b.inbox') }}" title="Kembali ke Pesanan Proyek"
 class="w-10 h-10 rounded-xl bg-white border border-gray-200 hover:border-primary/40 hover:text-primary text-gray-600 flex items-center justify-center shrink-0 shadow-xs transition-colors">
 <i class="fa-solid fa-arrow-left text-xs"></i>
 </a>
 <div class="min-w-0">
 <h1 class="text-xl font-bold text-gray-900 leading-tight">{{ $rfq->project_name }}</h1>
 <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1 text-xs text-gray-500">
 <span class="inline-flex items-center gap-1.5 font-medium text-gray-700 tabular-nums">
 <i class="fa-solid fa-hashtag text-[10px] text-primary"></i>{{ $rfq->rfq_number }}
 </span>
 <span class="inline-flex items-center gap-1.5">
 <i class="fa-regular fa-user text-[10px] text-gray-400"></i>{{ $rfq->designer->user->full_name ?? 'Desainer' }}
 </span>
 <span class="inline-flex items-center gap-1.5 tabular-nums">
 <i class="fa-regular fa-calendar text-[10px] text-gray-400"></i>{{ $rfq->deadline?->locale('id')->translatedFormat('d M Y') ?? '-' }}
 </span>
 </div>
 </div>
 </div>

 <!-- Two-column Layout -->
 <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 xl:gap-8 items-start">
 <!-- Kiri: Rincian Furnitur (Prioritas Utama) & Dokumen Lampiran -->
 <div class="xl:col-span-7 space-y-6">
 <!-- Card 1: Rincian Kebutuhan Furnitur -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2">
 <h3 class="font-bold text-sm text-gray-900 flex items-center">
 <i class="fa-solid fa-cubes text-primary mr-2"></i> Rincian Kebutuhan Furnitur
 </h3>
 <div class="text-right">
 <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 mr-1.5">{{ $displayBudgetLabel }}</span>
 <span class="text-sm font-bold text-primary tabular-nums">Rp {{ number_format($displayBudgetAmount, 0, ',', '.') }}</span>
 </div>
 </div>
 <div class="p-6 space-y-4">

 <div class="overflow-x-auto border border-gray-100 rounded-xl">
 <table class="w-full text-left text-xs min-w-[460px]">
 <thead class="bg-gray-50/80 text-gray-500 font-semibold uppercase text-[10px] tracking-wider border-b border-gray-100">
 <tr>
 <th class="py-3 px-4">Item Furnitur</th>
 <th class="py-3 px-4">Spesifikasi / Dimensi</th>
 <th class="py-3 px-4 text-center">Jumlah</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse(collect($displayItems) as $item)
 <tr class="hover:bg-gray-50/50 transition-colors">
 <td class="py-3.5 px-4 font-bold text-gray-900">{{ $item['name'] ?? 'Item furnitur' }}</td>
 <td class="py-3.5 px-4 text-gray-600">
 {{ !empty($item['note']) ? $item['note'] : (isset($item['unit_price']) ? 'Rp ' . number_format((float) $item['unit_price'], 0, ',', '.') . ' / unit' : '-') }}
 </td>
 <td class="py-3.5 px-4 text-center font-bold text-primary whitespace-nowrap">{{ $item['qty'] ?? 0 }} {{ $item['unit'] ?? 'Unit' }}</td>
 </tr>
 @empty
 <tr>
 <td colspan="3" class="p-6 text-center text-gray-400">Desainer belum melampirkan rincian item.</td>
 </tr>
 @endforelse
 </tbody>
 <tfoot class="bg-gray-50/80 border-t border-gray-100 font-bold text-gray-800">
 <tr>
 <td colspan="2" class="py-3 px-4 text-right text-gray-500">Total Kebutuhan:</td>
 <td class="py-3 px-4 text-center text-primary">{{ $totalUnits }} Unit</td>
 </tr>
 </tfoot>
 </table>
 </div>

 @if($rfq->description)
 <div class="p-4 bg-amber-50/70 border border-amber-100 rounded-xl text-xs text-gray-700 space-y-1">
 <p class="font-bold text-amber-900"><i class="fa-solid fa-clipboard-check mr-1.5 text-primary"></i> Catatan Khusus Desainer</p>
 <p class="whitespace-pre-line leading-relaxed">{{ $rfq->description }}</p>
 </div>
 @endif
 </div>
 </div>

 <!-- Card 2: Dokumen & Berkas Lampiran -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100">
 <h3 class="font-bold text-sm text-gray-900 flex items-center">
 <i class="fa-solid fa-folder-open text-primary mr-2"></i> Dokumen &amp; Referensi Desain
 </h3>
 </div>
 <div class="p-6 space-y-4">

 {{-- Tampilkan Preview Gambar hanya jika berkas memang berupa gambar --}}
 @if($isImageFile($rfq->cad_url) || $isImageFile($rfq->moodboard_url))
 @php $previewPath = $isImageFile($rfq->moodboard_url) ? $rfq->moodboard_url : $rfq->cad_url; @endphp
 <a href="{{ asset('storage/' . $previewPath) }}" target="_blank" class="block relative rounded-xl overflow-hidden border border-gray-200 bg-gray-100 max-h-72 group">
 <img src="{{ asset('storage/' . $previewPath) }}" alt="Preview Referensi Desain" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
 <span class="absolute bottom-3 right-3 bg-black/70 text-white text-[10px] font-semibold px-3 py-1 rounded-lg backdrop-blur-sm">
 <i class="fa-solid fa-up-right-from-square mr-1"></i> Perbesar Gambar
 </span>
 </a>
 @endif

 <div class="space-y-2.5">
 @if($rfq->cad_url)
 @php $cadExt = strtoupper(pathinfo($rfq->cad_url, PATHINFO_EXTENSION) ?: 'FILE'); @endphp
 <div class="flex items-center justify-between gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-200/80 hover:border-primary/40 transition-colors">
 <div class="flex items-center gap-3 min-w-0">
 <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
 <i class="fa-solid {{ $cadExt === 'PDF' ? 'fa-file-pdf' : 'fa-compass-drafting' }} text-lg"></i>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-bold text-gray-900">Dokumen Gambar Kerja ({{ $cadExt }})</p>
 <p class="text-[11px] text-gray-400 truncate">{{ basename($rfq->cad_url) }}</p>
 </div>
 </div>
 <div class="flex items-center gap-2 shrink-0">
 <a href="{{ asset('storage/' . $rfq->cad_url) }}" target="_blank" class="h-8 px-3 rounded-lg bg-white border border-gray-200 hover:border-primary text-xs font-semibold text-gray-700 hover:text-primary inline-flex items-center gap-1.5 transition-colors">
 <i class="fa-solid fa-eye text-[10px]"></i><span>Lihat</span>
 </a>
 <a href="{{ asset('storage/' . $rfq->cad_url) }}" download class="h-8 px-3 rounded-lg bg-primary/10 hover:bg-primary text-xs font-semibold text-primary hover:text-white inline-flex items-center gap-1.5 transition-colors">
 <i class="fa-solid fa-download text-[10px]"></i><span>Unduh</span>
 </a>
 </div>
 </div>
 @endif

 @if($rfq->boq_url)
 @php $boqExt = strtoupper(pathinfo($rfq->boq_url, PATHINFO_EXTENSION) ?: 'FILE'); @endphp
 <div class="flex items-center justify-between gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-200/80 hover:border-primary/40 transition-colors">
 <div class="flex items-center gap-3 min-w-0">
 <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
 <i class="fa-solid fa-file-excel text-lg"></i>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-bold text-gray-900">Daftar Rincian Item ({{ $boqExt }})</p>
 <p class="text-[11px] text-gray-400 truncate">{{ basename($rfq->boq_url) }}</p>
 </div>
 </div>
 <a href="{{ asset('storage/' . $rfq->boq_url) }}" download class="h-8 px-3 rounded-lg bg-primary/10 hover:bg-primary text-xs font-semibold text-primary hover:text-white inline-flex items-center gap-1.5 transition-colors shrink-0">
 <i class="fa-solid fa-download text-[10px]"></i><span>Unduh</span>
 </a>
 </div>
 @endif

 @if($rfq->moodboard_url)
 @php $mbExt = strtoupper(pathinfo($rfq->moodboard_url, PATHINFO_EXTENSION) ?: 'FILE'); @endphp
 <div class="flex items-center justify-between gap-3 p-3.5 bg-gray-50 rounded-xl border border-gray-200/80 hover:border-primary/40 transition-colors">
 <div class="flex items-center gap-3 min-w-0">
 <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
 <i class="fa-solid fa-images text-lg"></i>
 </div>
 <div class="min-w-0">
 <p class="text-xs font-bold text-gray-900">Moodboard &amp; Referensi Finishing ({{ $mbExt }})</p>
 <p class="text-[11px] text-gray-400 truncate">{{ basename($rfq->moodboard_url) }}</p>
 </div>
 </div>
 <div class="flex items-center gap-2 shrink-0">
 <a href="{{ asset('storage/' . $rfq->moodboard_url) }}" target="_blank" class="h-8 px-3 rounded-lg bg-white border border-gray-200 hover:border-primary text-xs font-semibold text-gray-700 hover:text-primary inline-flex items-center gap-1.5 transition-colors">
 <i class="fa-solid fa-eye text-[10px]"></i><span>Lihat</span>
 </a>
 <a href="{{ asset('storage/' . $rfq->moodboard_url) }}" download class="h-8 px-3 rounded-lg bg-primary/10 hover:bg-primary text-xs font-semibold text-primary hover:text-white inline-flex items-center gap-1.5 transition-colors">
 <i class="fa-solid fa-download text-[10px]"></i><span>Unduh</span>
 </a>
 </div>
 </div>
 @endif

 @if(!$rfq->cad_url && !$rfq->boq_url && !$rfq->moodboard_url)
 <div class="p-5 bg-gray-50 rounded-xl border border-gray-100 text-center text-xs text-gray-400">
 Belum ada dokumen lampiran dari desainer.
 </div>
 @endif
 </div>
 </div>
 </div>
 </div>

 <!-- Kanan (Sticky): Ringkasan Proyek & Keputusan -->
 <div class="xl:col-span-5 xl:sticky xl:top-24 space-y-6">
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-2">
 <h3 class="font-bold text-sm text-gray-900 flex items-center">
 <i class="fa-solid fa-clipboard-list text-primary mr-2"></i> Ringkasan &amp; Aksi Proyek
 </h3>
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $rfqStatus['class'] }}">
 {{ $rfqStatus['label'] }}
 </span>
 </div>

 <div class="p-6 space-y-5">
 <div class="divide-y divide-gray-100 text-xs">
 <div class="pb-3 flex items-center justify-between gap-3">
 <span class="text-gray-400">Sisa Waktu</span>
 <span class="font-bold {{ $daysLeft !== null && $daysLeft <= 5 ? 'text-amber-600' : 'text-gray-900' }} tabular-nums">
 {{ $daysLeft !== null ? $daysLeft . ' Hari Lagi' : '-' }}
 </span>
 </div>
 <div class="py-3 flex items-center justify-between gap-3">
 <span class="text-gray-400">Material</span>
 <span class="font-semibold text-gray-900 text-right">{{ $rfq->wood_type ?: 'Sesuai Spesifikasi' }}</span>
 </div>
 <div class="pt-3 flex items-start justify-between gap-4">
 <span class="text-gray-400 shrink-0">Alamat Pengiriman</span>
 <span class="font-semibold text-gray-800 text-right leading-relaxed">{{ $rfq->delivery_address ?: '-' }}</span>
 </div>
 </div>

 <!-- Action Buttons -->
 <div class="pt-4 border-t border-gray-100 space-y-2.5">
 @if($rfq->status === 'PENDING')
 <a href="{{ b2b_route('seller.b2b.quotation.create', $rfq) }}" class="w-full h-11 bg-primary hover:bg-[#8C4E1E] text-white px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-xs">
 <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Buat Surat Penawaran
 </a>
 @elseif($rfq->status === 'QUOTED' && $rfq->latestQuotation)
 <a href="{{ b2b_route('seller.b2b.quotation.edit', $rfq->latestQuotation) }}" class="w-full h-11 bg-primary hover:bg-[#8C4E1E] text-white px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-xs">
 <i class="fa-solid fa-file-invoice-dollar mr-2"></i> Edit Surat Penawaran
 </a>
 @elseif($rfq->status === 'IN_ORDER' && $rfq->order)
 <a href="{{ b2b_route('seller.b2b.produksi', $rfq->order) }}" class="w-full h-11 bg-primary hover:bg-[#8C4E1E] text-white px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-xs">
 <i class="fa-solid fa-hammer mr-2"></i> Kelola Produksi &amp; Cek Barang <i class="fa-solid fa-arrow-right ml-2"></i>
 </a>
 <a href="{{ b2b_route('seller.b2b.surat_jalan', $rfq->order) }}" class="w-full h-10 bg-[#FAF5EF] hover:bg-primary text-primary hover:text-white border border-primary/30 hover:border-primary px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all">
 <i class="fa-solid fa-truck-fast mr-2"></i> Surat Jalan &amp; Pencairan Dana
 </a>
 @endif

 @if($rfq->status !== 'REJECTED' && $rfq->status !== 'CANCELLED')
 <a href="{{ b2b_route('seller.b2b.negosiasi', $rfq) }}" class="w-full h-10 bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 hover:border-primary/40 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all">
 <i class="fa-solid fa-comments mr-2 text-primary"></i> Diskusikan dengan Desainer
 </a>
 @endif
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

<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Mitra Produksi</title>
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
 @keyframes heroFloat {
 0%, 100% { transform: translateY(0px) rotate(-1.5deg); }
 50% { transform: translateY(-6px) rotate(1.5deg); }
 }
 @keyframes heroOrb {
 0%, 100% { transform: translate(0px, 0px) scale(1); }
 50% { transform: translate(12px, -8px) scale(1.06); }
 }
 .hero-float { animation: heroFloat 4.8s ease-in-out infinite; }
 .hero-orb { animation: heroOrb 7.5s ease-in-out infinite; }
 .poster-slide {
 transition: opacity 0.45s ease, transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
 }
 .poster-slide.is-hidden {
 opacity: 0;
 transform: translateY(10px);
 pointer-events: none;
 position: absolute;
 inset: 0;
 }
 .poster-slide.is-active {
 opacity: 1;
 transform: translateY(0);
 position: relative;
 }
 @media (max-width: 767px) {
 #sidebar { transform: translateX(-100%); }
 #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
 #main-content { margin-left: 0 !important; }
 }
 @media (min-width: 768px) {
 #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
 #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
 }
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('designer.partials.sidebar')

 <!-- Main Content -->
 <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
 <!-- Topbar Header -->
 @include('designer.partials.header', ['title' => 'Mitra Produksi'])

 <!-- Body Container -->
 <div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
 @isset($seller)
 <!-- Mode Detail Mitra -->
 <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
 <div>
 <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Detail Mitra Workshop</p>
 <h2 class="text-lg font-bold text-gray-900 mt-0.5">{{ $seller->store_name }}</h2>
 <p class="text-xs text-gray-500 mt-0.5">
 <i class="fa-solid fa-location-dot text-primary mr-1"></i> {{ $seller->city ?: 'Indonesia' }}
 @if($seller->svlk_verified) &bull; <span class="text-emerald-600 font-bold">Terverifikasi</span> @endif
 </p>
 </div>
 <div class="flex flex-wrap items-center gap-2">
 <a href="{{ b2b_route('designer.b2b.katalog') }}" class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:bg-gray-50 transition-all inline-flex items-center">
 <i class="fa-solid fa-arrow-left mr-2"></i> Semua Mitra
 </a>
 @php $detailRfq = $rfqsBySeller[$seller->id] ?? null; @endphp
 @if($detailRfq)
 <a href="{{ b2b_route('designer.b2b.negosiasi', $detailRfq) }}" class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-bold text-gray-600 hover:border-primary hover:text-primary transition-all inline-flex items-center">
 <i class="fa-solid fa-file-lines mr-2"></i> Lihat Proyek
 </a>
 @endif
 <a href="{{ b2b_route('designer.b2b.rfq.create.seller', $seller) }}" class="h-10 bg-primary hover:bg-[#8C4E1E] text-white px-5 rounded-xl font-bold text-xs transition-all shadow-sm inline-flex items-center">
 Ajukan Proyek <i class="fa-solid fa-arrow-right ml-2"></i>
 </a>
 </div>
 </div>
 @endisset

 <!-- Hero Poster Slide Banner (Terracotta Hangat & Interaktif) -->
 <div id="workshop-poster-banner"
      class="bg-gradient-to-r from-[#8A4F26] via-[#B5733A] to-[#D19257] rounded-2xl px-6 py-6 sm:px-8 sm:py-7 text-white relative overflow-hidden shadow-md border border-[#A66531]/30">
     <!-- Ornamen Latar Lembut & Bergerak -->
     <div class="hero-orb pointer-events-none absolute -top-12 right-24 w-52 h-52 rounded-full bg-white/10 blur-2xl"></div>
     <div class="pointer-events-none absolute -bottom-16 left-1/3 w-64 h-64 rounded-full bg-[#FFE4C4]/15 blur-3xl"></div>
     <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
          style="background-image: radial-gradient(#FFFFFF 1px, transparent 1px); background-size: 20px 20px;"></div>

     <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
         <!-- Kiri: Konten Poster Slide (3 Slide Otomatis + Klik) -->
         <div class="flex-1 min-w-0 max-w-xl">
             <div class="relative min-h-[82px] sm:min-h-[78px]">
                 <!-- Slide 1 -->
                 <div class="poster-slide is-active" data-poster-slide="0">
                     <p class="text-[10px] font-bold uppercase tracking-widest text-[#FFE7CE] mb-1.5">Mitra Produksi</p>
                     <h2 class="text-xl sm:text-2xl font-bold leading-snug tracking-tight text-white">
                         Mitra Workshop Furnitur Kustom
                     </h2>
                     <p class="text-xs text-white/85 mt-1">
                         Pilih workshop terverifikasi untuk memproduksi furnitur proyek Anda.
                     </p>
                 </div>
                 <!-- Slide 2 -->
                 <div class="poster-slide is-hidden" data-poster-slide="1">
                     <p class="text-[10px] font-bold uppercase tracking-widest text-[#FFE7CE] mb-1.5">Pantau Real-Time</p>
                     <h2 class="text-xl sm:text-2xl font-bold leading-snug tracking-tight text-white">
                         5 Tahap Produksi Terukur &amp; Transparan
                     </h2>
                     <p class="text-xs text-white/85 mt-1">
                         Dari pemilihan bahan kayu hingga pemeriksaan kendali mutu di satu tempat.
                     </p>
                 </div>
                 <!-- Slide 3 -->
                 <div class="poster-slide is-hidden" data-poster-slide="2">
                     <p class="text-[10px] font-bold uppercase tracking-widest text-[#FFE7CE] mb-1.5">Kolaborasi Langsung</p>
                     <h2 class="text-xl sm:text-2xl font-bold leading-snug tracking-tight text-white">
                         Negosiasi Cepat hingga Serah Terima
                     </h2>
                     <p class="text-xs text-white/85 mt-1">
                         Ajukan spesifikasi furnitur, tinjau penawaran, dan pantau pengiriman proyek.
                     </p>
                 </div>
             </div>

             <!-- Indikator Slide (Klik untuk ganti) -->
             <div class="flex items-center gap-2 mt-4" role="tablist" aria-label="Slide Informasi Workshop">
                 <button type="button" data-poster-dot="0" aria-label="Slide 1"
                         class="h-1.5 w-7 rounded-full bg-white transition-all duration-300 cursor-pointer"></button>
                 <button type="button" data-poster-dot="1" aria-label="Slide 2"
                         class="h-1.5 w-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer"></button>
                 <button type="button" data-poster-dot="2" aria-label="Slide 3"
                         class="h-1.5 w-2 rounded-full bg-white/40 hover:bg-white/70 transition-all duration-300 cursor-pointer"></button>
             </div>
         </div>

         <!-- Kanan: Kartu Ilustrasi Mini Mengambang + Tombol Pesanan Produksi -->
         <div class="flex flex-wrap sm:flex-nowrap items-center gap-3.5 shrink-0">
             <!-- Mini Floating Card (Desktop) -->
             <div id="poster-mini-card"
                  class="hidden md:flex hero-float items-center gap-3 px-4 py-2.5 rounded-xl bg-white/15 backdrop-blur-md border border-white/25 shadow-sm">
                 <div class="w-9 h-9 rounded-lg bg-white/20 flex items-center justify-center text-white shrink-0">
                     <i id="poster-mini-icon" class="fa-solid fa-couch text-sm"></i>
                 </div>
                 <div class="leading-tight pr-1">
                     <p id="poster-mini-title" class="text-xs font-bold text-white">Workshop Terverifikasi</p>
                     <p id="poster-mini-sub" class="text-[10px] text-[#FFE7CE] mt-0.5">{{ $sellers->total() }} mitra siap produksi</p>
                 </div>
             </div>

             <!-- Tombol CTA Pesanan Produksi -->
             <a href="{{ b2b_route('designer.b2b.riwayat') }}"
                class="h-11 bg-white hover:bg-[#FFF9F4] text-primary px-4 rounded-xl font-bold text-xs inline-flex items-center gap-2.5 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                 <i class="fa-solid fa-clipboard-list text-sm"></i>
                 <span>Pesanan Produksi</span>
                 @if(($totalRfqsCount ?? 0) > 0)
                     <span class="bg-primary text-white text-[10px] font-bold px-2 py-0.5 rounded-md tabular-nums">{{ $totalRfqsCount }}</span>
                 @endif
             </a>
         </div>
     </div>
 </div>

 <!-- Filter & Search Controls -->
 <form method="GET" action="{{ b2b_route('designer.b2b.katalog') }}" class="bg-white p-3.5 sm:p-4 rounded-xl border border-gray-100 shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center gap-2.5">
 <div class="relative flex-1 min-w-0">
 <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari workshop, kota, atau material..." class="w-full h-10 pl-9 pr-3 text-xs font-medium text-gray-700 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
 </div>

 <div class="grid grid-cols-2 sm:flex items-center gap-2.5 shrink-0">
 <div class="relative w-full sm:w-auto">
 <i class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <select name="city" onchange="this.form.submit()" class="appearance-none w-full sm:w-auto h-10 pl-9 pr-9 text-xs font-medium border border-gray-200 rounded-lg bg-white text-gray-600 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
 <option value="">Semua Wilayah</option>
 @foreach(($cities ?? collect()) as $city)
 <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
 @endforeach
 </select>
 <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
 </div>

 <div class="relative w-full sm:w-auto">
 <i class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <select name="wood_type" onchange="this.form.submit()" class="appearance-none w-full sm:w-auto h-10 pl-9 pr-9 text-xs font-medium border border-gray-200 rounded-lg bg-white text-gray-600 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
 <option value="">Semua Material</option>
 @foreach(($woodTypes ?? collect()) as $wood)
 <option value="{{ $wood }}" @selected(request('wood_type') === $wood)>{{ $wood }}</option>
 @endforeach
 </select>
 <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
 </div>

 <div class="relative w-full sm:w-auto col-span-2 sm:col-span-1">
 <i class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <select name="min_capacity" onchange="this.form.submit()" class="appearance-none w-full sm:w-auto h-10 pl-9 pr-9 text-xs font-medium border border-gray-200 rounded-lg bg-white text-gray-600 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
 <option value="">Semua Kapasitas</option>
 <option value="50" @selected(request('min_capacity') === '50')>&ge; 50 unit/bln</option>
 <option value="100" @selected(request('min_capacity') === '100')>&ge; 100 unit/bln</option>
 <option value="500" @selected(request('min_capacity') === '500')>&ge; 500 unit/bln</option>
 </select>
 <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
 </div>

 <button type="submit" class="h-10 bg-primary hover:bg-[#8C4E1E] text-white text-xs font-semibold px-4 rounded-lg transition-all w-full sm:w-auto col-span-2 sm:col-span-1 flex items-center justify-center cursor-pointer">
 Cari
 </button>
 </div>
 </form>

 <!-- Daftar Mitra Workshop -->
 <div class="space-y-4">
 <div class="flex items-center justify-between gap-2">
 <h3 class="text-sm font-bold text-gray-900">Daftar Mitra Workshop</h3>
 <span class="text-xs text-gray-400 whitespace-nowrap">{{ $sellers->total() }} Mitra Tersedia</span>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
 @forelse($sellers as $seller)
 @php
 $specialtyChips = collect($seller->wood_specialties ?? [])
 ->map(fn ($s) => trim(preg_replace('/\s*\(.*?\)/', '', (string) $s)))
 ->filter()
 ->unique()
 ->values();
 $visibleChips = $specialtyChips->take(3);
 $extraChips = max(0, $specialtyChips->count() - 3);
 $rating = $seller->rating ?? 0;
 $existingRfq = $rfqsBySeller[$seller->id] ?? null;
 $initials = collect(explode(' ', trim($seller->store_name)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'MW';
 @endphp
 <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm hover:shadow-md hover:border-primary/25 transition-all flex flex-col justify-between gap-4">
 <div class="space-y-4">
 <!-- Header Kartu -->
 <div class="flex items-start justify-between gap-2.5">
 <div class="flex items-center gap-3 min-w-0">
 <div class="w-12 h-12 rounded-xl overflow-hidden bg-[#FAF1E8] border border-primary/15 flex items-center justify-center shrink-0">
 @if($seller->store_image_url)
 <img src="{{ $seller->store_image_url }}" class="w-full h-full object-cover" alt="{{ $seller->store_name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
 <span class="hidden w-full h-full items-center justify-center font-bold text-sm text-primary">{{ $initials }}</span>
 @else
 <span class="w-full h-full flex items-center justify-center font-bold text-sm text-primary">{{ $initials }}</span>
 @endif
 </div>
 <div class="min-w-0">
 <div class="flex items-center gap-1.5">
 <h4 class="font-bold text-sm text-gray-900 truncate">{{ $seller->store_name }}</h4>
 @if($seller->svlk_verified)
 <i class="fa-solid fa-circle-check text-emerald-500 text-xs shrink-0" title="Mitra Terverifikasi"></i>
 @endif
 </div>
 <div class="flex items-center gap-2 text-[11px] text-gray-500 mt-0.5">
 <span class="truncate"><i class="fa-solid fa-location-dot text-primary mr-1"></i>{{ $seller->city ?: 'Indonesia' }}</span>
 <span class="text-gray-300">&bull;</span>
 <span class="inline-flex items-center gap-1 font-semibold text-gray-700 shrink-0">
 <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>{{ number_format((float) $rating, 1) }}
 </span>
 </div>
 </div>
 </div>
 @if($seller->monthly_capacity)
 <span class="bg-primary/10 text-primary text-[10px] font-bold px-2.5 py-1 rounded-full whitespace-nowrap shrink-0">{{ $seller->monthly_capacity }} unit/bln</span>
 @endif
 </div>

 <!-- Spesialisasi (Chip Singkat) -->
 <div class="flex flex-wrap gap-1.5 min-h-[26px]">
 @forelse($visibleChips as $chip)
 <span class="bg-[#FAF8F6] border border-gray-200/80 text-gray-700 text-[11px] font-medium px-2.5 py-1 rounded-lg">
 {{ \Illuminate\Support\Str::limit($chip, 22) }}
 </span>
 @empty
 <span class="text-xs text-gray-400">Furnitur kustom</span>
 @endforelse
 @if($extraChips > 0)
 <span class="bg-gray-100 text-gray-500 text-[11px] font-semibold px-2 py-1 rounded-lg">+{{ $extraChips }}</span>
 @endif
 </div>

 <!-- Alamat Singkat -->
 @if($seller->store_address)
 <p class="text-[11px] text-gray-400 truncate border-t border-gray-100 pt-3" title="{{ $seller->store_address }}">
 <i class="fa-regular fa-building mr-1.5 text-gray-300"></i>{{ $seller->store_address }}
 </p>
 @endif
 </div>

 <!-- Tombol Aksi -->
 <div class="flex items-center gap-2 pt-1">
 <a href="{{ b2b_route('designer.b2b.rfq.create.seller', $seller) }}" class="flex-1 h-10 bg-primary hover:bg-[#8C4E1E] text-white px-4 rounded-xl font-bold text-xs inline-flex items-center justify-center transition-all shadow-sm whitespace-nowrap">
 Ajukan Proyek <i class="fa-solid fa-arrow-right ml-1.5 text-[11px]"></i>
 </a>
 @if($existingRfq)
 <a href="{{ b2b_route('designer.b2b.negosiasi', $existingRfq) }}" title="Lihat proyek aktif dengan mitra ini" class="h-10 px-3.5 border border-gray-200 hover:border-primary hover:text-primary text-gray-700 rounded-xl font-bold text-xs inline-flex items-center justify-center transition-all whitespace-nowrap">
 Proyek
 </a>
 @endif
 @if($seller->portfolio_url)
 <a href="{{ $seller->portfolio_url }}" target="_blank" rel="noopener" title="Lihat Portofolio" class="w-10 h-10 border border-gray-200 rounded-xl hover:bg-gray-50 hover:border-primary/40 text-gray-500 hover:text-primary inline-flex items-center justify-center transition-all shrink-0">
 <i class="fa-solid fa-images text-xs"></i>
 </a>
 @endif
 </div>
 </div>
 @empty
 <div class="md:col-span-2 xl:col-span-3 bg-white rounded-xl border border-gray-100 p-12 text-center">
 <i class="fa-solid fa-store text-4xl text-gray-300 mb-3 block"></i>
 <p class="text-sm font-bold text-gray-700">Belum ada mitra workshop yang cocok dengan filter Anda.</p>
 <p class="text-xs text-gray-500 mt-1">Coba longgarkan filter wilayah atau material.</p>
 </div>
 @endforelse
 </div>

 @if(method_exists($sellers, 'hasPages') && $sellers->hasPages())
 @include('partials.pagination', ['paginator' => $sellers, 'label' => 'mitra'])
 @endif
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

    // Poster Slide Interaktif di Hero Banner
    (function() {
        const banner = document.getElementById('workshop-poster-banner');
        const slides = Array.from(document.querySelectorAll('[data-poster-slide]'));
        const dots = Array.from(document.querySelectorAll('[data-poster-dot]'));
        const miniIcon = document.getElementById('poster-mini-icon');
        const miniTitle = document.getElementById('poster-mini-title');
        const miniSub = document.getElementById('poster-mini-sub');

        if (!banner || slides.length === 0) return;

        const miniMeta = [
            { icon: 'fa-solid fa-couch', title: 'Workshop Terverifikasi', sub: '{{ $sellers->total() }} mitra siap produksi' },
            { icon: 'fa-solid fa-layer-group', title: '5 Tahap Produksi', sub: 'Laporan foto tiap progres' },
            { icon: 'fa-solid fa-handshake', title: 'Negosiasi & BAST', sub: 'Transparan hingga selesai' },
        ];

        let current = 0;
        let timer = null;

        function goTo(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach((el, i) => {
                el.classList.toggle('is-active', i === current);
                el.classList.toggle('is-hidden', i !== current);
            });
            dots.forEach((dot, i) => {
                if (i === current) {
                    dot.classList.remove('w-2', 'bg-white/40');
                    dot.classList.add('w-7', 'bg-white');
                } else {
                    dot.classList.remove('w-7', 'bg-white');
                    dot.classList.add('w-2', 'bg-white/40');
                }
            });
            if (miniIcon && miniTitle && miniSub && miniMeta[current]) {
                miniIcon.className = miniMeta[current].icon + ' text-sm';
                miniTitle.textContent = miniMeta[current].title;
                miniSub.textContent = miniMeta[current].sub;
            }
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(() => goTo(current + 1), 4500);
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                goTo(i);
                startAuto();
            });
        });

        banner.addEventListener('mouseenter', stopAuto);
        banner.addEventListener('mouseleave', startAuto);

        startAuto();
    })();
    </script>
<script>
(function() {
 const sidebar = document.getElementById("sidebar");
 const main = document.getElementById("main-content");
 window.toggleSidebar = function() {
 if (!sidebar) return;
 if (window.innerWidth < 768) {
 sidebar.classList.toggle("sidebar-open");
 } else {
 sidebar.classList.toggle("sidebar-hidden");
 main?.classList.toggle("main-expanded");
 }
 };
 const toggleBtn = document.getElementById("toggle-sidebar");
 if (toggleBtn && !toggleBtn.dataset.designerSidebarBound) {
 toggleBtn.dataset.designerSidebarBound = "1";
 toggleBtn.addEventListener("click", function(e) {
 e.stopImmediatePropagation();
 window.toggleSidebar();
 }, true);
 }
 main?.addEventListener("click", function(e) {
 if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar") && !e.target.closest("[onclick*=toggleSidebar]")) {
 sidebar.classList.remove("sidebar-open");
 }
 });
})();
</script>
</body>
</html>

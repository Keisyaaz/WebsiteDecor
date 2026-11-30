<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Designer - Kelola Portofolio</title>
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
    <!-- Pannellum 360 Viewer -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"/>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
        body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; color: #1F2937; }
        h1, h2, h3, h4, h5, h6, .font-heading, .hero-banner-text { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
        p { line-height: 1.6; }
        a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .cta-button, .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        .bg-primary { background-color: #B5733A; }
        .text-primary { color: #B5733A; }
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
            #main-content { margin-left: 0 !important; }
        }
        @media (min-width: 768px) {
            #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
            #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
        }
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #B5733A; border-radius: 10px; }
        .modal-scroll::-webkit-scrollbar { width: 5px; }
        .modal-scroll::-webkit-scrollbar-track { background: transparent; }
        .modal-scroll::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 9999px; }
        .modal-scroll::-webkit-scrollbar-thumb:hover { background: #D1D5DB; }

        /* Pannellum overrides */
        .pnlm-container { background: #111 !important; }
        .pnlm-load-box { background: rgba(28,20,16,0.85) !important; border: 1px solid rgba(181, 115, 58, 0.25); border-radius: 12px; color: #fff; }
        .pnlm-lbox { border-color: #B5733A !important; }

        /* Modal Animation */
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.97) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-animate {
            animation: modalFadeIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    <!-- SIDEBAR -->
    @include('designer.partials.sidebar')

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        <!-- HEADER -->
        @include('designer.partials.header', ['title' => 'Kelola Portofolio'])

        <!-- CONTENT -->
        <div class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1">
            <!-- Baris 1: Header Halaman -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Kelola Portofolio</p>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight leading-tight">Portofolio Desain</h1>
                    <p class="text-xs text-gray-500 mt-1">Terunggah {{ $manualPortfoliosCount }} dari {{ $maxManualPortfolios }} karya manual (minimal 3, maksimal 5).</p>
                </div>

                <div class="shrink-0">
                    @if($manualPortfoliosCount < $maxManualPortfolios)
                        <a href="{{ route('designer.portfolio.create') }}"
                            class="h-10 px-4 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold shadow-sm transition-colors inline-flex items-center justify-center gap-2 whitespace-nowrap w-full sm:w-auto">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                            <span>Tambah Portofolio</span>
                        </a>
                    @else
                        <button type="button" disabled
                            class="h-10 px-4 bg-gray-200 text-gray-500 cursor-not-allowed rounded-xl text-xs font-semibold inline-flex items-center justify-center gap-2 whitespace-nowrap w-full sm:w-auto">
                            <i class="fa-solid fa-plus text-[11px]"></i>
                            <span>Tambah Portofolio</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Baris 2: Pencarian Modern & Dropdown Filter Kategori -->
            @php
                $currentFilter = $activeCategory ?? '';
                $filterOptions = [
                    '' => 'Semua Kategori',
                    'Residential' => 'Hunian',
                    'Commercial' => 'Komersial',
                    'Hospitality' => 'Hotel & Kafe',
                    'Completed Project' => 'Proyek Klien',
                ];
                $activeFilterLabel = $filterOptions[$currentFilter] ?? 'Semua Kategori';
            @endphp
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                    <input type="text" id="portfolioSearch" placeholder="Cari judul atau kategori proyek..."
                        class="w-full h-10 bg-white border border-gray-200 rounded-xl pl-9 pr-9 text-xs font-medium text-gray-800 placeholder:text-gray-400 shadow-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                        oninput="filterPortfolio()">
                    <button type="button" id="clearSearchBtn" onclick="clearPortfolioSearch()" aria-label="Hapus pencarian"
                        class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 w-6 h-6 rounded-md text-gray-400 hover:text-gray-700 hover:bg-gray-100 items-center justify-center transition-colors">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                </div>

                <!-- Custom Dropdown Filter Kategori (100% Plus Jakarta Sans, tanpa popup bawaan OS) -->
                <div id="categoryFilterWrapper" class="relative w-full sm:w-52 shrink-0">
                    <button type="button" id="categoryFilterBtn" onclick="toggleCategoryDropdown()" aria-haspopup="listbox" aria-expanded="false"
                        class="w-full h-10 bg-white border border-gray-200 hover:border-primary/50 rounded-xl px-3.5 text-xs font-semibold text-gray-700 shadow-sm focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-2 truncate">
                            <i class="fa-solid fa-sliders text-[11px] {{ $currentFilter !== '' ? 'text-primary' : 'text-gray-400' }}"></i>
                            <span class="truncate">{{ $activeFilterLabel }}</span>
                        </span>
                        <i id="categoryFilterChevron" class="fa-solid fa-chevron-down text-[10px] text-gray-400 transition-transform duration-200 shrink-0"></i>
                    </button>

                    <div id="categoryFilterMenu" role="listbox"
                        class="hidden absolute right-0 mt-1.5 w-full bg-white border border-gray-100 rounded-xl shadow-lg py-1.5 z-30">
                        @foreach($filterOptions as $optKey => $optLabel)
                            @php $isSelected = $currentFilter === $optKey; @endphp
                            <a href="{{ $optKey === '' ? route('designer.portfolio.index') : route('designer.portfolio.index', ['category' => $optKey]) }}"
                                class="flex items-center justify-between px-3.5 py-2 text-xs transition-colors {{ $isSelected ? 'bg-[#FAF5EF] text-primary font-semibold' : 'text-gray-700 font-medium hover:bg-gray-50' }}">
                                <span>{{ $optLabel }}</span>
                                @if($isSelected)
                                    <i class="fa-solid fa-check text-[10px] text-primary"></i>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-3.5 rounded-xl text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-3.5 rounded-xl text-xs font-semibold flex items-center gap-2.5 shadow-sm">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($manualPortfoliosCount >= $maxManualPortfolios)
                <div class="bg-[#FAF5EF] border border-[#E8D5B7] text-gray-800 px-5 py-4 rounded-xl shadow-sm flex items-start gap-3.5">
                    <div class="w-9 h-9 bg-white text-primary border border-[#E8D5B7] rounded-lg flex items-center justify-center shrink-0 text-sm">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-gray-900">Kuota Unggah Manual Penuh ({{ $manualPortfoliosCount }}/{{ $maxManualPortfolios }})</h4>
                        <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                            Hapus salah satu karya manual jika ingin menggantinya, atau selesaikan konsultasi proyek di DECOR agar portofolio bertambah otomatis.
                        </p>
                    </div>
                </div>
            @endif

            @php
                $categoryMap = [
                    'residential' => 'Hunian',
                    'commercial' => 'Komersial',
                    'hospitality' => 'Hotel & Kafe',
                    'completed project' => 'Proyek Klien',
                    'interior' => 'Interior',
                ];
                $durationMap = [
                    '1-3 months' => '1–3 Bulan',
                    '1-6 months' => '1–6 Bulan',
                    '1-9 months' => '1–9 Bulan',
                    '1-12 months' => '1–12 Bulan',
                ];
                $statusColors = [
                    'pending' => 'bg-amber-50/95 text-amber-700 border-amber-200',
                    'approved' => 'bg-emerald-50/95 text-emerald-700 border-emerald-200',
                    'rejected' => 'bg-red-50/95 text-red-700 border-red-200',
                ];
                $statusLabels = [
                    'pending' => 'MENUNGGU',
                    'approved' => 'DISETUJUI',
                    'rejected' => 'DITOLAK',
                ];
            @endphp

            <!-- PORTFOLIO GRID -->
            <div id="grid-content" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($portfolios as $portfolio)
                    @php
                        $imageSrc = $portfolio->image_url
                            ? storage_url($portfolio->image_url)
                            : '';

                        $rawCategory = trim((string) ($portfolio->category ?? ''));
                        if ($rawCategory === '' && !is_null($portfolio->consultation_id)) {
                            $categoryLabel = 'Proyek Klien';
                        } else {
                            $categoryLabel = $categoryMap[strtolower($rawCategory !== '' ? $rawCategory : 'interior')] ?? $rawCategory;
                        }

                        $rawArea = trim((string) ($portfolio->area ?? ''));
                        $hasArea = $rawArea !== '' && $rawArea !== '-';

                        $rawDuration = trim((string) ($portfolio->duration ?? ''));
                        $hasDuration = $rawDuration !== '' && $rawDuration !== '-';
                        $durationLabel = $hasDuration ? ($durationMap[strtolower($rawDuration)] ?? $rawDuration) : '-';

                        $rawBudget = trim((string) ($portfolio->budget ?? ''));
                        $formattedBudget = '';
                        if ($rawBudget !== '' && $rawBudget !== '-') {
                            $formattedBudget = preg_match('/^\d+(\.\d+)?$/', $rawBudget)
                                ? 'Rp ' . number_format((float) $rawBudget, 0, ',', '.')
                                : $rawBudget;
                        }

                        $statusBadgeColor = $statusColors[$portfolio->status] ?? 'bg-gray-50/95 text-gray-700 border-gray-200';
                        $statusBadgeLabel = $statusLabels[$portfolio->status] ?? strtoupper((string) $portfolio->status);

                        $cleanDescription = trim(preg_replace('/\s+/', ' ', (string) ($portfolio->description ?? '')));
                    @endphp

                    <div class="portfolio-card flex flex-col bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden group hover:border-primary/30 hover:shadow-md transition-all duration-300"
                        id="portfolio-card-{{ $portfolio->id }}"
                        data-id="{{ $portfolio->id }}"
                        data-title="{{ $portfolio->title }}"
                        data-image-url="{{ $imageSrc }}"
                        data-is-360="{{ $portfolio->is_360 ? 'true' : 'false' }}"
                        data-category="{{ $categoryLabel }}"
                        data-area="{{ $hasArea ? $rawArea : '-' }}"
                        data-duration="{{ $durationLabel }}"
                        data-budget="{{ $formattedBudget }}"
                        data-edit-url="{{ is_null($portfolio->consultation_id) ? route('designer.portfolio.edit', $portfolio->id) : '' }}"
                        data-description="{{ $cleanDescription !== '' ? $cleanDescription : 'Belum ada deskripsi proyek.' }}">

                        <!-- Visual Area -->
                        <div class="aspect-[4/3] bg-gray-100 relative overflow-hidden cursor-pointer" onclick="openPortfolioModalFromCard({{ $portfolio->id }})">
                            <img src="{{ $imageSrc }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border backdrop-blur-sm shadow-sm whitespace-nowrap {{ $statusBadgeColor }}">
                                    {{ $statusBadgeLabel }}
                                </span>
                            </div>

                            @if($portfolio->is_360)
                                <div class="absolute top-3 right-3">
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border bg-primary text-white border-primary-dark/30 shadow-sm whitespace-nowrap">
                                        360°
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="p-5 flex-1 flex flex-col">
                            <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">{{ $categoryLabel }}</p>
                            <div class="flex items-start justify-between gap-3 mb-3">
                                <h4 class="text-[15px] font-bold text-gray-900 tracking-tight leading-snug line-clamp-1 cursor-pointer hover:text-primary transition-colors"
                                    onclick="openPortfolioModalFromCard({{ $portfolio->id }})"
                                    title="{{ $portfolio->title }}">
                                    {{ $portfolio->title }}
                                </h4>
                                @if($formattedBudget !== '')
                                    <span class="text-xs font-bold text-primary whitespace-nowrap shrink-0 mt-0.5">{{ $formattedBudget }}</span>
                                @endif
                            </div>

                            <!-- Metadata Row (Hidden cleanly if both area & duration are empty) -->
                            <div id="meta-row-{{ $portfolio->id }}" class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-2 mb-4 text-xs text-gray-500 {{ ($hasArea || $hasDuration) ? '' : 'hidden' }}">
                                <div class="inline-flex items-center gap-1.5 {{ $hasArea ? '' : 'hidden' }}" id="area-badge-{{ $portfolio->id }}">
                                    <i class="fa-solid fa-ruler-combined text-[11px] text-gray-400"></i>
                                    <span class="font-medium" id="area-val-{{ $portfolio->id }}">{{ $rawArea }}</span>
                                </div>
                                @if($hasDuration)
                                    <div class="inline-flex items-center gap-1.5" data-has-duration="1">
                                        <i class="fa-regular fa-clock text-[11px] text-gray-400"></i>
                                        <span class="font-medium">{{ $durationLabel }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Actions -->
                            <div class="mt-auto pt-3.5 border-t border-gray-100 flex items-center justify-between gap-2">
                                <button type="button" onclick="openPortfolioModalFromCard({{ $portfolio->id }})"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:text-primary-dark transition-colors">
                                    @if($portfolio->is_360)
                                        <i class="fa-solid fa-vr-cardboard text-xs"></i>
                                        <span>Lihat 360°</span>
                                    @else
                                        <i class="fa-regular fa-eye text-xs"></i>
                                        <span>Lihat Detail</span>
                                    @endif
                                </button>

                                <div class="flex items-center gap-1.5">
                                    @if(is_null($portfolio->consultation_id))
                                        <a href="{{ route('designer.portfolio.edit', $portfolio->id) }}"
                                            class="w-8 h-8 inline-flex items-center justify-center bg-white border border-gray-200 rounded-lg text-gray-500 hover:border-primary hover:text-primary hover:bg-[#FAF5EF] transition-colors"
                                            title="Edit Portofolio" aria-label="Edit Portofolio">
                                            <i class="fa-solid fa-pen text-[11px]"></i>
                                        </a>
                                    @endif
                                    <button type="button" onclick="openDeleteModal({{ $portfolio->id }})"
                                        class="w-8 h-8 inline-flex items-center justify-center bg-white border border-gray-200 rounded-lg text-gray-400 hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition-colors"
                                        title="Hapus Portofolio" aria-label="Hapus Portofolio">
                                        <i class="fa-regular fa-trash-can text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-xl border border-gray-100 shadow-sm py-16 px-6 text-center">
                        <div class="w-14 h-14 bg-[#FAF5EF] text-primary border border-[#E8D5B7] rounded-xl flex items-center justify-center mx-auto mb-3.5 text-xl">
                            <i class="fa-solid fa-briefcase"></i>
                        </div>
                        @if(!empty($currentFilter))
                            <h3 class="text-sm font-bold text-gray-900">Belum Ada Portofolio di Kategori Ini</h3>
                            <p class="text-xs text-gray-500 mt-1">Pilih kategori lain atau tampilkan seluruh portofolio Anda.</p>
                            <a href="{{ route('designer.portfolio.index') }}"
                                class="mt-4 h-9 px-4 border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 rounded-lg text-xs font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                                <span>Tampilkan Semua</span>
                            </a>
                        @else
                            <h3 class="text-sm font-bold text-gray-900">Belum Ada Portofolio</h3>
                            <p class="text-xs text-gray-500 mt-1">Unggah minimal 3 dokumentasi karya terbaik Anda untuk mulai menerima klien.</p>
                            <a href="{{ route('designer.portfolio.create') }}"
                                class="mt-4 h-9 px-4 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-semibold inline-flex items-center justify-center gap-2 transition-colors">
                                <i class="fa-solid fa-plus text-[10px]"></i>
                                <span>Tambah Portofolio</span>
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>

            @include('partials.pagination', ['paginator' => $portfolios, 'label' => 'portofolio', 'standalone' => true])

            <!-- Pesan Tidak Ditemukan (Search) -->
            <div id="no-result-msg" class="hidden bg-white rounded-xl border border-gray-100 shadow-sm py-14 px-6 text-center w-full">
                <div class="w-12 h-12 bg-gray-50 border border-gray-100 rounded-xl flex items-center justify-center mx-auto mb-3 text-gray-400">
                    <i class="fa-solid fa-magnifying-glass text-base"></i>
                </div>
                <p class="text-sm font-bold text-gray-800">Portofolio tidak ditemukan</p>
                <p class="text-xs text-gray-500 mt-0.5">Coba gunakan kata kunci judul proyek yang lain.</p>
            </div>
        </div>

        @include('partials.footer')
    </main>

    <!-- DELETE CONFIRMATION MODAL -->
    <div id="deleteModal" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white rounded-xl p-6 max-w-sm w-full shadow-xl border border-gray-100 text-center space-y-4 modal-animate">
            <div class="w-12 h-12 bg-red-50 text-red-600 border border-red-100 rounded-xl flex items-center justify-center mx-auto text-lg">
                <i class="fa-regular fa-trash-can"></i>
            </div>
            <div class="space-y-1">
                <h4 class="text-base font-bold text-gray-900">Hapus Portofolio?</h4>
                <p class="text-xs text-gray-500 leading-relaxed">Portofolio yang dihapus tidak dapat dikembalikan dari daftar karya Anda.</p>
            </div>
            <form id="deleteForm" method="POST" class="pt-2 grid grid-cols-2 gap-2.5">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                    class="h-10 px-4 border border-gray-200 bg-white rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="btn-plain h-10 px-4 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-semibold shadow-sm transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- PORTFOLIO DETAIL & 360 VIEW MODAL -->
    <div id="portfolioModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white w-full max-w-4xl rounded-2xl overflow-hidden shadow-2xl relative flex flex-col md:flex-row h-[88vh] md:h-[540px] border border-gray-100 modal-animate">
            <!-- Left Column: Visual Area -->
            <div id="modalVisualWrap" class="w-full md:w-[56%] h-[42%] md:h-full bg-[#F4F1EE] relative shrink-0 md:border-r md:border-gray-100 flex items-center justify-center overflow-hidden">
                <img id="modalStaticImage" src="" alt="Detail portofolio" class="max-w-full max-h-full object-contain p-4 hidden">
                <div id="modal360Viewer" class="w-full h-full hidden"></div>
                <div id="modal360Indicator" class="absolute bottom-4 left-4 bg-black/70 backdrop-blur-sm text-white px-3.5 py-2 rounded-lg text-[11px] font-medium pointer-events-none flex items-center gap-2 hidden">
                    <i class="fa-solid fa-vr-cardboard text-primary"></i>
                    <span>Klik &amp; seret untuk memutar ruangan 360°</span>
                </div>
            </div>

            <!-- Right Column: Info Area -->
            <div class="w-full md:w-[44%] h-[58%] md:h-full flex flex-col bg-white overflow-hidden">
                <!-- Fixed Header -->
                <div class="shrink-0 px-6 pt-5 pb-4 border-b border-gray-100">
                    <div class="flex items-center justify-between gap-3">
                        <span id="modalCategory" class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border bg-[#FAF5EF] text-primary border-[#E8D5B7]">
                            Interior
                        </span>
                        <button type="button" onclick="closePortfolioModal()" aria-label="Tutup detail portofolio"
                            class="w-8 h-8 bg-white border border-gray-200 rounded-lg inline-flex items-center justify-center text-gray-400 hover:bg-gray-50 hover:text-gray-900 transition-colors shrink-0">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                    <h3 id="modalTitle" class="text-lg font-bold text-gray-900 tracking-tight mt-2.5 leading-snug">Judul Proyek</h3>
                    <p id="modalBudget" class="text-sm font-bold text-primary mt-1 hidden"></p>
                </div>

                <!-- Scrollable Body -->
                <div class="flex-1 overflow-y-auto px-6 py-4 pb-6 space-y-4 modal-scroll">
                    <!-- Specs -->
                    <div class="divide-y divide-gray-100 border-b border-gray-100 pb-3.5">
                        <div class="pb-3 flex items-center justify-between gap-3">
                            <span class="text-xs text-gray-500">Estimasi Durasi</span>
                            <span id="modalDuration" class="text-xs font-semibold text-gray-900">-</span>
                        </div>

                        <div class="pt-3">
                            <!-- Mode Baca Luas Area -->
                            <div id="areaDisplayRow" class="flex items-center justify-between gap-3">
                                <span class="text-xs text-gray-500">Luas Area</span>
                                <div class="inline-flex items-center gap-2.5">
                                    <span id="modalAreaText" class="text-xs font-semibold text-gray-900">Belum diisi</span>
                                    <button type="button" onclick="toggleAreaEdit(true)"
                                        class="text-[11px] font-semibold text-primary hover:text-primary-dark hover:underline transition-colors">
                                        Ubah
                                    </button>
                                </div>
                            </div>

                            <!-- Mode Edit Inline Luas Area -->
                            <div id="areaEditRow" class="hidden space-y-1.5">
                                <label for="modalAreaInput" class="block text-xs font-semibold text-gray-700">Luas Area</label>
                                <div class="flex items-center gap-1.5">
                                    <input type="text" id="modalAreaInput" placeholder="Contoh: 45 m²"
                                        class="w-full h-9 bg-white border border-gray-200 rounded-lg px-3 text-xs font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                    <button type="button" onclick="savePortfolioArea()"
                                        class="bg-primary hover:bg-primary-dark text-white text-xs font-semibold h-9 px-3 rounded-lg transition-colors inline-flex items-center justify-center shrink-0 animate-save-btn"
                                        title="Simpan Luas Area">
                                        Simpan
                                    </button>
                                    <button type="button" onclick="toggleAreaEdit(false)"
                                        class="border border-gray-200 bg-white hover:bg-gray-50 text-gray-500 text-xs font-semibold h-9 px-2.5 rounded-lg transition-colors inline-flex items-center justify-center shrink-0"
                                        title="Batal">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </div>
                            </div>
                            <span id="saveStatus" class="text-[11px] font-semibold text-emerald-600 hidden block mt-1.5">Luas area tersimpan.</span>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <h4 class="text-xs font-semibold text-gray-700">Konsep &amp; Deskripsi</h4>
                        <p id="modalDescription" class="text-sm text-gray-600 leading-relaxed">
                            Belum ada deskripsi proyek.
                        </p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="shrink-0 px-6 py-3.5 border-t border-gray-100 bg-[#FAF9F7] flex items-center justify-between gap-2">
                    <a id="modalEditBtn" href="#"
                        class="hidden h-9 px-3.5 border border-[#E8D5B7] bg-white hover:bg-[#FAF5EF] text-primary rounded-lg text-xs font-semibold items-center gap-1.5 transition-colors">
                        <i class="fa-solid fa-pen text-[10px]"></i>
                        <span>Edit Portofolio</span>
                    </a>
                    <button type="button" onclick="closePortfolioModal()"
                        class="ml-auto h-9 px-4 border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 rounded-lg text-xs font-semibold transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let activeViewer = null;
        let openPortfolioId = null;

        function filterPortfolio() {
            const input = document.getElementById('portfolioSearch');
            const clearBtn = document.getElementById('clearSearchBtn');
            const rawVal = input?.value || '';
            const filter = rawVal.trim().toUpperCase();
            const cards = document.querySelectorAll('.portfolio-card');
            let visibleCount = 0;

            if (clearBtn) {
                if (rawVal.length > 0) {
                    clearBtn.classList.remove('hidden');
                    clearBtn.classList.add('inline-flex');
                } else {
                    clearBtn.classList.add('hidden');
                    clearBtn.classList.remove('inline-flex');
                }
            }

            cards.forEach(card => {
                const title = card.querySelector('h4')?.innerText || '';
                const category = card.getAttribute('data-category') || '';
                if (title.toUpperCase().includes(filter) || category.toUpperCase().includes(filter)) {
                    card.classList.remove('hidden');
                    card.classList.add('flex');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                    card.classList.remove('flex');
                }
            });

            const noResultMsg = document.getElementById('no-result-msg');
            if (noResultMsg && cards.length > 0) {
                if (visibleCount === 0) {
                    noResultMsg.classList.remove('hidden');
                } else {
                    noResultMsg.classList.add('hidden');
                }
            }
        }

        function clearPortfolioSearch() {
            const input = document.getElementById('portfolioSearch');
            if (input) {
                input.value = '';
                input.focus();
            }
            filterPortfolio();
        }

        function toggleCategoryDropdown() {
            const menu = document.getElementById('categoryFilterMenu');
            const btn = document.getElementById('categoryFilterBtn');
            const chevron = document.getElementById('categoryFilterChevron');
            if (!menu || !btn) return;
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !isHidden);
            btn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', isHidden);
        }

        function closeCategoryDropdown() {
            const menu = document.getElementById('categoryFilterMenu');
            const btn = document.getElementById('categoryFilterBtn');
            const chevron = document.getElementById('categoryFilterChevron');
            if (menu) menu.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (chevron) chevron.classList.remove('rotate-180');
        }

        function openDeleteModal(id) {
            const form = document.getElementById('deleteForm');
            form.action = `/designer/portfolio/${id}/destroy`;
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function toggleAreaEdit(isEditing) {
            const displayRow = document.getElementById('areaDisplayRow');
            const editRow = document.getElementById('areaEditRow');
            const input = document.getElementById('modalAreaInput');
            if (!displayRow || !editRow) return;
            if (isEditing) {
                displayRow.classList.add('hidden');
                editRow.classList.remove('hidden');
                setTimeout(() => input?.focus(), 30);
            } else {
                editRow.classList.add('hidden');
                displayRow.classList.remove('hidden');
            }
        }

        function openPortfolioModalFromCard(id) {
            const card = document.getElementById(`portfolio-card-${id}`);
            if (!card) return;

            const title = card.getAttribute('data-title') || '';
            const imageUrl = card.getAttribute('data-image-url') || '';
            const is360 = card.getAttribute('data-is-360') === 'true';
            const category = card.getAttribute('data-category') || 'Interior';
            const area = card.getAttribute('data-area') || '-';
            const duration = card.getAttribute('data-duration') || '-';
            const budget = card.getAttribute('data-budget') || '';
            const editUrl = card.getAttribute('data-edit-url') || '';
            const description = card.getAttribute('data-description') || 'Belum ada deskripsi proyek.';

            openPortfolioModal(id, title, imageUrl, is360, category, area, duration, description, budget, editUrl);
        }

        function openPortfolioModal(id, title, imageUrl, is360, category, area, duration, description, budget = '', editUrl = '') {
            openPortfolioId = id;

            if (activeViewer) {
                try {
                    activeViewer.destroy();
                } catch (e) {}
                activeViewer = null;
            }

            document.getElementById('saveStatus').classList.add('hidden');
            toggleAreaEdit(false);

            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalAreaInput').value = area === '-' ? '' : area;

            const areaTextEl = document.getElementById('modalAreaText');
            if (areaTextEl) {
                if (area && area !== '-') {
                    areaTextEl.innerText = area;
                    areaTextEl.classList.remove('text-gray-400', 'font-medium');
                    areaTextEl.classList.add('text-gray-900', 'font-semibold');
                } else {
                    areaTextEl.innerText = 'Belum diisi';
                    areaTextEl.classList.add('text-gray-400', 'font-medium');
                    areaTextEl.classList.remove('text-gray-900', 'font-semibold');
                }
            }

            document.getElementById('modalDuration').innerText = duration;
            document.getElementById('modalDescription').innerText = description;

            const modalBudget = document.getElementById('modalBudget');
            if (modalBudget) {
                if (budget) {
                    modalBudget.innerText = budget;
                    modalBudget.classList.remove('hidden');
                } else {
                    modalBudget.classList.add('hidden');
                }
            }

            const modalEditBtn = document.getElementById('modalEditBtn');
            if (modalEditBtn) {
                if (editUrl) {
                    modalEditBtn.href = editUrl;
                    modalEditBtn.classList.remove('hidden');
                    modalEditBtn.classList.add('inline-flex');
                } else {
                    modalEditBtn.classList.add('hidden');
                    modalEditBtn.classList.remove('inline-flex');
                }
            }

            const visualWrap = document.getElementById('modalVisualWrap');
            const staticImg = document.getElementById('modalStaticImage');
            const viewer360 = document.getElementById('modal360Viewer');
            const indicator360 = document.getElementById('modal360Indicator');

            if (is360) {
                visualWrap?.classList.remove('bg-[#F4F1EE]');
                visualWrap?.classList.add('bg-neutral-900');
                staticImg.classList.add('hidden');
                viewer360.classList.remove('hidden');
                indicator360.classList.remove('hidden');

                let panoramaUrl = imageUrl;
                try {
                    const urlObj = new URL(imageUrl, window.location.origin);
                    if (urlObj.origin === window.location.origin) {
                        panoramaUrl = urlObj.pathname + urlObj.search + urlObj.hash;
                    }
                } catch (e) {
                    console.error('Failed to parse panorama URL, using original:', e);
                }

                setTimeout(() => {
                    activeViewer = pannellum.viewer('modal360Viewer', {
                        type: 'equirectangular',
                        panorama: panoramaUrl,
                        autoLoad: true,
                        compass: false,
                        showZoomCtrl: true,
                        mouseZoom: false,
                    });

                    setTimeout(() => {
                        if (activeViewer) {
                            activeViewer.resize();
                        }
                    }, 300);
                }, 50);
            } else {
                visualWrap?.classList.remove('bg-neutral-900');
                visualWrap?.classList.add('bg-[#F4F1EE]');
                staticImg.src = imageUrl;
                staticImg.classList.remove('hidden');
                viewer360.classList.add('hidden');
                indicator360.classList.add('hidden');
            }

            const modal = document.getElementById('portfolioModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePortfolioModal() {
            if (activeViewer) {
                try {
                    activeViewer.destroy();
                } catch (e) {}
                activeViewer = null;
            }

            const modal = document.getElementById('portfolioModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
            openPortfolioId = null;
        }

        function savePortfolioArea() {
            if (!openPortfolioId) return;
            const areaValue = document.getElementById('modalAreaInput').value;
            const saveBtn = document.querySelector('.animate-save-btn');
            const statusText = document.getElementById('saveStatus');

            saveBtn.disabled = true;
            saveBtn.innerHTML = '<i class="fa-solid fa-spinner animate-spin text-xs"></i>';

            fetch(`/designer/portfolio/${openPortfolioId}/update-area`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ area: areaValue })
            })
            .then(res => res.json())
            .then(data => {
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Simpan';
                if (data.success) {
                    statusText.innerText = 'Luas area tersimpan.';
                    statusText.classList.remove('hidden', 'text-red-600');
                    statusText.classList.add('text-emerald-600');

                    const areaTextEl = document.getElementById('modalAreaText');
                    if (areaTextEl) {
                        if (data.area && data.area !== '-') {
                            areaTextEl.innerText = data.area;
                            areaTextEl.classList.remove('text-gray-400', 'font-medium');
                            areaTextEl.classList.add('text-gray-900', 'font-semibold');
                        } else {
                            areaTextEl.innerText = 'Belum diisi';
                            areaTextEl.classList.add('text-gray-400', 'font-medium');
                            areaTextEl.classList.remove('text-gray-900', 'font-semibold');
                        }
                    }
                    toggleAreaEdit(false);

                    const card = document.getElementById(`portfolio-card-${openPortfolioId}`);
                    if (card) {
                        card.setAttribute('data-area', data.area);
                    }

                    const metaRow = document.getElementById(`meta-row-${openPortfolioId}`);
                    const cardBadge = document.getElementById(`area-badge-${openPortfolioId}`);
                    const cardVal = document.getElementById(`area-val-${openPortfolioId}`);
                    const hasDuration = metaRow?.querySelector('[data-has-duration="1"]') !== null;

                    if (data.area && data.area !== '-') {
                        if (metaRow) metaRow.classList.remove('hidden');
                        if (cardBadge) cardBadge.classList.remove('hidden');
                        if (cardVal) cardVal.innerText = data.area;
                    } else {
                        if (cardBadge) cardBadge.classList.add('hidden');
                        if (metaRow && !hasDuration) metaRow.classList.add('hidden');
                    }

                    setTimeout(() => statusText.classList.add('hidden'), 2000);
                } else {
                    statusText.innerText = 'Gagal menyimpan luas area.';
                    statusText.classList.remove('hidden', 'text-emerald-600');
                    statusText.classList.add('text-red-600');
                }
            })
            .catch(err => {
                console.error(err);
                saveBtn.disabled = false;
                saveBtn.innerHTML = 'Simpan';
                statusText.innerText = 'Terjadi kendala koneksi.';
                statusText.classList.remove('hidden', 'text-emerald-600');
                statusText.classList.add('text-red-600');
            });
        }

        window.addEventListener('click', function(e) {
            const deleteModal = document.getElementById('deleteModal');
            const portfolioModal = document.getElementById('portfolioModal');
            const filterWrapper = document.getElementById('categoryFilterWrapper');

            if (e.target === deleteModal) {
                closeDeleteModal();
            }
            if (e.target === portfolioModal) {
                closePortfolioModal();
            }
            if (filterWrapper && !filterWrapper.contains(e.target)) {
                closeCategoryDropdown();
            }
        });

        (function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main-content');
            window.toggleSidebar = function() {
                if (!sidebar) return;
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('sidebar-open');
                } else {
                    sidebar.classList.toggle('sidebar-hidden');
                    main?.classList.toggle('main-expanded');
                }
            };
            const toggleBtn = document.getElementById('toggle-sidebar');
            if (toggleBtn && !toggleBtn.dataset.designerSidebarBound) {
                toggleBtn.dataset.designerSidebarBound = '1';
                toggleBtn.addEventListener('click', function(e) {
                    e.stopImmediatePropagation();
                    window.toggleSidebar();
                }, true);
            }
            main?.addEventListener('click', function(e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains('sidebar-open') && !e.target.closest('#toggle-sidebar') && !e.target.closest('[onclick*=toggleSidebar]')) {
                    sidebar.classList.remove('sidebar-open');
                }
            });
        })();
    </script>
</body>
</html>

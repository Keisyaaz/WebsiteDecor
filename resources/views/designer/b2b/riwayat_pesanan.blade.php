<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Designer - Pesanan Produksi</title>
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
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
        p { line-height: 1.6; }
        a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        .bg-primary { background-color: #B5733A; }
        .text-primary { color: #B5733A; }
        .border-primary { border-color: #B5733A; }
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
        .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        @include('designer.partials.header', ['title' => 'Mitra Produksi'])

        @php
            $currentStatus = request('status', '');
            $currentSearch = request('search', '');

            $tabs = [
                ['key' => '', 'label' => 'Semua', 'count' => $stats['total'] ?? 0],
                ['key' => 'PENDING', 'label' => 'Menunggu Penawaran', 'count' => $stats['pending'] ?? 0],
                ['key' => 'QUOTED', 'label' => 'Penawaran Masuk', 'count' => $stats['quoted'] ?? 0],
                ['key' => 'IN_ORDER', 'label' => 'Dalam Produksi', 'count' => $stats['in_order'] ?? 0],
                ['key' => 'COMPLETED', 'label' => 'Selesai', 'count' => $stats['completed'] ?? 0],
                ['key' => 'REJECTED', 'label' => 'Ditolak', 'count' => $stats['rejected'] ?? 0],
            ];

            $bulanId = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];

            $formatDateId = function ($date) use ($bulanId): string {
                if (!$date) {
                    return '-';
                }
                return $date->format('d') . ' ' . ($bulanId[(int) $date->format('n')] ?? $date->format('M')) . ' ' . $date->format('Y');
            };

            $neutralIconBtn = 'w-9 h-9 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 hover:bg-gray-100 hover:text-gray-800 inline-flex items-center justify-center transition-all';
            $neutralWideIconBtn = 'w-[78px] h-9 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 hover:bg-gray-100 hover:text-gray-800 inline-flex items-center justify-center transition-all';
            $primaryIconBtn = 'w-9 h-9 rounded-lg border border-primary/20 bg-primary/10 text-primary hover:bg-primary hover:text-white inline-flex items-center justify-center transition-all';
            $emeraldIconBtn = 'w-9 h-9 rounded-lg border border-emerald-200 bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white inline-flex items-center justify-center transition-all';
            $tooltipClass = 'pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover:opacity-100 group-focus-within:opacity-100 z-30 shadow-sm';
        @endphp

        <div class="p-4 sm:p-6 lg:p-8 space-y-5 max-w-7xl mx-auto w-full flex-1">
            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    <a href="{{ b2b_route('designer.b2b.katalog') }}"
                       title="Kembali ke Katalog Workshop"
                       aria-label="Kembali ke Katalog Workshop"
                       class="mt-1 w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:text-primary hover:border-primary/40 inline-flex items-center justify-center transition-colors shrink-0">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div>
                        <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Mitra Produksi</div>
                        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Pesanan Produksi</h2>
                        <p class="text-xs text-gray-500 mt-1">Pantau penawaran workshop, progres produksi, hingga serah terima.</p>
                    </div>
                </div>

                <a href="{{ b2b_route('designer.b2b.katalog') }}"
                   class="h-10 bg-primary hover:bg-primary-dark text-white px-4 rounded-xl font-semibold text-xs inline-flex items-center justify-center gap-2 transition-colors shrink-0">
                    <i class="fa-solid fa-plus text-[11px]"></i>
                    <span>Ajukan Proyek</span>
                </a>
            </div>

            <!-- Tabel Ramping + Underline Tabs -->
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                <!-- Baris 1: Underline Status Tabs -->
                <div class="px-5 sm:px-6 pt-3.5 border-b border-gray-100">
                    <nav class="flex items-center gap-6 overflow-x-auto no-scrollbar -mb-px" aria-label="Filter Status Proyek">
                        @foreach($tabs as $tab)
                            @php
                                $isActive = $currentStatus === $tab['key'];
                                $tabParams = array_filter([
                                    'status' => $tab['key'] !== '' ? $tab['key'] : null,
                                    'search' => $currentSearch !== '' ? $currentSearch : null,
                                ]);
                                $tabUrl = b2b_route('designer.b2b.riwayat', $tabParams);
                            @endphp
                            <a href="{{ $tabUrl }}"
                               class="pb-3.5 text-xs font-semibold whitespace-nowrap inline-flex items-center gap-1.5 border-b-2 transition-colors {{ $isActive ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
                                <span>{{ $tab['label'] }}</span>
                                <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold tabular-nums {{ $isActive ? 'bg-primary/10 text-primary' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $tab['count'] }}
                                </span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <!-- Baris 2: Pencarian Lega -->
                <div class="px-5 sm:px-6 py-3 bg-[#FAF8F6]/70 border-b border-gray-100 flex items-center">
                    <form method="GET" action="{{ b2b_route('designer.b2b.riwayat') }}" class="flex items-center gap-2 w-full sm:w-auto">
                        @if($currentStatus !== '')
                            <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif
                        <div class="relative flex-1 sm:w-80">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text"
                                   name="search"
                                   value="{{ $currentSearch }}"
                                   placeholder="Cari nama proyek atau workshop..."
                                   class="h-9 pl-9 pr-8 text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 bg-white border border-gray-200 rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 w-full transition-colors">
                            @if($currentSearch !== '')
                                <a href="{{ b2b_route('designer.b2b.riwayat', array_filter(['status' => $currentStatus !== '' ? $currentStatus : null])) }}"
                                   title="Hapus pencarian"
                                   class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-xs">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                        <button type="submit"
                                class="h-9 bg-primary hover:bg-primary-dark text-white text-xs font-semibold px-4 rounded-lg transition-colors cursor-pointer shrink-0">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Tabel 5 Kolom Presisi -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs min-w-[820px]">
                        <thead>
                            <tr class="bg-gray-50/70 border-b border-gray-100 text-gray-500 font-semibold uppercase text-[10px] tracking-wider">
                                <th class="py-3.5 pl-6 pr-4">Proyek &amp; Workshop</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Nilai Proyek</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Tenggat</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                                <th class="py-3.5 pl-4 pr-6 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($rfqs as $rfq)
                                @php
                                    $order = $rfq->order;
                                    $isOrderCompleted = $order && $order->status === \App\Models\B2bOrder::STATUS_COMPLETED;
                                    $isOrderDelivered = $order && $order->status === \App\Models\B2bOrder::STATUS_DELIVERED;
                                    $isOrderReady = $order && $order->status === \App\Models\B2bOrder::STATUS_READY_FOR_DELIVERY;

                                    if ($isOrderCompleted) {
                                        $statusLabel = 'SELESAI';
                                        $statusClass = 'bg-green-50 text-green-700 border-green-200';
                                    } elseif ($isOrderDelivered) {
                                        $statusLabel = 'TERKIRIM';
                                        $statusClass = 'bg-teal-50 text-teal-700 border-teal-200';
                                    } elseif ($isOrderReady) {
                                        $statusLabel = 'SIAP DIKIRIM';
                                        $statusClass = 'bg-sky-50 text-sky-700 border-sky-200';
                                    } else {
                                        $statusMap = [
                                            'PENDING' => ['label' => 'MENUNGGU PENAWARAN', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                            'QUOTED' => ['label' => 'PENAWARAN MASUK', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                            'IN_ORDER' => ['label' => 'DALAM PRODUKSI', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                            'REJECTED' => ['label' => 'DITOLAK', 'class' => 'bg-red-50 text-red-700 border-red-200'],
                                            'CANCELLED' => ['label' => 'DIBATALKAN', 'class' => 'bg-gray-50 text-gray-600 border-gray-200'],
                                        ];
                                        $cfg = $statusMap[$rfq->status] ?? ['label' => strtoupper($rfq->status), 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
                                        $statusLabel = $cfg['label'];
                                        $statusClass = $cfg['class'];
                                    }

                                    $displayPrice = $rfq->latestQuotation ? $rfq->latestQuotation->total_price : $rfq->budget_ceiling;
                                    $shortCode = \Illuminate\Support\Str::afterLast($rfq->rfq_number, '-');

                                    $milestones = $order ? $order->milestones : collect();
                                    $totalStages = $milestones->count() > 0 ? $milestones->count() : 5;
                                    $completedStages = $milestones->filter(fn ($m) => (int) $m->progress_percent >= 100)->count();
                                    $progressPercent = $order ? $order->progress_percent : 0;
                                    $activeStage = $milestones->first(fn ($m) => (int) $m->progress_percent < 100) ?? $milestones->last();

                                    $canAccessBast = $order && ($isOrderReady || $isOrderDelivered || $isOrderCompleted || $progressPercent >= 100);
                                @endphp

                                <tr class="hover:bg-[#FAF8F6]/60 transition-colors">
                                    <!-- Kolom 1: Proyek & Workshop -->
                                    <td class="py-4 pl-6 pr-4 min-w-[260px] max-w-[360px]">
                                        <p class="font-heading font-bold text-[13px] text-gray-900 leading-snug line-clamp-1" title="{{ $rfq->project_name }}">
                                            {{ $rfq->project_name }}
                                        </p>
                                        <p class="text-[11px] text-gray-500 mt-1 flex flex-wrap items-center gap-x-1.5 gap-y-0.5" title="{{ $rfq->rfq_number }}">
                                            <span class="font-medium text-gray-700">{{ $rfq->seller->store_name ?? '-' }}</span>
                                            <span class="text-gray-300">&bull;</span>
                                            <span>{{ $formatDateId($rfq->created_at) }}</span>
                                        </p>
                                    </td>

                                    <!-- Kolom 2: Nilai Proyek -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <p class="font-heading font-bold text-[13px] text-gray-900 tabular-nums">
                                            Rp {{ number_format((float) $displayPrice, 0, ',', '.') }}
                                        </p>
                                    </td>

                                    <!-- Kolom 3: Tenggat -->
                                    <td class="py-4 px-4 text-gray-600 whitespace-nowrap">
                                        {{ $formatDateId($rfq->deadline) }}
                                    </td>

                                    <!-- Kolom 4: Status (+ Mini Progress Bar khusus Dalam Produksi) -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                        @if($rfq->status === 'IN_ORDER' && $order && !$isOrderCompleted && !$isOrderDelivered && !$isOrderReady)
                                            @php
                                                $stageHover = 'Tahap ' . ($activeStage?->stage_order ?? 1) . '/' . $totalStages . ': ' . ($activeStage?->stage_name ?? 'Persiapan produksi');
                                            @endphp
                                            <div class="flex items-center gap-2 mt-1.5 w-28" title="{{ $stageHover }}">
                                                <div class="flex-1 h-1 bg-gray-100 rounded-full overflow-hidden">
                                                    <div class="h-full rounded-full bg-primary" style="width: {{ max(0, min(100, $progressPercent)) }}%"></div>
                                                </div>
                                                <span class="text-[10px] font-bold text-primary tabular-nums shrink-0">{{ $progressPercent }}%</span>
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Kolom 5: Aksi (Ikon Kotak + Hover Tooltip, Lebar Simetris 2 Slot) -->
                                    <td class="py-4 pl-4 pr-6 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-1.5 flex-nowrap">
                                            @if($rfq->status === 'QUOTED' && $rfq->latestQuotation)
                                                <div class="relative group">
                                                    <a href="{{ b2b_route('designer.b2b.negosiasi', $rfq) }}"
                                                       aria-label="Negosiasi & Chat"
                                                       class="{{ $neutralIconBtn }}">
                                                        <i class="fa-solid fa-comments text-xs"></i>
                                                    </a>
                                                    <span class="{{ $tooltipClass }}">Negosiasi &amp; Chat</span>
                                                </div>
                                                <div class="relative group">
                                                    <a href="{{ b2b_route('designer.b2b.quotation', $rfq->latestQuotation) }}"
                                                       aria-label="Tinjau & Bayar DP"
                                                       class="{{ $primaryIconBtn }}">
                                                        <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                                                    </a>
                                                    <span class="{{ $tooltipClass }}">Tinjau &amp; Bayar DP</span>
                                                </div>
                                            @elseif($rfq->status === 'IN_ORDER' && $order)
                                                @if(!$canAccessBast)
                                                    <div class="relative group">
                                                        <a href="{{ b2b_route('designer.b2b.negosiasi', $rfq) }}"
                                                           aria-label="Negosiasi & Chat"
                                                           class="{{ $neutralIconBtn }}">
                                                            <i class="fa-solid fa-comments text-xs"></i>
                                                        </a>
                                                        <span class="{{ $tooltipClass }}">Negosiasi &amp; Chat</span>
                                                    </div>
                                                @endif
                                                <div class="relative group">
                                                    <a href="{{ b2b_route('designer.b2b.milestone', $order) }}"
                                                       aria-label="{{ $isOrderCompleted ? 'Riwayat Produksi' : 'Pantau Progres' }}"
                                                       class="{{ $isOrderCompleted ? $emeraldIconBtn : $primaryIconBtn }}">
                                                        <i class="fa-solid fa-industry text-xs"></i>
                                                    </a>
                                                    <span class="{{ $tooltipClass }}">{{ $isOrderCompleted ? 'Riwayat Produksi' : 'Pantau Progres' }}</span>
                                                </div>
                                                @if($canAccessBast)
                                                    <div class="relative group">
                                                        <a href="{{ b2b_route('designer.b2b.bast', $order) }}"
                                                           aria-label="Serah Terima (BAST)"
                                                           class="{{ $neutralIconBtn }}">
                                                            <i class="fa-solid fa-clipboard-check text-xs"></i>
                                                        </a>
                                                        <span class="{{ $tooltipClass }}">Serah Terima (BAST)</span>
                                                    </div>
                                                @endif
                                            @else
                                                <div class="relative group">
                                                    <a href="{{ b2b_route('designer.b2b.negosiasi', $rfq) }}"
                                                       aria-label="Negosiasi & Chat"
                                                       class="{{ $neutralWideIconBtn }}">
                                                        <i class="fa-solid fa-comments text-xs"></i>
                                                    </a>
                                                    <span class="{{ $tooltipClass }}">Negosiasi &amp; Chat</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-14 px-6 text-center">
                                        <div class="w-11 h-11 rounded-xl bg-[#FAF5EF] text-primary mx-auto flex items-center justify-center mb-2.5">
                                            <i class="fa-solid fa-folder-open text-base"></i>
                                        </div>
                                        <p class="text-sm font-semibold text-gray-800">Belum ada proyek produksi</p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            @if($currentSearch !== '' || $currentStatus !== '')
                                                Tidak ada proyek yang sesuai dengan filter saat ini.
                                            @else
                                                Ajukan proyek pertama Anda melalui Katalog Workshop.
                                            @endif
                                        </p>
                                        @if($currentSearch !== '' || $currentStatus !== '')
                                            <a href="{{ b2b_route('designer.b2b.riwayat') }}"
                                               class="mt-3.5 h-9 px-4 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold inline-flex items-center gap-1.5 transition-colors">
                                                Tampilkan Semua Proyek
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @include('partials.pagination', ['paginator' => $rfqs, 'label' => 'proyek'])
            </div>
        </div>
    </main>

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
                toggleBtn.dataset.designerSidebarBound = "true";
                toggleBtn.addEventListener("click", (e) => {
                    e.preventDefault();
                    window.toggleSidebar();
                });
            }
        })();
    </script>
</body>
</html>

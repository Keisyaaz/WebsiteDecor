<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Designer - Riwayat Konsultasi</title>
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

        body {
            background-color: #F8F6F4;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            color: #1F2937;
        }

        h1, h2, h3, h4, h5, h6, .font-heading, .hero-banner-text {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        p, label, input, select, textarea, table, td, th {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        p { line-height: 1.6; }

        a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .cta-button, .btn-primary {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        .bg-primary { background-color: #B5733A; }
        .text-primary { color: #B5733A; }
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #B5733A; border-radius: 10px; }

        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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
        @include('designer.partials.header', ['title' => 'Konsultasi'])

        @php
            $tab = $tab ?? request('tab', 'all');
            $typeFilter = $typeFilter ?? request('type', '');

            $statusMeta = [
                0 => ['label' => 'MENUNGGU BRIEF', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                1 => ['label' => 'SEDANG DIKERJAKAN', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                2 => ['label' => 'DITINJAU KLIEN', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                3 => ['label' => 'PERLU REVISI', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                4 => ['label' => 'SELESAI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
                5 => ['label' => 'MENUNGGU PERSETUJUAN', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                6 => ['label' => 'DITOLAK', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                7 => ['label' => 'MENUNGGU PEMBAYARAN', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                8 => ['label' => 'PENAWARAN TERKIRIM', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                9 => ['label' => 'MENUNGGU PELUNASAN', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
            ];

            $typeSwitches = [
                'project' => 'Proyek Desain',
                'chat' => 'Chat',
            ];

            $statusTabs = [
                'all' => ['label' => 'Semua', 'count' => $tabCounts['all'] ?? 0],
                'waiting_approval' => ['label' => 'Menunggu ACC', 'count' => $tabCounts['waiting_approval'] ?? 0],
                'in_progress' => ['label' => 'Dikerjakan', 'count' => $tabCounts['in_progress'] ?? 0],
                'under_review' => ['label' => 'Ditinjau', 'count' => $tabCounts['under_review'] ?? 0],
                'revision' => ['label' => 'Revisi', 'count' => $tabCounts['revision'] ?? 0],
                'payment' => ['label' => 'Pembayaran', 'count' => $tabCounts['payment'] ?? 0],
                'completed' => ['label' => 'Selesai', 'count' => $tabCounts['completed'] ?? 0],
                'rejected' => ['label' => 'Ditolak', 'count' => $tabCounts['rejected'] ?? 0],
            ];

            $hasActiveFilter = request()->filled('search') || $typeFilter !== '';
        @endphp

        <div class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1 max-w-7xl w-full">
            <!-- Header + 1-Click Type Switch -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Konsultasi Desain</p>
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900">Riwayat Konsultasi</h2>
                    <p class="text-xs text-gray-500 mt-1">Kelola brief, progres desain, dan riwayat konsultasi klien Anda.</p>
                </div>

                <div class="inline-flex items-center bg-white border border-gray-200/90 p-1 rounded-xl shadow-sm self-start sm:self-auto shrink-0 gap-1">
                    @foreach($typeSwitches as $switchKey => $switchLabel)
                        @php
                            $isActiveSwitch = $typeFilter === $switchKey;
                            $nextType = $isActiveSwitch ? null : $switchKey;
                        @endphp
                        <a href="{{ route('designer.consultations.index', array_filter(['tab' => $tab !== 'all' ? $tab : null, 'type' => $nextType, 'search' => request('search')], fn($v) => $v !== null && $v !== '')) }}"
                            title="{{ $isActiveSwitch ? 'Klik lagi untuk menampilkan semua tipe' : 'Filter tipe ' . $switchLabel }}"
                            class="h-8 px-3.5 rounded-lg text-xs whitespace-nowrap inline-flex items-center justify-center gap-1.5 transition-colors {{ $isActiveSwitch ? 'bg-primary text-white font-semibold shadow-sm' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-50 font-medium' }}">
                            <span>{{ $switchLabel }}</span>
                            @if($isActiveSwitch)
                                <i class="fa-solid fa-xmark text-[10px] opacity-80"></i>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Unified Table Card (Underline Tabs per Step + Search Row + Modern Table + Pagination) -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                <!-- Baris 1: Underline Tabs per Tahap Konsultasi -->
                <div class="px-6 border-b border-gray-100 flex items-center gap-5 overflow-x-auto whitespace-nowrap hide-scrollbar">
                    @foreach($statusTabs as $tabKey => $tabInfo)
                        @php $isActiveTab = $tab === $tabKey; @endphp
                        <a href="{{ route('designer.consultations.index', array_filter(['tab' => $tabKey !== 'all' ? $tabKey : null, 'type' => $typeFilter, 'search' => request('search')], fn($v) => $v !== null && $v !== '')) }}"
                            class="py-3.5 text-xs border-b-2 -mb-px transition-colors inline-flex items-center gap-1.5 {{ $isActiveTab ? 'border-primary text-primary font-bold' : 'border-transparent text-gray-500 hover:text-gray-900 font-medium' }}">
                            <span>{{ $tabInfo['label'] }}</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold leading-none {{ $isActiveTab ? 'bg-[#FAF5EF] text-primary' : 'bg-gray-100 text-gray-500' }}">
                                {{ $tabInfo['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <!-- Baris 2: Search Bar Lapang -->
                <div class="px-6 py-3.5 border-b border-gray-100">
                    <form action="{{ route('designer.consultations.index') }}" method="GET" class="flex items-center gap-2.5">
                        @if($tab !== 'all')
                            <input type="hidden" name="tab" value="{{ $tab }}">
                        @endif
                        @if($typeFilter !== '')
                            <input type="hidden" name="type" value="{{ $typeFilter }}">
                        @endif

                        <div class="relative flex-1 min-w-0">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama klien, topik proyek, atau #DEC..."
                                class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-9 pr-9 text-xs font-medium text-gray-700 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                            @if(request('search'))
                                <a href="{{ route('designer.consultations.index', array_filter(['tab' => $tab !== 'all' ? $tab : null, 'type' => $typeFilter], fn($v) => $v !== null && $v !== '')) }}"
                                    aria-label="Hapus pencarian"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </a>
                            @endif
                        </div>

                        <button type="submit"
                            class="h-10 px-4 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-semibold transition-colors shrink-0 cursor-pointer">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Modern Table -->
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-left border-collapse text-xs min-w-[820px]">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-[10px] tracking-wider">
                                <th class="py-3.5 pl-6 pr-4">Klien &amp; Proyek</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Tipe</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Anggaran</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Tanggal</th>
                                <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                                <th class="py-3.5 pl-4 pr-6 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($consultations as $consultation)
                                @php
                                    $clientName = $consultation->customer->user->full_name ?? 'Klien';
                                    $initials = collect(explode(' ', trim($clientName)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'KL';
                                    $meta = $statusMeta[$consultation->status] ?? ['label' => strtoupper(\App\Models\Consultation::getStatusLabel($consultation->status)), 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
                                    $orderCode = '#DEC-' . str_pad($consultation->id, 5, '0', STR_PAD_LEFT);
                                    $isChat = $consultation->consultation_type === 'chat_consultation';
                                @endphp
                                <tr class="hover:bg-[#FAF8F6]/70 transition-colors">
                                    <td class="py-4 pl-6 pr-4">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-xl bg-[#FAF1E8] border border-primary/15 text-primary font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ $initials }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-gray-900 text-[13px] truncate" title="{{ $consultation->title }}">
                                                    {{ $consultation->title ?: 'Konsultasi Desain Interior' }}
                                                </p>
                                                <p class="text-[11px] text-gray-500 mt-0.5 truncate">
                                                    <span class="font-medium text-gray-700">{{ $clientName }}</span>
                                                    <span class="text-gray-300 mx-1">&bull;</span>
                                                    <span class="text-gray-400">{{ $orderCode }}</span>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if($isChat)
                                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600">
                                                <i class="fa-regular fa-comments text-[11px] text-gray-400"></i>
                                                <span>Chat</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-800">
                                                <i class="fa-solid fa-compass-drafting text-[11px] text-primary"></i>
                                                <span>Proyek Desain</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="font-bold text-gray-900">{{ $consultation->budget_range ?: 'Diskusi' }}</span>
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap text-gray-500">
                                        {{ $consultation->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $meta['class'] }}">
                                            {{ $meta['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-4 pl-4 pr-6 text-center whitespace-nowrap">
                                        <a href="{{ route('designer.consultations.show', $consultation->id) }}"
                                            class="h-9 px-3.5 rounded-lg bg-primary/10 hover:bg-primary text-primary hover:text-white font-bold text-xs inline-flex items-center justify-center gap-1.5 transition-all">
                                            <span>Buka Workspace</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 px-6 text-center">
                                        <div class="w-12 h-12 rounded-2xl bg-[#FAF8F6] text-gray-300 flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-folder-open text-xl"></i>
                                        </div>
                                        <p class="text-sm font-bold text-gray-700">
                                            @if(request('search'))
                                                Tidak ditemukan konsultasi untuk "{{ request('search') }}"
                                            @else
                                                Belum ada konsultasi di kategori ini
                                            @endif
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            @if($hasActiveFilter)
                                                Coba ubah kata kunci atau klik Reset untuk melihat semua konsultasi.
                                            @else
                                                Permintaan konsultasi baru dari klien akan muncul di sini.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @include('partials.pagination', ['paginator' => $consultations, 'label' => 'konsultasi'])
            </div>
        </div>

        @include('partials.footer')
    </main>

    <script>
        (function () {
            const sidebar = document.getElementById("sidebar");
            const main = document.getElementById("main-content");
            window.toggleSidebar = function () {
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
                toggleBtn.addEventListener("click", function (e) {
                    e.stopImmediatePropagation();
                    window.toggleSidebar();
                }, true);
            }
            main?.addEventListener("click", function (e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar") && !e.target.closest("[onclick*=toggleSidebar]")) {
                    sidebar.classList.remove("sidebar-open");
                }
            });
        })();
    </script>
</body>

</html>

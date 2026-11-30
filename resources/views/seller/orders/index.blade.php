<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Daftar Pesanan</title>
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
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
        .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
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

    @php
        $statusTabs = [
            'all' => 'Semua',
            'pending' => 'Menunggu Bayar',
            'waiting_verification' => 'Verifikasi',
            'paid' => 'Dibayar',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('seller.partials.header', ['title' => 'Daftar Pesanan'])

        <div class="p-4 sm:p-6 lg:p-8 space-y-6 flex-1 max-w-7xl w-full">

            @if(session('success'))
                <div class="bg-green-50 text-green-700 px-4 py-3 rounded-xl text-xs font-semibold border border-green-200 flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-sm"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Page Heading -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Manajemen Pesanan</p>
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Pesanan</h2>
                    <p class="text-xs text-gray-500 mt-1">Kelola dan pantau seluruh pesanan pelanggan toko Anda.</p>
                </div>
                <span class="text-xs text-gray-500 font-medium">
                    Menampilkan <strong class="text-gray-800">{{ $orders->total() }}</strong> pesanan
                </span>
            </div>

            <!-- Unified Table Card (Underline Tabs + Search Row + 5-Col Modern Table + Pagination) -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

                <!-- Baris 1: Underline Tabs (Ringan, 1-Klik, Tanpa Kotak Sesek) -->
                <div class="px-6 border-b border-gray-100 flex items-center gap-5 overflow-x-auto whitespace-nowrap hide-scrollbar">
                    @foreach($statusTabs as $tabKey => $tabLabel)
                        @php
                            $isActiveTab = $currentStatus == $tabKey;
                            $tabCount = $statusCounts[$tabKey] ?? 0;
                        @endphp
                        <a href="{{ route('seller.orders', array_filter(['status' => $tabKey, 'search' => request('search')])) }}"
                            class="py-3.5 text-xs border-b-2 -mb-px transition-colors inline-flex items-center gap-1.5 {{ $isActiveTab ? 'border-primary text-primary font-bold' : 'border-transparent text-gray-500 hover:text-gray-900 font-medium' }}">
                            <span>{{ $tabLabel }}</span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-bold leading-none {{ $isActiveTab ? 'bg-[#FAF5EF] text-primary' : 'bg-gray-100 text-gray-500' }}">
                                {{ $tabCount }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <!-- Baris 2: Search Bar Lapang -->
                <div class="px-6 py-3.5 border-b border-gray-100">
                    <form action="{{ route('seller.orders') }}" method="GET" class="flex items-center gap-2.5">
                        @if($currentStatus !== 'all')
                            <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif
                        <div class="relative flex-1">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor pesanan #DEC atau nama pelanggan..."
                                class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-9 pr-9 text-xs font-medium text-gray-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                            @if(request('search'))
                                <a href="{{ route('seller.orders', ['status' => $currentStatus]) }}" aria-label="Hapus pencarian"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-red-500 transition-colors">
                                    <i class="fa-solid fa-xmark text-xs"></i>
                                </a>
                            @endif
                        </div>
                        <button type="submit" class="h-10 px-4 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-semibold transition-colors shrink-0">
                            Cari
                        </button>
                    </form>
                </div>

                <!-- Modern Precision Table (5 Kolom Seimbang) -->
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-left border-collapse min-w-[720px]">
                        <thead>
                            <tr class="bg-gray-50/80 border-b border-gray-100 text-[10px] font-semibold text-gray-500 uppercase tracking-wider">
                                <th class="pl-6 pr-4 py-3.5">Pesanan &amp; Produk</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Pelanggan</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Total</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Status</th>
                                <th class="pl-4 pr-6 py-3.5 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs">
                            @forelse($orders as $order)
                                @php
                                    $statusNormalized = strtolower(trim((string) $order->status));
                                    $badgeClass = match($statusNormalized) {
                                        'pending', 'waiting_verification' => 'bg-amber-50 text-amber-600 border-amber-200',
                                        'paid', 'shipped' => 'bg-blue-50 text-blue-600 border-blue-200',
                                        'completed', 'return approved', 'return_approved' => 'bg-green-50 text-green-600 border-green-200',
                                        'cancelled', 'return rejected', 'return_rejected' => 'bg-red-50 text-red-600 border-red-200',
                                        default => 'bg-gray-50 text-gray-600 border-gray-200',
                                    };
                                    $statusLabel = match($statusNormalized) {
                                        'pending' => 'MENUNGGU BAYAR',
                                        'waiting_verification' => 'VERIFIKASI',
                                        'paid' => 'DIBAYAR',
                                        'shipped' => 'DIKIRIM',
                                        'completed' => 'SELESAI',
                                        'cancelled' => 'DIBATALKAN',
                                        'return approved', 'return_approved' => 'RETUR DISETUJUI',
                                        'return rejected', 'return_rejected' => 'RETUR DITOLAK',
                                        default => strtoupper(str_replace('_', ' ', $order->status)),
                                    };
                                    $orderNumber = $order->return_code
                                        ? '#DEC-' . str_replace('RET-', '', $order->return_code) . '-RET'
                                        : '#DEC-' . $order->id;
                                    $firstItem = $order->orderItems->first();
                                    $firstProductName = $firstItem?->product?->name ?? 'Produk Furnitur';
                                    $firstProductImg = $firstItem?->product?->images?->first()?->img_url ?? 'https://via.placeholder.com/150';
                                    $extraProductsCount = max(0, $order->orderItems->count() - 1);
                                    $totalQty = $order->orderItems->sum('quantity');

                                    $neutralIconBtn = 'w-9 h-9 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 hover:bg-gray-100 hover:text-gray-800 inline-flex items-center justify-center transition-colors';
                                    $primaryIconBtn = 'w-9 h-9 rounded-lg border border-primary/20 bg-primary/10 text-primary hover:bg-primary hover:text-white inline-flex items-center justify-center transition-colors';
                                    $orangeIconBtn = 'w-9 h-9 rounded-lg border border-amber-200 bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white inline-flex items-center justify-center transition-colors';
                                    $tooltipClass = 'pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover/action:opacity-100 group-focus-within/action:opacity-100 z-20 shadow-sm';
                                @endphp
                                <tr class="hover:bg-[#FAF8F6]/70 transition-colors">
                                    <td class="pl-6 pr-4 py-4">
                                        <div class="flex items-center gap-3.5 min-w-0">
                                            <img src="{{ $firstProductImg }}" alt="{{ $firstProductName }}"
                                                class="w-11 h-11 rounded-lg object-cover border border-gray-100 shrink-0 bg-gray-50">
                                            <div class="min-w-0">
                                                <a href="{{ route('seller.orders.show', $order->id) }}"
                                                    class="font-bold text-primary hover:underline text-xs block leading-tight">
                                                    {{ $orderNumber }}
                                                </a>
                                                <p class="font-semibold text-gray-800 text-xs mt-0.5 truncate max-w-[280px]" title="{{ $firstProductName }}">
                                                    {{ $firstProductName }}@if($extraProductsCount > 0) <span class="text-gray-400 font-medium">+{{ $extraProductsCount }} lainnya</span>@endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-gray-800">{{ $order->customer->user->full_name ?? 'Pelanggan' }}</div>
                                        <div class="text-[11px] text-gray-400 font-medium mt-0.5">{{ $order->created_at->format('d M Y') }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="font-bold text-gray-900 tabular-nums">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                                        <div class="text-[11px] text-gray-400 font-medium mt-0.5 tabular-nums">{{ $totalQty }} item</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $badgeClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                    <td class="pl-4 pr-6 py-4 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center justify-center gap-1.5">
                                            @if($order->status == 'waiting_verification')
                                                <div class="relative group/action">
                                                    <a href="{{ route('seller.orders.show', $order->id) }}" class="{{ $orangeIconBtn }}" aria-label="Validasi Pembayaran" title="Validasi Pembayaran">
                                                        <i class="fa-solid fa-file-invoice-dollar text-xs"></i>
                                                    </a>
                                                    <span class="{{ $tooltipClass }}">Validasi Pembayaran</span>
                                                </div>
                                            @elseif($order->status == 'paid')
                                                <div class="relative group/action">
                                                    <button type="button" onclick="openStatusModal('{{ route('seller.orders.update-status', $order->id) }}')" class="{{ $primaryIconBtn }}" aria-label="Proses & Kirim" title="Proses & Kirim">
                                                        <i class="fa-solid fa-truck-fast text-xs"></i>
                                                    </button>
                                                    <span class="{{ $tooltipClass }}">Proses &amp; Kirim</span>
                                                </div>
                                            @elseif($order->status == 'shipped')
                                                <div class="relative group/action">
                                                    <button type="button" onclick="openStatusModal('{{ route('seller.orders.update-status', $order->id) }}')" class="{{ $primaryIconBtn }}" aria-label="Update Status" title="Update Status">
                                                        <i class="fa-solid fa-rotate text-xs"></i>
                                                    </button>
                                                    <span class="{{ $tooltipClass }}">Update Status</span>
                                                </div>
                                            @endif
                                            <div class="relative group/action">
                                                <a href="{{ route('seller.orders.show', $order->id) }}" class="{{ $neutralIconBtn }}" aria-label="Lihat Detail" title="Lihat Detail">
                                                    <i class="fa-solid fa-eye text-xs"></i>
                                                </a>
                                                <span class="{{ $tooltipClass }}">Lihat Detail</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="w-12 h-12 rounded-full bg-gray-50 text-gray-300 flex items-center justify-center mx-auto mb-3">
                                            <i class="fa-solid fa-bag-shopping text-lg"></i>
                                        </div>
                                        <p class="text-xs font-bold text-gray-700">Belum ada pesanan ditemukan</p>
                                        <p class="text-[11px] text-gray-400 mt-1">Pesanan pelanggan yang sesuai filter akan tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @include('partials.pagination', ['paginator' => $orders, 'label' => 'pesanan'])
            </div>
        </div>

        @include('partials.footer')
    </main>

    <!-- MODAL UPDATE STATUS -->
    <div id="statusModal" class="fixed inset-0 bg-black/50 z-[60] hidden items-center justify-center backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-sm rounded-xl p-6 space-y-5 shadow-2xl border border-gray-100">
            <div class="text-center space-y-2">
                <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center mx-auto text-lg">
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h3 class="text-base font-bold text-gray-900">Perbarui Status Pesanan</h3>
                <p class="text-xs text-gray-500">Ubah status pengiriman pesanan ke pelanggan.</p>
            </div>

            <form id="updateStatusForm" method="POST" action="">
                @csrf
                @method('PATCH')
                <div class="space-y-2">
                    <button type="submit" name="status" value="shipped"
                        class="w-full text-left p-3.5 rounded-xl border border-gray-200 hover:border-primary hover:bg-primary/5 transition-colors text-xs font-bold text-gray-700 flex items-center gap-2.5">
                        <i class="fa-solid fa-box text-primary"></i>
                        <span>Tandai Pesanan Dikirim</span>
                    </button>
                </div>
            </form>

            <button type="button" onclick="closeStatusModal()"
                class="w-full h-9 rounded-lg border border-gray-200 text-xs font-semibold text-gray-500 hover:text-gray-800 hover:border-gray-300 transition-colors">
                Batal
            </button>
        </div>
    </div>

    <script>
        function openStatusModal(url) {
            const form = document.getElementById('updateStatusForm');
            form.action = url;
            const modal = document.getElementById('statusModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeStatusModal() {
            const modal = document.getElementById('statusModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        window.addEventListener('click', function(event) {
            const modal = document.getElementById('statusModal');
            if (event.target === modal) closeStatusModal();
        });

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

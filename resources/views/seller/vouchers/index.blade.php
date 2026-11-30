<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Seller Portal - Voucher Management</title>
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

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .font-heading,
        .hero-banner-text {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        p,
        label,
        input,
        select,
        textarea,
        table,
        td,
        th {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        p {
            line-height: 1.6;
        }

        a.bg-primary,
        button.bg-primary,
        button[type="submit"]:not(.btn-plain),
        .cta-button,
        .btn-primary {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        .bg-primary {
            background-color: #B5733A;
        }

        .text-primary {
            color: #B5733A;
        }

        @media (max-width: 767px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            }

            #main-content {
                margin-left: 0 !important;
            }
        }

        @media (min-width: 768px) {
            #sidebar.sidebar-hidden {
                transform: translateX(-100%);
            }

            #main-content.main-expanded {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="text-gray-800 bg-[#F8F6F4]">

    @include('seller.partials.sidebar')

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('seller.partials.header', ['title' => 'Voucher Management'])

        <div class="p-6 sm:p-8 space-y-6 flex-1">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Promotions</div>
                    <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Voucher Management</h2>
                    <p class="text-xs text-gray-500 mt-1">Kelola kode promo dan diskon untuk pelanggan toko Anda.</p>
                </div>
                <a href="{{ route('seller.vouchers.create') }}"
                    class="h-10 px-4 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all inline-flex items-center justify-center gap-2 whitespace-nowrap shrink-0">
                    <i class="fa-solid fa-plus"></i>
                    <span>Create New Voucher</span>
                </a>
            </div>

            @if(session('success'))
                <div
                    class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-xl text-sm font-bold flex items-center">
                    <i class="fa-solid fa-circle-check mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

 <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
 <div class="px-6 py-5 border-b border-gray-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
 <div class="flex items-center gap-3 shrink-0">
 <h3 class="font-bold text-gray-900 text-lg whitespace-nowrap">Daftar Voucher</h3>
 <span class="inline-flex items-center justify-center px-2.5 py-1 bg-gray-50 text-gray-600 border border-gray-200 rounded-md text-[11px] font-semibold leading-none whitespace-nowrap shrink-0">
 {{ $vouchers->total() }} Voucher
 </span>
 </div>

                    <form action="{{ route('seller.vouchers.index') }}" method="GET"
                        class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
                        <div class="relative w-full sm:w-56">
                            <i
                                class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari kode atau nama..."
                                class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-9 pr-3 text-xs font-medium text-gray-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
                        </div>
                        <div class="relative w-full sm:w-auto shrink-0">
                            <i
                                class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <select name="status" onchange="this.form.submit()" aria-label="Filter Status Voucher"
                                class="w-full sm:w-auto h-10 appearance-none bg-white text-xs font-medium text-gray-600 border border-gray-200 rounded-lg pl-9 pr-9 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 cursor-pointer">
                                <option value="">Semua Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif
                                </option>
                                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>
                                    Terjadwal</option>
                                <option value="ended" {{ request('status') === 'ended' ? 'selected' : '' }}>Berakhir /
                                    Habis</option>
                            </select>
                            <i
                                class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                        </div>
                        <button type="submit"
                            class="h-10 px-4 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all whitespace-nowrap shrink-0">Cari</button>
                        @if(request()->filled('search') || request()->filled('status'))
                            <a href="{{ route('seller.vouchers.index') }}"
                                class="h-10 px-3 inline-flex items-center justify-center border border-gray-200 text-gray-600 hover:border-primary hover:text-primary rounded-lg text-xs font-semibold transition-all whitespace-nowrap shrink-0">Reset</a>
                        @endif
                    </form>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-auto text-left border-collapse min-w-[760px]">
                        <thead class="bg-gray-50/80 border-b border-gray-100">
                            <tr class="text-gray-500 font-semibold uppercase text-[10px] tracking-wider">
                                <th class="pl-6 pr-4 py-3.5 whitespace-nowrap">Kode</th>
                                <th class="px-4 py-3.5">Nama Voucher</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Diskon</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Periode</th>
                                <th class="px-4 py-3.5 whitespace-nowrap">Kuota</th>
                                <th class="pl-4 pr-6 py-3.5 text-center whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($vouchers as $voucher)
                                <tr class="hover:bg-gray-50/50 transition-all">
                                    <td class="pl-6 pr-4 py-4 whitespace-nowrap">
                                        <span
                                            class="inline-flex items-center justify-center px-2 py-0.5 bg-amber-50 text-amber-600 text-[9px] font-bold rounded-md border border-amber-200 uppercase tracking-wider leading-tight whitespace-nowrap">
                                            {{ $voucher->code }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="text-xs font-bold text-gray-800">{{ $voucher->name }}</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-xs font-bold text-gray-900 tabular-nums">
                                                @if($voucher->discount_type == 'percentage')
                                                    {{ rtrim(rtrim(number_format((float) $voucher->discount_value, 2, '.', ''), '0'), '.') }}%
                                                    OFF
                                                @else
                                                    Rp {{ number_format($voucher->discount_value, 0, ',', '.') }} OFF
                                                @endif
                                            </span>
                                            <span class="text-[11px] text-gray-400 font-medium mt-0.5">Min. Rp
                                                {{ number_format($voucher->min_purchase, 0, ',', '.') }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span
                                                class="text-xs font-semibold text-gray-700">{{ date('d M Y', strtotime($voucher->start_date)) }}</span>
                                            <span class="text-[11px] text-gray-400 font-medium mt-0.5">s/d
                                                {{ date('d M Y', strtotime($voucher->end_date)) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="text-xs font-semibold text-gray-700 tabular-nums">{{ $voucher->quota }}
                                            tersisa</span>
                                    </td>
                                    <td class="pl-4 pr-6 py-4 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center space-x-2">
                                            <div class="relative group/action">
                                                <a href="{{ route('seller.vouchers.edit', $voucher->id) }}"
                                                    class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 inline-flex items-center justify-center transition-all"
                                                    aria-label="Edit Voucher" title="Edit Voucher">
                                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                </a>
                                                <span
                                                    class="pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover/action:opacity-100 group-focus-within/action:opacity-100 z-20 shadow-sm">Edit
                                                    Voucher</span>
                                            </div>
                                            <form action="{{ route('seller.vouchers.delete', $voucher->id) }}" method="POST"
                                                onsubmit="return confirm('Hapus voucher ini?')"
                                                class="relative group/action inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 inline-flex items-center justify-center transition-all"
                                                    aria-label="Hapus Voucher" title="Hapus Voucher">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                                <span
                                                    class="pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover/action:opacity-100 group-focus-within/action:opacity-100 z-20 shadow-sm">Hapus
                                                    Voucher</span>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center">
                                        <p class="text-sm font-semibold text-gray-500">
                                            @if(request()->filled('search') || request()->filled('status'))
                                                Voucher tidak ditemukan untuk filter atau pencarian ini.
                                            @else
                                                Belum ada voucher yang dibuat.
                                            @endif
                                        </p>
                                        @if(request()->filled('search') || request()->filled('status'))
                                            <a href="{{ route('seller.vouchers.index') }}"
                                                class="inline-block mt-2 text-xs font-semibold text-primary hover:underline">Reset
                                                filter &amp; pencarian</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @include('partials.pagination', ['paginator' => $vouchers, 'label' => 'voucher'])
            </div>
        </div>
    </main>


    <script>
            (function () {
                const toggleBtn = document.getElementById("toggle-sidebar");
                const sidebar = document.getElementById("sidebar");
                const main = document.getElementById("main-content");
                if (toggleBtn && !toggleBtn.dataset.sellerSidebarBound) {
                    toggleBtn.dataset.sellerSidebarBound = "1";
                    toggleBtn.addEventListener("click", function (e) {
                        e.stopImmediatePropagation();
                        if (window.innerWidth < 768) {
                            sidebar?.classList.toggle("sidebar-open");
                        } else {
                            sidebar?.classList.toggle("sidebar-hidden");
                            main?.classList.toggle("main-expanded");
                        }
                    }, true);
                }
                main?.addEventListener("click", function (e) {
                    if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar")) {
                        sidebar.classList.remove("sidebar-open");
                    }
                });
            })();
    </script>
</body>

</html>
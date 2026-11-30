<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Detail Komplain</title>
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
        $customerName = $return->order->customer->user->full_name ?? 'Pelanggan';
        $customerInitials = collect(explode(' ', trim($customerName)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'PL';
        $customerPhone = $return->order->customer->phone ?? 'Nomor telepon belum tersedia';
        $memberSince = $return->order->customer->user->created_at?->locale('id')->translatedFormat('F Y') ?? '-';
        $requestedDate = \Carbon\Carbon::parse($return->return_date)->locale('id')->translatedFormat('d F Y');
        $orderDate = $return->order->created_at?->locale('id')->translatedFormat('d M Y') ?? '-';

        $returnBadge = match($return->status) {
            'pending' => ['label' => 'MENUNGGU', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
            'approved' => ['label' => 'DISETUJUI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
            'rejected' => ['label' => 'DITOLAK', 'class' => 'bg-red-50 text-red-600 border-red-200'],
            default => ['label' => strtoupper($return->status), 'class' => 'bg-gray-50 text-gray-600 border-gray-200'],
        };

        $orderStatusRaw = $return->order->status ?? '';
        $orderBadge = match($orderStatusRaw) {
            'completed' => ['label' => 'SELESAI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
            'shipped', 'paid' => ['label' => strtoupper($orderStatusRaw === 'shipped' ? 'DIKIRIM' : 'DIBAYAR'), 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
            'cancelled' => ['label' => 'DIBATALKAN', 'class' => 'bg-red-50 text-red-600 border-red-200'],
            'return_approved' => ['label' => 'RETUR DISETUJUI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
            'return_rejected' => ['label' => 'RETUR DITOLAK', 'class' => 'bg-red-50 text-red-600 border-red-200'],
            default => ['label' => strtoupper(str_replace('_', ' ', $orderStatusRaw ?: 'PROSES')), 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
        };

        $returnTypeLabel = $return->return_type == 'refund' ? 'PENGEMBALIAN DANA' : 'GANTI BARANG BARU';
        $productImages = $return->order->orderItems->first()?->product?->images ?? collect();
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">

        @include('seller.partials.header', ['title' => 'Detail Komplain'])

        <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

            <!-- Header Bar -->
            <div class="flex items-center gap-3.5">
                <a href="{{ route('seller.complaint.index') }}" aria-label="Kembali ke Daftar Komplain" title="Kembali ke Daftar Komplain"
                    class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-all shrink-0 shadow-sm">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Komplain Pelanggan</p>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold tracking-tight text-gray-900 leading-tight">Komplain Pesanan #DEC-{{ $return->order_id }}</h2>
                        <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $returnBadge['class'] }}">
                            {{ $returnBadge['label'] }}
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Diajukan pada <span class="font-semibold text-gray-700">{{ $requestedDate }}</span>
                    </p>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI (DETAIL UTAMA) -->
                <div class="col-span-12 lg:col-span-8 space-y-6">

                    <!-- Card 1: Detail Pelanggan & Informasi Pesanan -->
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-gray-100">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-[#FAF1E8] border border-primary/15 text-primary font-bold text-sm flex items-center justify-center shrink-0">
                                    {{ $customerInitials }}
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pelanggan</p>
                                    <h3 class="text-base font-bold text-gray-900 leading-tight">{{ $customerName }}</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">{{ $customerPhone }}</p>
                                </div>
                            </div>
                            <div class="sm:text-right">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Bergabung Sejak</p>
                                <p class="text-xs font-bold text-gray-700 mt-0.5">{{ $memberSince }}</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Informasi Pesanan</p>
                            <div class="overflow-x-auto border border-gray-100 rounded-xl">
                                <table class="w-full text-left text-xs">
                                    <thead>
                                        <tr class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase text-[10px] tracking-wider">
                                            <th class="px-4 py-3 w-[22%] whitespace-nowrap">ID Pesanan</th>
                                            <th class="px-4 py-3 w-[24%] whitespace-nowrap">Tanggal</th>
                                            <th class="px-4 py-3 w-[28%] whitespace-nowrap">Status Pesanan</th>
                                            <th class="px-4 py-3 w-[26%] text-right whitespace-nowrap">Total Pembayaran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="px-4 py-3.5 font-bold text-gray-900 whitespace-nowrap">#DEC-{{ $return->order->id }}</td>
                                            <td class="px-4 py-3.5 text-gray-500 whitespace-nowrap">{{ $orderDate }}</td>
                                            <td class="px-4 py-3.5 whitespace-nowrap">
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $orderBadge['class'] }}">
                                                    {{ $orderBadge['label'] }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3.5 text-right font-bold text-gray-900 tabular-nums whitespace-nowrap">
                                                Rp {{ number_format($return->order->total_price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Alasan Komplain -->
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Ringkasan Masalah</p>
                                <h3 class="text-base font-bold text-gray-900 mt-0.5">Alasan Pengajuan Komplain</h3>
                            </div>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap bg-amber-50 text-primary border-amber-200">
                                {{ $returnTypeLabel }}
                            </span>
                        </div>

                        <div class="bg-[#FAF8F6] border-l-4 border-primary rounded-r-xl px-5 py-4">
                            <p class="text-sm font-medium text-gray-700 leading-relaxed">
                                "{{ $return->reason }}"
                            </p>
                        </div>

                        @if($return->return_type == 'refund')
                            <div class="p-4 bg-gray-50 rounded-xl border border-gray-100 space-y-1">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Rekening Tujuan Pengembalian Dana</p>
                                <p class="text-sm font-bold text-gray-900">{{ $return->bank_account_number }}</p>
                                <p class="text-[11px] text-gray-500">Catatan: Pengembalian dana diproses manual oleh toko ke nomor rekening di atas.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Card 3: Bukti Pelanggan & Foto Produk Asli -->
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-6">
                        <div class="space-y-4">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Lampiran</p>
                                <h3 class="text-base font-bold text-gray-900 mt-0.5">Bukti dari Pelanggan</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Bukti Video -->
                                <div class="space-y-1.5">
                                    <p class="text-[11px] font-semibold text-gray-600">Bukti Video</p>
                                    @if($return->video_proof)
                                        <div class="aspect-video rounded-xl overflow-hidden border border-gray-200 bg-black">
                                            <video controls class="w-full h-full">
                                                <source src="{{ asset('storage/' . $return->video_proof) }}" type="video/mp4">
                                                Browser Anda tidak mendukung pemutaran video.
                                            </video>
                                        </div>
                                    @else
                                        <div class="h-44 rounded-xl border border-dashed border-gray-200 bg-gray-50/70 flex flex-col items-center justify-center text-center px-4">
                                            <div class="w-10 h-10 rounded-full bg-white border border-gray-100 flex items-center justify-center text-gray-300 mb-2">
                                                <i class="fa-solid fa-video-slash text-sm"></i>
                                            </div>
                                            <p class="text-xs font-semibold text-gray-500">Tidak ada bukti video</p>
                                            <p class="text-[11px] text-gray-400 mt-0.5">Pelanggan tidak melampirkan video.</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Bukti Foto -->
                                <div class="space-y-1.5">
                                    <p class="text-[11px] font-semibold text-gray-600">Bukti Foto</p>
                                    @if($return->photo_proof)
                                        <div class="aspect-video rounded-xl overflow-hidden border border-gray-200 bg-gray-50">
                                            <a href="{{ asset('storage/' . $return->photo_proof) }}" target="_blank" class="block w-full h-full">
                                                <img src="{{ asset('storage/' . $return->photo_proof) }}" alt="Bukti Foto Komplain" class="w-full h-full object-cover hover:scale-105 transition-transform">
                                            </a>
                                        </div>
                                    @else
                                        <div class="h-44 rounded-xl border border-dashed border-gray-200 bg-gray-50/70 flex flex-col items-center justify-center text-center px-4">
                                            <div class="w-10 h-10 rounded-full bg-white border border-gray-100 flex items-center justify-center text-gray-300 mb-2">
                                                <i class="fa-regular fa-image text-sm"></i>
                                            </div>
                                            <p class="text-xs font-semibold text-gray-500">Tidak ada bukti foto</p>
                                            <p class="text-[11px] text-gray-400 mt-0.5">Pelanggan tidak melampirkan foto.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-gray-100 space-y-3">
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Foto Produk Asli</p>
                            @if($productImages->isNotEmpty())
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    @foreach($productImages as $img)
                                        <div class="aspect-square rounded-xl overflow-hidden border border-gray-100 bg-gray-50">
                                            <img src="{{ $img->img_url }}" alt="Foto Produk" class="w-full h-full object-cover">
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="py-6 text-center text-xs text-gray-400 font-medium border border-dashed border-gray-200 rounded-xl bg-gray-50/50">
                                    Foto produk asli tidak tersedia.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN (RINGKASAN & TINDAKAN STICKY) -->
                <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Penanganan Komplain</p>
                            <h3 class="text-base font-bold text-gray-900 mt-0.5">Ringkasan &amp; Tindakan</h3>
                        </div>

                        <div class="divide-y divide-gray-100 text-xs border-y border-gray-100">
                            <div class="py-3 flex items-center justify-between gap-2">
                                <span class="text-gray-500">Status Komplain</span>
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $returnBadge['class'] }}">
                                    {{ $returnBadge['label'] }}
                                </span>
                            </div>
                            <div class="py-3 flex items-center justify-between gap-2">
                                <span class="text-gray-500">Jenis Pengajuan</span>
                                <span class="font-bold text-gray-800">{{ $return->return_type == 'refund' ? 'Pengembalian Dana' : 'Ganti Barang Baru' }}</span>
                            </div>
                            <div class="py-3 flex items-center justify-between gap-2">
                                <span class="text-gray-500">Tanggal Diajukan</span>
                                <span class="font-semibold text-gray-800">{{ $requestedDate }}</span>
                            </div>
                            <div class="py-3 flex items-center justify-between gap-2">
                                <span class="text-gray-500">Nomor Pesanan</span>
                                <span class="font-bold text-gray-900">#DEC-{{ $return->order_id }}</span>
                            </div>
                        </div>

                        @if($return->status == 'pending')
                            <div class="space-y-2.5 pt-1">
                                <form action="{{ route('seller.returns.approve', $return->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-bold inline-flex items-center justify-center gap-2 transition-all">
                                        <i class="fa-solid fa-circle-check"></i>
                                        <span>Setujui Komplain</span>
                                    </button>
                                </form>
                                <form action="{{ route('seller.returns.reject', $return->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full h-10 bg-white border border-red-200 text-red-600 hover:bg-red-50 rounded-lg text-xs font-bold inline-flex items-center justify-center gap-2 transition-all">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        <span>Tolak Pengajuan</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="p-3.5 rounded-xl border text-xs flex items-start gap-2.5 {{ $return->status == 'approved' ? 'bg-green-50/70 border-green-100 text-green-700' : 'bg-red-50/70 border-red-100 text-red-700' }}">
                                <i class="fa-solid {{ $return->status == 'approved' ? 'fa-circle-check' : 'fa-circle-xmark' }} mt-0.5"></i>
                                <p class="leading-relaxed font-medium">
                                    {{ $return->status == 'approved' ? 'Komplain ini telah disetujui dan tercatat di arsip toko.' : 'Pengajuan komplain ini telah ditolak dan tercatat di arsip toko.' }}
                                </p>
                            </div>
                        @endif

                        <a href="{{ route('seller.chats') }}" class="w-full h-10 border border-gray-200 hover:border-primary hover:text-primary text-gray-700 rounded-lg text-xs font-semibold inline-flex items-center justify-center gap-2 transition-all">
                            <i class="fa-regular fa-comments"></i>
                            <span>Hubungi Pelanggan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.footer')
    </main>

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

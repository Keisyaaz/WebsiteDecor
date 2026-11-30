<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Designer - Negosiasi & Persetujuan Sampel B2B</title>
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

        .border-primary {
            border-color: #B5733A;
        }

        .active-link {
            background-color: rgba(181, 115, 58, 0.1);
            color: #B5733A;
            border-right: 4px solid #B5733A;
        }

        .sidebar-transition {
            transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out;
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

            #sidebar.sidebar-hidden,
            #sidebar.sidebar-closed {
                transform: translateX(-100%);
            }

            #main-content.main-expanded,
            #main-content.main-full {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="text-gray-800 bg-[#F8F6F4]">

    @include('designer.partials.sidebar')

    <!-- Main Content -->
    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        <!-- Topbar Header -->
        <header
            class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm text-white">
            <div class="flex items-center space-x-3 sm:space-x-4">
                <button id="toggle-sidebar" class="text-white hover:text-gray-200 focus:outline-none">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div class="flex items-center space-x-2 text-xs">
                    <a href="{{ b2b_route('designer.b2b.katalog') }}"
                        class="text-white/80 hover:text-white hidden sm:inline">Mitra Produksi</a>
                    <span class="text-white/50 hidden sm:inline">/</span>
                    @if($rfq->latestQuotation)
                        <a href="{{ b2b_route('designer.b2b.quotation', $rfq->latestQuotation) }}"
                            class="text-white/80 hover:text-white hidden sm:inline">Surat Penawaran</a>
                        <span class="text-white/50 hidden sm:inline">/</span>
                    @endif
                    <span class="font-bold text-white">Diskusi Proyek</span>
                </div>
            </div>

            <div class="flex items-center space-x-3 sm:space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-xs font-bold leading-none">{{ auth()->user()->full_name ?? 'Designer' }}</p>
                    <p class="text-[10px] text-white/80 mt-1">Interior Designer &bull;
                        {{ auth()->user()->designer->city ?? 'Indonesia' }}
                    </p>
                </div>
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->full_name ?? 'Designer') }}&background=FAF1E8&color=B5733A"
                    class="w-8 h-8 rounded-full border border-white/20">
            </div>
        </header>

        <!-- Body Container -->
        @php
            $seller = $rfq->seller;
            $quotation = $rfq->latestQuotation;
            $order = $rfq->order;
            $sampleLabels = [
                'NOT_REQUESTED' => ['label' => 'Sampel Belum Diajukan', 'class' => 'bg-gray-100 text-gray-700'],
                'REQUESTED' => ['label' => 'Sampel Diajukan', 'class' => 'bg-amber-100 text-amber-800'],
                'PREPARING' => ['label' => 'Sampel Sedang Disiapkan', 'class' => 'bg-blue-100 text-blue-800'],
                'SENT_BY_COURIER' => ['label' => 'Sampel Dalam Pengiriman', 'class' => 'bg-indigo-100 text-indigo-800'],
                'APPROVED_BY_DESIGNER' => ['label' => 'Sampel Disetujui (ACC)', 'class' => 'bg-emerald-100 text-emerald-800'],
            ];
            $sample = $sampleLabels[$rfq->sample_status] ?? ['label' => $rfq->sample_status, 'class' => 'bg-gray-100 text-gray-700'];
         @endphp

        <div class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold">
                    <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <!-- Header Bar -->
            <div
                class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="text-[11px] bg-primary/10 text-primary font-bold px-2.5 py-0.5 rounded-md">{{ $rfq->rfq_number }}</span>
                        @if($quotation)
                            <span class="text-xs font-semibold text-gray-500">Nilai Proyek: <b class="text-gray-800">Rp
                                    {{ number_format((float) $quotation->total_price, 0, ',', '.') }}</b></span>
                        @else
                            <span class="text-xs font-medium text-gray-400">Menunggu Surat Penawaran Mitra</span>
                        @endif
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 tracking-tight">{{ $rfq->project_name }}</h2>
                    <p class="text-xs text-gray-500">
                        Mitra Workshop: <span class="font-semibold text-gray-700">{{ $seller->store_name }}</span>
                        @if($rfq->wood_type && $rfq->wood_type !== 'Sesuai Berkas / Spesifikasi')
                            &bull; {{ $rfq->wood_type }}
                        @endif
                    </p>
                </div>

                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 sm:gap-3">
                    @if($quotation)
                        <a href="{{ b2b_route('designer.b2b.quotation', $quotation) }}"
                            class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-bold text-gray-700 hover:border-primary hover:text-primary transition-all inline-flex items-center">
                            <i class="fa-solid fa-file-invoice mr-2"></i> Lihat Surat Penawaran
                        </a>
                    @endif
                    @if($order)
                        <a href="{{ b2b_route('designer.b2b.milestone', $order) }}"
                            class="h-10 bg-primary hover:bg-[#8C4E1E] text-white px-5 rounded-xl font-bold text-xs transition-all shadow-sm inline-flex items-center">
                            Progres Produksi <i class="fa-solid fa-arrow-right ml-2"></i>
                        </a>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-stretch">
                <!-- Sisi Kiri: Ringkasan Proyek & Status Pembayaran -->
                <div class="xl:col-span-4 flex flex-col">
                    <div
                        class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm space-y-4 flex-1 flex flex-col">
                        <h3
                            class="text-xs font-bold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-2.5 flex items-center">
                            <i class="fa-solid fa-clipboard-list text-primary mr-2"></i> Ringkasan Proyek
                        </h3>

                        <div class="bg-[#FAF8F6] rounded-xl p-4 border border-gray-100 flex items-center gap-3">
                            <img src="{{ $seller->store_image_url }}"
                                class="w-10 h-10 rounded-xl object-cover border border-gray-200 shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-gray-900 truncate">{{ $seller->store_name }}</p>
                                <p class="text-[11px] text-gray-500 truncate">{{ $seller->city ?: 'Indonesia' }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-3.5 space-y-2.5 text-xs border border-gray-100">
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-400">Estimasi Anggaran</span>
                                <span class="font-bold text-gray-900">Rp
                                    {{ number_format((float) $rfq->budget_ceiling, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-400">Target Selesai</span>
                                <span
                                    class="font-semibold text-gray-800">{{ $rfq->deadline?->format('d M Y') ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-400">Alamat Kirim</span>
                                <span
                                    class="font-semibold text-gray-800 text-right">{{ $rfq->delivery_address ?: '-' }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-400">Penawaran Harga</span>
                                <span
                                    class="font-semibold text-primary">{{ $quotation ? $quotation->quotation_number : 'Belum dikirim' }}</span>
                            </div>
                        </div>

                        <!-- Status Pembayaran DP Box -->
                        <div
                            class="mt-auto p-4 {{ $order && $order->payment_status !== 'UNPAID' ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }} rounded-xl border space-y-1.5">
                            <div
                                class="flex items-center space-x-2 {{ $order && $order->payment_status !== 'UNPAID' ? 'text-emerald-800' : 'text-amber-800' }} font-bold text-xs">
                                <i
                                    class="fa-solid {{ $order && $order->payment_status !== 'UNPAID' ? 'fa-circle-check' : 'fa-circle-info' }} text-sm"></i>
                                <span>{{ $order && $order->payment_status !== 'UNPAID' ? 'DP Tahap 1 Sudah Dibayar' : 'Menunggu Pembayaran DP' }}</span>
                            </div>
                            <p
                                class="text-[11px] leading-relaxed {{ $order && $order->payment_status !== 'UNPAID' ? 'text-emerald-900' : 'text-amber-900' }}">
                                @if($order && $order->payment_status !== 'UNPAID')
                                    Dana DP sebesar <b>Rp
                                        {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}</b> telah ditahan
                                    aman oleh sistem Decor.
                                @else
                                    Setujui surat penawaran dan lakukan pembayaran DP agar produksi dapat dimulai oleh mitra
                                    workshop.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Live Thread Chat Diskusi Spesifikasi Teknis -->
                <div
                    class="xl:col-span-8 flex flex-col bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden h-[540px] sm:h-[620px] lg:h-[680px]">
                    <!-- Chat Header -->
                    <div
                        class="p-3 sm:p-4 px-4 sm:px-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                        <div class="flex items-center space-x-3">
                            <img src="{{ $seller->store_image_url }}"
                                class="w-8 h-8 sm:w-10 sm:h-10 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-xs text-gray-900">{{ $seller->store_name }}</h4>
                                <p class="text-[10px] text-gray-500 font-bold">{{ $seller->city ?: 'Indonesia' }}</p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] bg-primary/10 text-primary font-bold px-3 py-1 rounded-full whitespace-nowrap">{{ $rfq->rfq_number }}</span>
                    </div>

                    <!-- Chat Messages List -->
                    <div class="flex-1 p-3 sm:p-6 overflow-y-auto space-y-4 text-xs">
                        @forelse($rfq->negotiations as $chat)
                            @if(str_starts_with($chat->message, '[Sistem]'))
                                <div class="flex justify-center">
                                    <div
                                        class="bg-amber-50 border border-amber-200/80 text-amber-800 px-4 py-2 rounded-xl text-[11px] font-medium text-center max-w-lg">
                                        <i class="fa-solid fa-circle-info mr-1.5 text-amber-600"></i>
                                        {{ trim(str_replace('[Sistem]', '', $chat->message)) }}
                                        <span
                                            class="block text-[9px] text-amber-600/80 mt-0.5">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            @elseif($chat->sender_id === auth()->id())
                                <div
                                    class="flex items-start space-x-2 sm:space-x-3 max-w-[88%] sm:max-w-xl ml-auto flex-row-reverse space-x-reverse">
                                    <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name=Me' }}"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-primary/20">
                                    <div class="bg-primary text-white p-3 sm:p-4 rounded-xl rounded-tr-none space-y-1">
                                        <p class="font-bold text-[11px] text-white">{{ $chat->sender->full_name ?? 'Anda' }}
                                            (Anda)</p>
                                        <p class="text-white/95 whitespace-pre-line text-xs">{{ $chat->message }}</p>
                                        @if($chat->attachment_url)
                                            <a href="{{ asset('storage/' . $chat->attachment_url) }}" target="_blank"
                                                class="text-[10px] underline text-white/90 block">Lihat lampiran</a>
                                        @endif
                                        <span
                                            class="text-[9px] text-white/70 block text-right">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="flex items-start space-x-2 sm:space-x-3 max-w-[88%] sm:max-w-xl">
                                    <img src="{{ $seller->store_image_url }}"
                                        class="w-7 h-7 sm:w-8 sm:h-8 rounded-full object-cover">
                                    <div class="bg-gray-100 p-3 sm:p-4 rounded-xl rounded-tl-none space-y-1">
                                        <p class="font-bold text-[11px] text-gray-900">
                                            {{ $chat->sender->full_name ?? $seller->store_name }} (Seller)
                                        </p>
                                        <p class="text-gray-700 whitespace-pre-line text-xs">{{ $chat->message }}</p>
                                        @if($chat->attachment_url)
                                            <a href="{{ asset('storage/' . $chat->attachment_url) }}" target="_blank"
                                                class="text-[10px] underline text-primary block">Lihat lampiran</a>
                                        @endif
                                        <span
                                            class="text-[9px] text-gray-400 block text-right">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="h-full flex items-center justify-center py-8">
                                <div
                                    class="bg-[#FAF8F6] border border-gray-100 rounded-2xl p-6 sm:p-8 max-w-md w-full text-center space-y-3">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto">
                                        <i class="fa-solid fa-comments text-2xl"></i>
                                    </div>
                                    <h4 class="text-sm font-bold text-gray-900">Mulai Diskusi dengan Mitra</h4>
                                    <p class="text-xs text-gray-500 leading-relaxed">
                                        Kirim catatan teknis, permintaan revisi material, atau lampirkan file referensi
                                        untuk dibahas bersama <span
                                            class="font-semibold text-gray-700">{{ $seller->store_name }}</span>.
                                    </p>
                                    <div class="pt-2 flex flex-wrap justify-center gap-2 text-[11px] text-gray-500">
                                        <span class="bg-white border border-gray-200 px-2.5 py-1 rounded-lg">1. Diskusi
                                            Detail</span>
                                        <span class="bg-white border border-gray-200 px-2.5 py-1 rounded-lg">2. Terima
                                            Penawaran</span>
                                        <span class="bg-white border border-gray-200 px-2.5 py-1 rounded-lg">3. Bayar
                                            DP</span>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Chat Input -->
                    <form method="POST" action="{{ b2b_route('designer.b2b.negosiasi.message', $rfq) }}"
                        enctype="multipart/form-data" class="p-3 sm:p-4 border-t border-gray-100 bg-white space-y-2">
                        @csrf
                        <div id="negosiasi-file-preview"
                            class="hidden items-center justify-between bg-primary/5 border border-primary/20 text-primary px-3 py-1.5 rounded-lg text-[11px] font-semibold">
                            <span class="truncate flex items-center gap-1.5"><i class="fa-solid fa-paperclip"></i> <span
                                    id="negosiasi-file-name"></span></span>
                            <button type="button" onclick="clearNegosiasiFile()"
                                class="text-gray-400 hover:text-red-500 ml-2"><i class="fa-solid fa-xmark"></i></button>
                        </div>
                        <div
                            class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-1.5 focus-within:bg-white focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-all">
                            <label for="negosiasi-attachment"
                                class="w-9 h-9 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-gray-100 rounded-lg cursor-pointer transition-colors shrink-0"
                                title="Lampirkan gambar atau dokumen">
                                <i class="fa-solid fa-paperclip"></i>
                            </label>
                            <input type="file" id="negosiasi-attachment" name="attachment"
                                accept=".jpg,.jpeg,.png,.pdf,.dwg,.dxf" class="hidden"
                                onchange="showNegosiasiFile(this)">
                            <input type="text" name="message" required
                                placeholder="Tulis pesan atau instruksi untuk mitra workshop..."
                                class="flex-1 bg-transparent border-none outline-none text-xs font-medium text-gray-800 placeholder:text-gray-400 h-9 px-1">
                            <button type="submit"
                                class="h-9 bg-primary hover:bg-[#8C4E1E] text-white px-4 sm:px-5 rounded-lg font-semibold text-xs transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0">
                                <span class="hidden sm:inline">Kirim</span> <i
                                    class="fa-solid fa-paper-plane text-[10px]"></i>
                            </button>
                        </div>
                    </form>
                    <script>
                        function showNegosiasiFile(input) {
                            const preview = document.getElementById('negosiasi-file-preview');
                            const nameEl = document.getElementById('negosiasi-file-name');
                            if (input.files && input.files[0]) {
                                nameEl.textContent = input.files[0].name;
                                preview.classList.remove('hidden');
                                preview.classList.add('flex');
                            }
                        }
                        function clearNegosiasiFile() {
                            const input = document.getElementById('negosiasi-attachment');
                            const preview = document.getElementById('negosiasi-file-preview');
                            input.value = '';
                            preview.classList.add('hidden');
                            preview.classList.remove('flex');
                        }
                    </script>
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

 <!-- Chat Input -->
 <form method="POST" action="{{ b2b_route('designer.b2b.negosiasi.message', $rfq) }}" enctype="multipart/form-data" class="p-3 sm:p-4 border-t border-gray-100 bg-white space-y-2">
 @csrf
 <div id="negosiasi-file-preview" class="hidden items-center justify-between bg-primary/5 border border-primary/20 text-primary px-3 py-1.5 rounded-lg text-[11px] font-semibold">
 <span class="truncate flex items-center gap-1.5"><i class="fa-solid fa-paperclip"></i> <span id="negosiasi-file-name"></span></span>
 <button type="button" onclick="clearNegosiasiFile()" class="text-gray-400 hover:text-red-500 ml-2"><i class="fa-solid fa-xmark"></i></button>
 </div>
 <div class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-1.5 focus-within:bg-white focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-all">
 <label for="negosiasi-attachment" class="w-9 h-9 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-gray-100 rounded-lg cursor-pointer transition-colors shrink-0" title="Lampirkan gambar atau dokumen">
 <i class="fa-solid fa-paperclip"></i>
 </label>
 <input type="file" id="negosiasi-attachment" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.dwg,.dxf" class="hidden" onchange="showNegosiasiFile(this)">
 <input type="text" name="message" required placeholder="Tulis pesan atau instruksi untuk mitra workshop..." class="flex-1 bg-transparent border-none outline-none text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 h-9 px-1">
 <button type="submit" class="h-9 bg-primary hover:bg-[#8C4E1E] text-white px-4 sm:px-5 rounded-lg font-semibold text-xs transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0">
 <span class="hidden sm:inline">Kirim</span> <i class="fa-solid fa-paper-plane text-[10px]"></i>
 </button>
 </div>
 </form>
 <script>
 function showNegosiasiFile(input) {
 const preview = document.getElementById('negosiasi-file-preview');
 const nameEl = document.getElementById('negosiasi-file-name');
 if (input.files && input.files[0]) {
 nameEl.textContent = input.files[0].name;
 preview.classList.remove('hidden');
 preview.classList.add('flex');
 }
 }
 function clearNegosiasiFile() {
 const input = document.getElementById('negosiasi-attachment');
 const preview = document.getElementById('negosiasi-file-preview');
 input.value = '';
 preview.classList.add('hidden');
 preview.classList.remove('flex');
 }
 </script>
 </div>
 </div>
 </div>
 </main>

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
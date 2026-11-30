<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Designer - Ruang Konsultasi</title>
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
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Fancybox.bind('[data-fancybox]', {});
        });
    </script>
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
        .custom-scroll::-webkit-scrollbar { width: 5px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 9999px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #D1D5DB; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('designer.partials.sidebar')

    @php
        $status = $consultation->status;
        $consultationCode = 'DEC-' . str_pad($consultation->id, 5, '0', STR_PAD_LEFT);
        $isChat = $consultation->consultation_type === 'chat_consultation';
        $clientName = $consultation->customer->user->full_name ?? 'Klien';
        $clientInitials = collect(explode(' ', trim($clientName)))->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'KL';

        $statusMeta = [
            0 => ['label' => 'MENUNGGU BRIEF', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            1 => ['label' => 'SEDANG DIKERJAKAN', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
            2 => ['label' => 'DITINJAU KLIEN', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
            3 => ['label' => 'PERLU REVISI', 'class' => 'bg-red-50 text-red-700 border-red-200'],
            4 => ['label' => 'SELESAI', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            5 => ['label' => 'MENUNGGU PERSETUJUAN', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            6 => ['label' => 'DITOLAK', 'class' => 'bg-red-50 text-red-700 border-red-200'],
            7 => ['label' => 'MENUNGGU PEMBAYARAN', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
            8 => ['label' => 'PENAWARAN TERKIRIM', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
            9 => ['label' => 'MENUNGGU PELUNASAN', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
        ];
        $currentBadge = $consultation->is_chat_expired
            ? ['label' => 'SESI BERAKHIR', 'class' => 'bg-gray-100 text-gray-600 border-gray-200']
            : ($consultation->is_chat_paused && $isChat
                ? ['label' => 'CHAT DIJEDA', 'class' => 'bg-amber-50 text-amber-700 border-amber-200']
                : ($statusMeta[$status] ?? ['label' => 'AKTIF', 'class' => 'bg-gray-50 text-gray-600 border-gray-200']));

        $isChatLocked = $status == 4 || $consultation->is_chat_expired || $consultation->is_chat_paused || in_array($status, [0, 5, 6, 7]);
        $canSendRab = !$isChat && in_array($status, [1, 3]);
        $maxRevisions = 3;
        $usedRevisions = $consultation->quotes->where('status', 'revision')->count();
        $latestRevisionQuote = $consultation->quotes->where('status', 'revision')->first();
        $latestQuoteAny = $consultation->quotes->first();
        $isRevisionMode = !$isChat && ($status == 3);
        $hasExistingRab = $latestQuoteAny && !empty($latestQuoteAny->items);

        $lockReason = match (true) {
            ($status == 4 || $consultation->is_chat_expired) && $isChat => 'Sesi konsultasi chat telah berakhir. Riwayat pesan tetap tersimpan.',
            $consultation->is_chat_paused && $isChat => 'Sesi chat sedang dijeda. Klik "Lanjutkan Chat" untuk memulai timer kembali.',
            $status == 4 => 'Proyek desain telah selesai. Ruang diskusi ditutup.',
            $status == 5 => 'Setujui permintaan pada panel kiri untuk melanjutkan konsultasi.',
            $status == 7 => 'Menunggu klien menyelesaikan pembayaran biaya konsultasi.',
            $status == 0 => 'Klik "Mulai Pengerjaan" pada panel kiri untuk mengaktifkan ruang diskusi.',
            $status == 6 => 'Permintaan konsultasi ini telah ditolak.',
            default => 'Ruang diskusi belum aktif.',
        };

        $stepIndex = match (true) {
            $status == 4 => 4,
            in_array($status, [2, 3, 8, 9]) => 3,
            $status == 1 => 2,
            default => 1,
        };
    @endphp

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        @include('designer.partials.header', ['title' => 'Ruang Konsultasi'])

        <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full mx-auto space-y-5">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5 min-w-0">
                    <a href="{{ route('designer.consultations.index') }}" aria-label="Kembali ke Riwayat Konsultasi" title="Kembali ke Riwayat Konsultasi"
                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm mt-0.5">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl font-bold text-gray-900 tracking-tight leading-snug truncate">{{ $consultation->title ?: 'Konsultasi Desain Interior' }}</h1>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $currentBadge['class'] }}">
                                {{ $currentBadge['label'] }}
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-1.5 text-xs text-gray-500">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-hashtag text-[10px] text-gray-400"></i>
                                <span class="font-medium text-gray-700">{{ $consultationCode }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-regular fa-user text-[11px] text-gray-400"></i>
                                <span>{{ $clientName }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid {{ $isChat ? 'fa-comments' : 'fa-compass-drafting' }} text-[11px] text-gray-400"></i>
                                <span>{{ $isChat ? 'Konsultasi Chat' : 'Proyek Desain' }}</span>
                            </span>
                            @if(!$isChat && $consultation->budget_range && $consultation->budget_range !== '-')
                                <span class="inline-flex items-center gap-1.5">
                                    <i class="fa-solid fa-wallet text-[11px] text-gray-400"></i>
                                    <span class="font-semibold text-primary">{{ $consultation->budget_range }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('consultation.invoice.public', $consultation->id) }}" target="_blank"
                        class="h-10 px-4 bg-white border border-gray-200 hover:border-primary hover:text-primary text-gray-700 rounded-xl text-xs font-semibold inline-flex items-center gap-2 transition-colors shadow-sm">
                        <i class="fa-solid fa-file-invoice text-xs text-gray-400"></i>
                        <span>Invoice</span>
                    </a>
                    @if($canSendRab)
                        <button type="button" onclick="toggleQuoteModal()"
                            class="h-10 px-4 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold inline-flex items-center gap-2 transition-colors shadow-sm">
                            <i class="fa-solid fa-file-lines text-xs"></i>
                            <span>{{ $isRevisionMode ? 'Kirim Revisi' : 'Kirim RAB' }}</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- 2-Column Workspace Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch xl:h-[calc(100vh-205px)] xl:min-h-[580px]">

                <!-- KOLOM KIRI (4 KOLOM): RINGKASAN KONSULTASI & AKSI -->
                <aside class="xl:col-span-4 bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col overflow-hidden">
                    <!-- Header Kartu Kiri -->
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-2 shrink-0">
                        <h2 class="text-sm font-bold text-gray-900">Ringkasan Konsultasi</h2>
                    </div>

                    <!-- Isi Kartu Kiri (Scrollable) -->
                    <div class="flex-1 overflow-y-auto px-5 py-4 space-y-5 custom-scroll">
                        <!-- Info Klien & Proyek (divide-y) -->
                        <div class="divide-y divide-gray-100 text-xs">
                            <div class="pb-3 flex items-center justify-between gap-3">
                                <span class="text-gray-500">Klien</span>
                                <span class="font-semibold text-gray-900 text-right">{{ $clientName }}</span>
                            </div>
                            <div class="py-3 flex items-center justify-between gap-3">
                                <span class="text-gray-500">Kode Konsultasi</span>
                                <span class="font-semibold text-gray-900">#{{ $consultationCode }}</span>
                            </div>
                            <div class="py-3 flex items-center justify-between gap-3">
                                <span class="text-gray-500">Jenis Layanan</span>
                                <span class="font-semibold text-gray-900">{{ $isChat ? 'Konsultasi Chat (1m 30d)' : 'Proyek Desain & RAB' }}</span>
                            </div>
                            @if(!$isChat)
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <span class="text-gray-500">Estimasi Anggaran</span>
                                    <span class="font-bold text-primary">{{ $consultation->budget_range ?: 'Diskusi' }}</span>
                                </div>
                                <div class="py-3 flex items-center justify-between gap-3">
                                    <span class="text-gray-500">Kuota Revisi</span>
                                    <span class="font-semibold {{ $usedRevisions >= $maxRevisions ? 'text-red-600' : ($usedRevisions > 0 ? 'text-amber-700' : 'text-gray-700') }}">
                                        {{ $usedRevisions }} / {{ $maxRevisions }} terpakai
                                    </span>
                                </div>
                            @endif
                            <div class="py-3 flex items-center justify-between gap-3">
                                <span class="text-gray-500">Tanggal Masuk</span>
                                <span class="font-medium text-gray-700">{{ $consultation->created_at?->format('d M Y, H.i') ?? '-' }} WIB</span>
                            </div>
                        </div>

                        <!-- Catatan Revisi Klien Terbaru (muncul saat status Perlu Revisi) -->
                        @if($isRevisionMode && $latestRevisionQuote && $latestRevisionQuote->revision_notes)
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[11px] font-bold text-amber-900">Catatan Revisi Klien</p>
                                    <span class="text-[10px] font-bold text-amber-700">Ke-{{ $usedRevisions }}/{{ $maxRevisions }}</span>
                                </div>
                                <p class="text-xs text-amber-800 leading-relaxed">"{{ $latestRevisionQuote->revision_notes }}"</p>
                            </div>
                        @endif

                        <!-- Catatan Brief -->
                        <div class="pt-4 border-t border-gray-100 space-y-1.5">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Catatan Brief</p>
                            <p class="text-xs text-gray-600 leading-relaxed whitespace-pre-line">{{ trim((string) ($consultation->description ?: 'Belum ada catatan brief tambahan.')) }}</p>
                        </div>

                        <!-- Bukti Pembayaran (jika ada) -->
                        @if($consultation->payment_proof)
                            <div class="pt-4 border-t border-gray-100 space-y-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Bukti Pembayaran</p>
                                    <a href="{{ asset('storage/' . $consultation->payment_proof) }}" target="_blank" class="text-[11px] font-semibold text-primary hover:underline">Lihat penuh</a>
                                </div>
                                <a href="{{ asset('storage/' . $consultation->payment_proof) }}" data-fancybox="payment-proof" class="block rounded-xl overflow-hidden border border-gray-200 hover:opacity-95 transition-opacity">
                                    <img src="{{ asset('storage/' . $consultation->payment_proof) }}" alt="Bukti pembayaran" class="w-full h-32 object-cover">
                                </a>
                                <div class="grid grid-cols-2 gap-2">
                                    <form action="{{ route('designer.consultations.validate-payment', $consultation->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="w-full h-9 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-semibold transition-colors">
                                            Verifikasi
                                        </button>
                                    </form>
                                    <form action="{{ route('designer.consultations.validate-payment', $consultation->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn-plain w-full h-9 bg-white border border-gray-200 hover:border-red-300 hover:text-red-600 text-gray-700 rounded-lg text-xs font-semibold transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        <!-- Progres Konsultasi Bertahap (Satu Arah & Terkunci) -->
                        @php
                            $currentStage = match (true) {
                                $status == 6 => -1,
                                $status == 5 => 1,
                                $status == 7 => 2,
                                in_array($status, [0, 1, 3]) => 3,
                                in_array($status, [2, 8, 9]) => 4,
                                $status == 4 => 5,
                                default => 1,
                            };
                            $progressSteps = $isChat
                                ? [
                                    1 => ['label' => 'Persetujuan Permintaan', 'sub' => 'ACC permintaan konsultasi klien'],
                                    2 => ['label' => 'Pembayaran Awal', 'sub' => 'Verifikasi biaya sesi chat'],
                                    3 => ['label' => 'Sesi Konsultasi Chat', 'sub' => 'Diskusi aktif selama 1 menit 30 detik'],
                                    5 => ['label' => 'Selesai', 'sub' => 'Sesi konsultasi telah berakhir'],
                                ]
                                : [
                                    1 => ['label' => 'Persetujuan Permintaan', 'sub' => 'ACC permintaan proyek dari klien'],
                                    2 => ['label' => 'Pembayaran Awal', 'sub' => 'Verifikasi biaya konsultasi awal'],
                                    3 => ['label' => 'Pengerjaan & Kirim RAB', 'sub' => 'Diskusi brief, desain & penawaran RAB'],
                                    4 => ['label' => 'Tinjauan & Pelunasan', 'sub' => 'Persetujuan RAB & pelunasan klien'],
                                    5 => ['label' => 'Selesai', 'sub' => 'Otomatis masuk ke Portofolio Anda'],
                                ];
                        @endphp
                        <div class="pt-4 border-t border-gray-100 space-y-2.5">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Progres Konsultasi</p>
                            <div class="space-y-2">
                                @foreach($progressSteps as $stageNum => $stageInfo)
                                    @php
                                        $isDone = $currentStage > $stageNum || ($currentStage === 5 && $stageNum === 5);
                                        $isActive = $currentStage === $stageNum && $currentStage !== 5;
                                    @endphp
                                    <div class="flex items-start gap-2.5 px-3 py-2 rounded-lg border {{ $isActive ? 'bg-[#FAF5EF] border-[#E8D5B7]' : ($isDone ? 'bg-emerald-50/40 border-emerald-100' : 'bg-gray-50/60 border-gray-100 opacity-75') }}">
                                        <span class="w-5 h-5 rounded-full inline-flex items-center justify-center text-[9px] font-bold shrink-0 mt-0.5 {{ $isDone ? 'bg-emerald-600 text-white' : ($isActive ? 'bg-primary text-white' : 'bg-gray-200 text-gray-400') }}">
                                            @if($isDone)
                                                <i class="fa-solid fa-check"></i>
                                            @elseif($isActive)
                                                <i class="fa-solid fa-circle text-[6px]"></i>
                                            @else
                                                <i class="fa-solid fa-lock text-[8px]"></i>
                                            @endif
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-xs font-semibold {{ $isActive ? 'text-primary' : ($isDone ? 'text-gray-800' : 'text-gray-400') }} truncate">{{ $stageInfo['label'] }}</p>
                                                @if($isDone)
                                                    <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-700 shrink-0">Selesai</span>
                                                @elseif($isActive)
                                                    <span class="text-[9px] font-bold uppercase tracking-wider text-primary shrink-0">Aktif</span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-gray-500 leading-snug mt-0.5">{{ $stageInfo['sub'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu Kiri: Aksi Utama Sesuai Tahap -->
                    @if(!($status == 4 && $isChat))
                        <div class="px-5 py-3.5 border-t border-gray-100 bg-[#FAF9F7] shrink-0">
                            @if($status == 5)
                                <div class="grid grid-cols-2 gap-2.5">
                                    <form action="{{ route('designer.consultations.update-status', $consultation->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="6">
                                        <button type="submit" class="btn-plain w-full h-10 bg-white border border-gray-200 hover:border-red-300 hover:text-red-600 text-gray-700 rounded-xl text-xs font-semibold transition-colors">
                                            Tolak
                                        </button>
                                    </form>
                                    <form action="{{ route('designer.consultations.update-status', $consultation->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="7">
                                        <button type="submit" class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shadow-sm">
                                            Setujui
                                        </button>
                                    </form>
                                </div>
                            @elseif($status == 0)
                                <form action="{{ route('designer.consultations.update-status', $consultation->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="1">
                                    <button type="submit" class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shadow-sm inline-flex items-center justify-center gap-2">
                                        <span>Mulai Pengerjaan</span>
                                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                    </button>
                                </form>
                            @elseif($status == 7)
                                <p class="text-xs font-medium text-amber-700 text-center py-1">Menunggu pembayaran awal dari klien</p>
                            @elseif(in_array($status, [2, 8]))
                                <p class="text-xs font-medium text-blue-700 text-center py-1">RAB terkirim · menunggu tinjauan klien</p>
                            @elseif($status == 9)
                                <p class="text-xs font-medium text-amber-700 text-center py-1">Menunggu pelunasan proyek dari klien</p>
                            @elseif($status == 4 && !$isChat)
                                <a href="{{ route('designer.portfolio.index') }}"
                                    class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shadow-sm inline-flex items-center justify-center gap-2">
                                    <span>Lihat di Portofolio</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            @elseif($status == 6)
                                <p class="text-xs font-medium text-red-600 text-center py-1">Permintaan konsultasi ditolak</p>
                            @elseif(!$isChat)
                                <button type="button" onclick="toggleQuoteModal()"
                                    class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shadow-sm inline-flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-file-lines text-xs"></i>
                                    <span>{{ $isRevisionMode ? 'Kirim Revisi Desain & RAB' : 'Buat & Kirim RAB' }}</span>
                                </button>
                            @else
                                <div class="grid grid-cols-2 gap-2.5">
                                    @if($consultation->is_chat_paused)
                                        <form action="{{ route('designer.consultations.resume-chat', $consultation->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full h-10 bg-white border border-primary text-primary hover:bg-primary hover:text-white rounded-xl text-xs font-semibold transition-colors inline-flex items-center justify-center gap-2">
                                                <i class="fa-solid fa-play text-[10px]"></i>
                                                <span>Lanjutkan Chat</span>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('designer.consultations.pause-chat', $consultation->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full h-10 bg-white border border-amber-300 text-amber-600 hover:bg-amber-50 rounded-xl text-xs font-semibold transition-colors inline-flex items-center justify-center gap-2">
                                                <i class="fa-solid fa-pause text-[10px]"></i>
                                                <span>Jeda Chat</span>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('designer.consultations.end-chat', $consultation->id) }}" method="POST"
                                          onsubmit="return confirm('Akhiri sesi chat sekarang? Sisa waktu tidak bisa dipakai lagi.')">
                                        @csrf
                                        <button type="submit" class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shadow-sm inline-flex items-center justify-center gap-2">
                                            <i class="fa-solid fa-stop text-[11px]"></i>
                                            <span>Akhiri Sesi Chat</span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endif
                </aside>

                <!-- KOLOM KANAN (8 KOLOM): RUANG DISKUSI & RAB -->
                <section class="xl:col-span-8 bg-white rounded-xl border border-gray-100 shadow-sm flex flex-col overflow-hidden min-h-[520px]">
                    <!-- Header Kartu Chat -->
                    <div class="px-5 py-3.5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3 shrink-0">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#FAF1E8] border border-primary/15 text-primary font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $clientInitials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-900 truncate leading-tight">{{ $clientName }}</p>
                                <p class="text-[11px] text-gray-500 mt-0.5">Ruang Diskusi Konsultasi</p>
                            </div>
                        </div>

                        @if($isChat && $consultation->chat_expires_at && !$consultation->is_chat_expired && $status == 1)
                            <div id="chat-countdown" class="inline-flex items-center gap-2 bg-[#FAF5EF] border border-[#E8D5B7] text-primary px-3 py-1.5 rounded-lg font-mono text-xs font-bold shrink-0">
                                <i class="fa-regular fa-clock text-primary"></i>
                                <span id="countdown-timer">--:--</span>
                            </div>
                        @elseif($isChat && $consultation->is_chat_paused && $status == 1)
                            <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-600 px-3 py-1.5 rounded-lg text-xs font-bold shrink-0">
                                <i class="fa-solid fa-pause text-[10px]"></i>
                                <span>Chat Dijeda</span>
                            </div>
                        @else
                            <span class="text-[11px] text-gray-400 font-medium hidden sm:inline shrink-0">Riwayat tersimpan otomatis</span>
                        @endif
                    </div>

                    <!-- Area Pesan & Kartu RAB -->
                    <div id="chat-messages-area" class="flex-1 overflow-y-auto px-5 sm:px-6 py-5 bg-[#FAF9F7] space-y-4 custom-scroll">
                        @php
                            $rawItems = collect();
                            foreach($consultation->messages as $m) {
                                $rawItems->push((object)['type' => 'message', 'data' => $m, 'time' => $m->created_at, 'sender_id' => $m->sender_id]);
                            }
                            foreach($consultation->attachments as $a) {
                                $rawItems->push((object)['type' => 'attachment', 'data' => $a, 'time' => $a->created_at, 'sender_id' => $a->uploaded_by]);
                            }
                            foreach($consultation->quotes as $q) {
                                $rawItems->push((object)['type' => 'quote', 'data' => $q, 'time' => $q->created_at, 'sender_id' => Auth::id()]);
                            }
                            $rawItems = $rawItems->sortBy('time')->values();

                            $chatItems = collect();
                            $currentCollage = null;

                            foreach ($rawItems as $item) {
                                if ($item->type == 'attachment' && \Illuminate\Support\Str::contains($item->data->file_type, 'image')) {
                                    if ($currentCollage &&
                                        $currentCollage->sender_id == $item->sender_id &&
                                        $currentCollage->time->diffInMinutes($item->time) < 2) {
                                        $currentCollage->images[] = $item->data;
                                    } else {
                                        if ($currentCollage) {
                                            $chatItems->push($currentCollage);
                                        }
                                        $currentCollage = (object)[
                                            'type' => 'collage',
                                            'sender_id' => $item->sender_id,
                                            'time' => $item->time,
                                            'images' => [$item->data]
                                        ];
                                    }
                                } else {
                                    if ($currentCollage) {
                                        $chatItems->push($currentCollage);
                                        $currentCollage = null;
                                    }
                                    $chatItems->push($item);
                                }
                            }
                            if ($currentCollage) {
                                $chatItems->push($currentCollage);
                            }
                        @endphp

                        @forelse($chatItems as $item)
                            @if($item->type == 'message')
                                @php $isMe = $item->data->sender_id == Auth::id(); @endphp
                                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[80%] sm:max-w-[70%] {{ $isMe ? 'bg-primary text-white rounded-2xl rounded-br-sm' : 'bg-white border border-gray-200/80 text-gray-800 rounded-2xl rounded-bl-sm' }} px-4 py-3 text-sm leading-relaxed break-words shadow-sm">
                                        {{ $item->data->message }}
                                        <span class="block text-[10px] font-medium mt-1 {{ $isMe ? 'text-white/75 text-right' : 'text-gray-400' }}">
                                            {{ $item->data->created_at->format('d M, H.i') }}
                                        </span>
                                    </div>
                                </div>
                            @elseif($item->type == 'collage')
                                @php $isMe = $item->sender_id == Auth::id(); @endphp
                                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[80%] sm:max-w-[68%] p-2 rounded-2xl {{ $isMe ? 'bg-[#FAF1E8] border border-primary/20 rounded-br-sm' : 'bg-white border border-gray-200/80 rounded-bl-sm' }} shadow-sm flex flex-col gap-1.5">
                                        <div class="grid {{ count($item->images) > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-1.5 overflow-hidden rounded-xl">
                                            @foreach($item->images as $img)
                                                @php $fileUrl = $img->file_url; @endphp
                                                <a href="{{ $fileUrl }}" data-fancybox="gallery-{{ $item->time->timestamp }}" class="block overflow-hidden rounded-lg {{ count($item->images) > 1 ? 'aspect-square' : '' }}">
                                                    <img src="{{ $fileUrl }}" alt="Lampiran desain" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 {{ count($item->images) == 1 ? 'max-w-xs max-h-64 rounded-lg' : '' }}">
                                                </a>
                                            @endforeach
                                        </div>
                                        <span class="text-[10px] text-gray-400 font-medium px-1 text-right">{{ $item->time->format('d M, H.i') }}</span>
                                    </div>
                                </div>
                            @elseif($item->type == 'attachment')
                                @php
                                    $isMe = $item->data->uploaded_by == Auth::id();
                                    $fileUrl = $item->data->file_url;
                                    $fileName = basename(parse_url($fileUrl, PHP_URL_PATH) ?? '');
                                @endphp
                                <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[80%] sm:max-w-[68%] p-3 rounded-2xl {{ $isMe ? 'bg-[#FAF1E8] border border-primary/20 rounded-br-sm' : 'bg-white border border-gray-200/80 rounded-bl-sm' }} shadow-sm flex flex-col gap-1.5">
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="flex items-center gap-3 px-1 py-0.5 hover:opacity-80 transition-opacity">
                                            <div class="w-9 h-9 rounded-lg bg-white border border-primary/20 text-primary flex items-center justify-center shrink-0">
                                                <i class="fa-solid fa-file-pdf text-sm"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-gray-900 truncate" title="{{ $fileName }}">{{ $fileName !== '' ? $fileName : 'Berkas Lampiran' }}</p>
                                                <p class="text-[11px] text-primary font-medium">Klik untuk membuka</p>
                                            </div>
                                        </a>
                                        <span class="text-[10px] text-gray-400 font-medium px-1 text-right">{{ $item->data->created_at->format('d M, H.i') }}</span>
                                    </div>
                                </div>
                            @elseif($item->type == 'quote')
                                @php
                                    $quote = $item->data;
                                    $quoteStatusMap = [
                                        'pending' => ['label' => 'MENUNGGU RESPONS KLIEN', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                        'accepted' => ['label' => 'DISETUJUI KLIEN', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                        'rejected' => ['label' => 'DITOLAK KLIEN', 'class' => 'bg-red-50 text-red-700 border-red-200'],
                                        'revision' => ['label' => 'PERLU REVISI', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    ];
                                    $qBadge = $quoteStatusMap[$quote->status] ?? ['label' => strtoupper($quote->status), 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
                                @endphp
                                <div class="flex justify-end">
                                    <div class="max-w-md w-full">
                                        <div class="bg-white border border-gray-200/90 rounded-2xl rounded-br-sm overflow-hidden shadow-sm">
                                            <div class="px-4 py-2.5 bg-[#FAF5EF] border-b border-[#E8D5B7]/70 flex items-center justify-between gap-2">
                                                <div class="min-w-0">
                                                    <span class="text-[10px] font-bold text-primary uppercase tracking-wider inline-flex items-center gap-1.5">
                                                        <i class="fa-solid fa-file-invoice-dollar"></i>
                                                        <span>Penawaran &amp; RAB</span>
                                                    </span>
                                                    @if($quote->proposal_number)
                                                        <p class="text-[11px] font-semibold text-gray-600 mt-0.5 truncate">{{ $quote->proposal_number }}</p>
                                                    @endif
                                                </div>
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap shrink-0 {{ $qBadge['class'] }}">
                                                    {{ $qBadge['label'] }}
                                                </span>
                                            </div>
                                            <div class="p-4 space-y-3">
                                                <div class="flex items-center justify-between gap-3">
                                                    <div>
                                                        <p class="text-[11px] font-medium text-gray-500">Total Biaya Desain</p>
                                                        <p class="text-lg font-bold text-gray-900 mt-0.5">Rp {{ number_format($quote->amount, 0, ',', '.') }}</p>
                                                    </div>
                                                    @if($quote->items)
                                                        <a href="{{ route('consultation.download-rab.public', $quote->id) }}" target="_blank"
                                                            class="h-8 px-3 bg-white border border-gray-200 hover:border-primary hover:text-primary text-gray-700 rounded-lg text-xs font-semibold inline-flex items-center gap-1.5 transition-colors shrink-0">
                                                            <i class="fa-solid fa-download text-[10px]"></i>
                                                            <span>Unduh RAB</span>
                                                        </a>
                                                    @endif
                                                </div>

                                                @if($quote->notes)
                                                    <p class="text-xs text-gray-600 leading-relaxed pt-2.5 border-t border-gray-100">{{ $quote->notes }}</p>
                                                @endif

                                                @if($quote->status == 'revision' && $quote->revision_notes)
                                                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 space-y-1">
                                                        <p class="text-[11px] font-bold text-amber-800">Catatan Revisi Klien</p>
                                                        <p class="text-xs text-amber-900 leading-relaxed">{{ $quote->revision_notes }}</p>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <span class="block text-[10px] text-gray-400 font-medium mt-1 px-1 text-right">
                                            {{ $quote->created_at?->format('d M Y, H.i') }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="h-full flex items-center justify-center py-12">
                                <div class="bg-white border border-gray-100 rounded-xl p-6 max-w-sm w-full text-center shadow-sm">
                                    <div class="w-12 h-12 rounded-xl bg-[#FAF5EF] border border-[#E8D5B7] text-primary flex items-center justify-center mx-auto mb-3">
                                        <i class="fa-regular {{ $isChatLocked ? 'fa-clock' : 'fa-comments' }} text-lg"></i>
                                    </div>
                                    <h3 class="text-sm font-bold text-gray-900">
                                        {{ $isChatLocked ? 'Diskusi Belum Aktif' : 'Belum Ada Pesan' }}
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">
                                        @if($isChatLocked)
                                            {{ $lockReason }}
                                        @elseif($isChat)
                                            Mulai percakapan dengan klien untuk membahas pertanyaan desain ruangannya.
                                        @else
                                            Kirim sapaan, unggah referensi desain, atau buat RAB untuk memulai kolaborasi.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforelse

                        @if($status == 4 || $consultation->is_chat_expired)
                            @php
                                $endedAt = ($isChat && $consultation->chat_expires_at)
                                    ? $consultation->chat_expires_at
                                    : ($consultation->updated_at ?? now());
                                $review = $consultation->review;
                                $msgCount = $consultation->messages->count();
                            @endphp
                            <div class="pt-4">
                                <div class="bg-white border border-[#EDE7E1] rounded-2xl max-w-sm mx-auto shadow-sm overflow-hidden">
                                    <!-- Top Summary Header -->
                                    <div class="px-5 pt-5 pb-4 text-center border-b border-gray-100">
                                        <div class="w-9 h-9 rounded-full bg-emerald-50 border border-emerald-100 text-emerald-600 inline-flex items-center justify-center mb-2.5">
                                            <i class="fa-solid fa-check text-xs"></i>
                                        </div>
                                        <h4 class="text-sm font-bold text-gray-900 tracking-tight">
                                            {{ $isChat ? 'Sesi Konsultasi Selesai' : 'Proyek Desain Selesai' }}
                                        </h4>
                                        <p class="text-[11px] text-gray-400 mt-0.5">
                                            {{ $endedAt->format('d M Y') }} · {{ $endedAt->format('H.i') }} WIB
                                        </p>
                                    </div>

                                    <!-- Clean 3-Row Details -->
                                    <div class="px-5 py-3.5 divide-y divide-gray-100 text-xs">
                                        <div class="pb-2.5 flex items-center justify-between gap-3">
                                            <span class="text-gray-500">Layanan</span>
                                            <span class="font-semibold text-gray-800">{{ $isChat ? 'Konsultasi Chat' : 'Proyek Desain' }}</span>
                                        </div>
                                        <div class="py-2.5 flex items-center justify-between gap-3">
                                            <span class="text-gray-500">Riwayat Diskusi</span>
                                            <span class="font-semibold text-gray-800">{{ $msgCount }} pesan tersimpan</span>
                                        </div>
                                        <div class="pt-2.5 space-y-1.5">
                                            <div class="flex items-center justify-between gap-3">
                                                <span class="text-gray-500">Ulasan Klien</span>
                                                @if($review)
                                                    <span class="inline-flex items-center gap-1 font-bold text-gray-800">
                                                        @for($s = 1; $s <= 5; $s++)
                                                            <i class="fa-solid fa-star text-[10px] {{ $s <= (int) $review->rating ? 'text-amber-400' : 'text-gray-200' }}"></i>
                                                        @endfor
                                                        <span class="ml-0.5">{{ $review->rating }}/5</span>
                                                    </span>
                                                @else
                                                    <span class="text-gray-400 font-medium">Menunggu ulasan</span>
                                                @endif
                                            </div>
                                            @if($review && $review->comment)
                                                <p class="text-xs text-gray-600 leading-relaxed bg-[#FAF8F6] rounded-lg px-3 py-2 border border-gray-100">"{{ $review->comment }}"</p>
                                            @endif
                                        </div>
                                    </div>

                                    @if(!$isChat)
                                        <div class="px-5 py-3 bg-[#FAF9F7] border-t border-gray-100">
                                            <a href="{{ route('designer.portfolio.index') }}"
                                                class="w-full h-9 px-3.5 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors">
                                                <span>Lihat di Portofolio</span>
                                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Composer Bawah -->
                    @if($isChatLocked)
                        <div class="shrink-0 bg-white border-t border-gray-100 px-5 py-3.5 flex flex-wrap items-center justify-center gap-2 text-xs font-medium text-gray-500 text-center">
                            <i class="fa-solid fa-lock text-[11px] text-gray-400"></i>
                            <span>{{ $lockReason }}</span>
                            @if($consultation->is_chat_paused && $isChat && $status == 1)
                                <form action="{{ route('designer.consultations.resume-chat', $consultation->id) }}" method="POST" class="inline-flex">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-primary text-white rounded-lg text-[10px] font-semibold hover:bg-primary-dark transition-colors">
                                        Lanjutkan Chat
                                    </button>
                                </form>
                            @endif
                        </div>
                    @else
                        <div class="shrink-0 bg-white border-t border-gray-100 px-4 sm:px-5 py-3">
                            <form action="{{ route('designer.consultations.messages.send', $consultation->id) }}" method="POST" enctype="multipart/form-data"
                                class="flex items-center gap-2">
                                @csrf
                                <label for="chat-attachment"
                                    class="w-10 h-10 flex items-center justify-center bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary transition-colors cursor-pointer rounded-xl shrink-0"
                                    title="Lampirkan berkas atau gambar">
                                    <i class="fa-solid fa-paperclip text-sm"></i>
                                </label>
                                <input type="file" id="chat-attachment" name="attachment" class="hidden" onchange="this.form.submit()">

                                <input type="text" name="message" placeholder="Tulis pesan atau pembaruan progres untuk klien..."
                                    class="flex-1 h-10 bg-white border border-gray-200 rounded-xl px-4 text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">

                                <button type="submit"
                                    class="h-10 px-5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold transition-colors shrink-0 inline-flex items-center gap-2 shadow-sm">
                                    <span>Kirim</span>
                                    <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                </button>
                            </form>
                        </div>
                    @endif
                </section>

            </div>
        </div>

        @include('partials.footer')
    </main>

    <!-- MODAL KIRIM RAB & PENAWARAN -->
    <div id="quoteModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-xl overflow-hidden shadow-2xl flex flex-col max-h-[90vh] border border-gray-100">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h3 class="text-base font-bold text-gray-900">{{ $isRevisionMode ? 'Kirim Revisi Desain & RAB' : 'Kirim RAB & Penawaran Proyek' }}</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        {{ $isRevisionMode ? "Revisi ke-{$usedRevisions} dari {$maxRevisions} — nomor surat otomatis memakai akhiran -REV{$usedRevisions}." : 'Unggah berkas RAB, gambar desain, dan total biaya pengerjaan.' }}
                    </p>
                </div>
                <button type="button" onclick="toggleQuoteModal()" aria-label="Tutup modal RAB"
                    class="w-8 h-8 rounded-lg border border-gray-200 text-gray-400 hover:text-gray-800 hover:bg-gray-50 inline-flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <form action="{{ route('designer.consultations.send-quote', $consultation->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 overflow-hidden" id="rabForm">
                @csrf
                <div class="p-6 space-y-4 overflow-y-auto custom-scroll flex-1">
                    <!-- Banner Template RAB -->
                    <div class="bg-[#FAF5EF] border border-[#E8D5B7] rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold text-gray-900">Template RAB DECOR</p>
                            <p class="text-xs text-gray-600 mt-0.5">Unduh format contoh RAB, lengkapi rinciannya, lalu unggah kembali.</p>
                        </div>
                        <a href="{{ route('designer.consultations.download-rab-template', ['consultation_id' => $consultation->id, 'v' => time()]) }}"
                            class="h-9 px-3.5 bg-white border border-[#E8D5B7] hover:border-primary text-primary rounded-lg text-xs font-semibold inline-flex items-center justify-center gap-1.5 transition-colors shrink-0">
                            <i class="fa-solid fa-download text-[11px]"></i>
                            <span>Unduh Template</span>
                        </a>
                    </div>

                    <!-- Berkas RAB -->
                    <div class="space-y-1.5">
                        <label for="rab_file" class="block text-xs font-semibold text-gray-700">
                            Berkas RAB
                            @if($hasExistingRab)
                                <span class="text-gray-400 font-normal">(Opsional saat revisi)</span>
                            @else
                                <span class="text-red-500">*</span>
                            @endif
                        </label>
                        <input id="rab_file" type="file" name="rab_file" {{ $hasExistingRab ? '' : 'required' }}
                            class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FAF5EF] file:text-primary hover:file:bg-primary/15 focus:outline-none focus:border-primary">
                        <p class="text-[11px] text-gray-400">
                            {{ $hasExistingRab ? 'Kosongkan jika hanya merevisi gambar desain dan berkas RAB tidak berubah.' : 'Format PDF, Excel (XLSX/XLS), CSV, Word, atau gambar (maks. 10 MB).' }}
                        </p>
                    </div>

                    <!-- Gambar Desain -->
                    <div class="space-y-1.5">
                        <label for="design_image" class="block text-xs font-semibold text-gray-700">Gambar Hasil Desain <span class="text-gray-400 font-normal">(Bisa pilih lebih dari 1)</span></label>
                        <input id="design_image" type="file" name="design_image[]" accept="image/*" multiple
                            class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm text-gray-700 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#FAF5EF] file:text-primary hover:file:bg-primary/15 focus:outline-none focus:border-primary">
                        <p class="text-[11px] text-gray-400">Otomatis masuk ke portofolio setelah proyek selesai (maks. 10 MB per berkas).</p>
                    </div>

                    <!-- Nominal Biaya Desain -->
                    @php
                        $prefillAmount = ($isRevisionMode && $latestQuoteAny && $latestQuoteAny->amount > 0) ? (int) $latestQuoteAny->amount : null;
                    @endphp
                    <div class="space-y-1.5">
                        <label for="amount-display" class="block text-xs font-semibold text-gray-700">Total Biaya Desain (Rp) <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">Rp</span>
                            <input type="text" inputmode="numeric" id="amount-display" value="{{ $prefillAmount ? number_format($prefillAmount, 0, ',', '.') : '' }}" placeholder="Contoh: 15.000.000" autocomplete="off"
                                class="w-full h-11 bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-sm font-semibold text-gray-900 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                            <input type="hidden" name="amount" id="amount-input" value="{{ $prefillAmount ?? '' }}" required>
                        </div>
                        <p id="amount-warning" class="text-xs text-red-600 font-medium hidden">
                            <i class="fa-solid fa-circle-exclamation mr-1"></i>Nominal biaya desain wajib diisi minimal Rp1.
                        </p>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="space-y-1.5">
                        <label for="rab_notes" class="block text-xs font-semibold text-gray-700">Catatan Tambahan</label>
                        <textarea id="rab_notes" name="notes" rows="3" placeholder="{{ $isRevisionMode ? 'Jelaskan perubahan desain ruangan atau penyesuaian RAB yang telah dilakukan...' : 'Tuliskan rincian tahapan, jadwal revisi, atau ketentuan pengerjaan...' }}"
                            class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors resize-none"></textarea>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-100 bg-[#FAF9F7] flex items-center justify-end gap-2.5 shrink-0">
                    <button type="button" onclick="toggleQuoteModal()"
                        class="h-10 px-4 border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 rounded-xl text-xs font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="h-10 px-5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold shadow-sm transition-colors inline-flex items-center gap-2">
                        <i class="fa-solid fa-paper-plane text-[10px]"></i>
                        <span>{{ $isRevisionMode ? 'Kirim Revisi Desain & RAB' : 'Kirim RAB & Penawaran' }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleQuoteModal() {
            const modal = document.getElementById('quoteModal');
            if (!modal) return;
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const chatArea = document.getElementById('chat-messages-area');
            if (chatArea) {
                chatArea.scrollTop = chatArea.scrollHeight;
            }

            const rabForm = document.getElementById('rabForm');
            const amountDisplay = document.getElementById('amount-display');
            const amountHidden = document.getElementById('amount-input');
            const amountWarning = document.getElementById('amount-warning');

            if (amountDisplay && amountHidden) {
                amountDisplay.addEventListener('input', function() {
                    const digits = this.value.replace(/\D/g, '');
                    amountHidden.value = digits;
                    this.value = digits ? Number(digits).toLocaleString('id-ID') : '';
                    if (digits && Number(digits) >= 1) {
                        amountWarning?.classList.add('hidden');
                        amountDisplay.classList.remove('border-red-400', 'bg-red-50');
                        amountDisplay.classList.add('border-gray-200', 'bg-white');
                    }
                });
            }

            if (rabForm && amountHidden && amountDisplay) {
                rabForm.addEventListener('submit', function(e) {
                    const numericVal = Number(amountHidden.value || '0');
                    if (!amountHidden.value || numericVal < 1) {
                        e.preventDefault();
                        amountWarning?.classList.remove('hidden');
                        amountDisplay.classList.add('border-red-400', 'bg-red-50');
                        amountDisplay.classList.remove('border-gray-200', 'bg-white');
                        amountDisplay.focus();
                    }
                });
            }

            window.addEventListener('click', function(e) {
                const modal = document.getElementById('quoteModal');
                if (e.target === modal) {
                    toggleQuoteModal();
                }
            });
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

    @if($consultation && $isChat && $consultation->chat_expires_at && !$consultation->is_chat_expired && !$consultation->is_chat_paused && $status == 1)
    <script>
        (function() {
            const expiresAt = new Date("{{ $consultation->chat_expires_at->toIso8601String() }}").getTime();
            const timerSpan = document.getElementById('countdown-timer');

            function updateTimer() {
                const now = new Date().getTime();
                const distance = expiresAt - now;

                if (distance < 0) {
                    clearInterval(x);
                    if (timerSpan) timerSpan.innerHTML = '00:00';
                    window.location.reload();
                    return;
                }

                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                if (timerSpan) {
                    timerSpan.innerHTML =
                        String(minutes).padStart(2, '0') + ':' +
                        String(seconds).padStart(2, '0');
                }
            }

            updateTimer();
            const x = setInterval(updateTimer, 1000);
        })();
    </script>
    @endif
</body>
</html>

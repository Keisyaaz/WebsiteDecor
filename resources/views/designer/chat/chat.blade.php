<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Designer - Chat</title>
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
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
        .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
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
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #E3DCD6; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #B5733A; }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('designer.partials.sidebar')

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition h-screen relative">

        @include('designer.partials.header', ['title' => 'Chat'])

        @php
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
        @endphp

        <div class="flex-1 flex overflow-hidden">
            <!-- LEFT PANEL: UNDERLINE TABS + SEARCH + CONVERSATION LIST -->
            <aside class="w-80 lg:w-[340px] bg-white border-r border-[#EAE0D5] flex flex-col shrink-0">
                <div class="border-b border-[#EFE5DA]">
                    <div class="grid grid-cols-2 border-b border-[#EFE5DA] px-4">
                        <a href="{{ route('designer.chats', ['tab' => 'customer']) }}"
                            class="py-3.5 text-xs font-bold inline-flex items-center justify-center gap-1.5 border-b-2 -mb-px transition-colors {{ $tab === 'customer' ? 'border-primary text-primary' : 'border-transparent text-gray-400 hover:text-gray-700' }}">
                            <i class="fa-regular fa-user text-[11px]"></i>
                            <span>Pelanggan</span>
                        </a>
                        <a href="{{ route('designer.chats', ['tab' => 'b2b']) }}"
                            class="py-3.5 text-xs font-bold inline-flex items-center justify-center gap-1.5 border-b-2 -mb-px transition-colors {{ $tab === 'b2b' ? 'border-primary text-primary' : 'border-transparent text-gray-400 hover:text-gray-700' }}">
                            <i class="fa-solid fa-industry text-[11px]"></i>
                            <span>Mitra Produksi</span>
                            @if(($b2bUnread ?? 0) > 0)
                                <span class="px-1.5 py-0.5 rounded-md bg-primary text-white text-[9px] font-bold leading-none tabular-nums">{{ $b2bUnread }}</span>
                            @endif
                        </a>
                    </div>

                    <div class="p-4">
                        <form action="{{ route('designer.chats') }}" method="GET" class="relative">
                            <input type="hidden" name="tab" value="{{ $tab }}">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari percakapan..."
                                class="w-full h-10 bg-[#FCFAF7] focus:bg-white border border-[#E5DDD5] focus:border-primary focus:ring-2 focus:ring-primary/15 rounded-xl pl-9 pr-4 text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 outline-none transition-all"
                                onchange="this.form.submit()">
                        </form>
                    </div>
                </div>

                <!-- Conversation Items -->
                <div class="flex-1 overflow-y-auto divide-y divide-[#F3ECE4]">
                    @if($tab === 'customer')
                        @forelse($conversations as $conv)
                            @php
                                $isActiveConv = $activeChat && $activeChat->id == $conv->id;
                                $isAdminUser = strtolower((string) ($conv->role ?? '')) === 'admin';
                            @endphp
                            <a href="{{ route('designer.chats', ['userId' => $conv->id, 'tab' => 'customer']) }}"
                                class="flex items-center gap-3.5 px-5 py-4 transition-colors border-l-4 {{ $isActiveConv ? 'bg-[#FAF5EF] border-l-primary' : 'bg-white border-l-transparent hover:bg-[#FCFAF7]' }}">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold text-sm overflow-hidden shrink-0 {{ $isActiveConv ? 'bg-[#FAF1E8] text-primary border border-primary/25' : 'bg-[#F3EFEA] text-gray-500 border border-[#EAE0D5]' }}">
                                    @if($conv->avatar_url)
                                        <img src="{{ $conv->avatar_url }}" alt="{{ $conv->full_name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($conv->full_name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-xs font-bold text-[#261911] truncate">{{ $conv->full_name }}</h4>
                                        @if($isAdminUser)
                                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded text-[8.5px] font-bold uppercase tracking-wider leading-tight border bg-amber-50 text-amber-700 border-amber-200 shrink-0">Admin</span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-1.5 py-0.5 rounded text-[8.5px] font-bold uppercase tracking-wider leading-tight border bg-emerald-50 text-emerald-700 border-emerald-200 shrink-0">Aktif</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-gray-500 mt-1 truncate">Klik untuk membuka pesan</p>
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center space-y-2">
                                <div class="w-11 h-11 rounded-xl bg-[#FAF5EF] border border-[#EAE0D5] text-primary/50 flex items-center justify-center mx-auto">
                                    <i class="fa-regular fa-comment-dots text-base"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Belum ada percakapan</p>
                                <p class="text-[11px] text-gray-400">Pesan dari pelanggan akan tampil di sini.</p>
                            </div>
                        @endforelse
                    @else
                        @forelse($b2bConversations as $rfq)
                            @php
                                $lastB2b = $rfq->negotiations->first();
                                $isActiveRfq = $activeRfq && $activeRfq->id == $rfq->id;
                                $workshopName = $rfq->seller->store_name ?? 'Mitra Workshop';
                            @endphp
                            <a href="{{ route('designer.chats', ['tab' => 'b2b', 'rfq' => $rfq->id]) }}"
                                class="flex items-center gap-3.5 px-5 py-4 transition-colors border-l-4 {{ $isActiveRfq ? 'bg-[#FAF5EF] border-l-primary' : 'bg-white border-l-transparent hover:bg-[#FCFAF7]' }}">
                                <div class="w-11 h-11 rounded-xl flex items-center justify-center font-bold text-xs overflow-hidden shrink-0 {{ $isActiveRfq ? 'bg-[#FAF1E8] text-primary border border-primary/25' : 'bg-[#F3EFEA] text-gray-500 border border-[#EAE0D5]' }}">
                                    {{ strtoupper(substr($workshopName, 0, 2)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="text-xs font-bold text-[#261911] truncate">{{ $rfq->project_name }}</h4>
                                        @if(($rfq->unread_count ?? 0) > 0)
                                            <span class="px-1.5 py-0.5 rounded-md bg-primary text-white text-[9px] font-bold leading-none shrink-0 tabular-nums">{{ $rfq->unread_count }}</span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-primary font-semibold mt-0.5 truncate">{{ $workshopName }}</p>
                                    @if($lastB2b)
                                        <p class="text-[11px] text-gray-400 truncate mt-0.5">{{ \Illuminate\Support\Str::limit(str_replace(['[Sistem] ', '[Update Produksi] '], '', $lastB2b->message), 40) }}</p>
                                    @endif
                                </div>
                            </a>
                        @empty
                            <div class="p-8 text-center space-y-2">
                                <div class="w-11 h-11 rounded-xl bg-[#FAF5EF] border border-[#EAE0D5] text-primary/50 flex items-center justify-center mx-auto">
                                    <i class="fa-solid fa-industry text-base"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Belum ada diskusi proyek</p>
                                <p class="text-[11px] text-gray-400">Percakapan proyek dengan workshop akan tampil di sini.</p>
                            </div>
                        @endforelse
                    @endif
                </div>
            </aside>

            <!-- RIGHT PANEL: CHAT WINDOW -->
            <section class="flex-1 flex flex-col bg-[#F8F6F4] min-w-0">
                @if($tab === 'customer')
                    @if($activeChat)
                        @php
                            $isActiveAdmin = strtolower((string) ($activeChat->role ?? '')) === 'admin';
                        @endphp
                        <!-- CUSTOMER CHAT HEADER -->
                        <div class="px-6 py-4 border-b border-[#EAE0D5] bg-white flex items-center justify-between gap-4 shrink-0">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#FAF1E8] border border-primary/20 flex items-center justify-center font-bold text-primary text-sm overflow-hidden shrink-0">
                                    @if($activeChat->avatar_url)
                                        <img src="{{ $activeChat->avatar_url }}" alt="{{ $activeChat->full_name }}" class="w-full h-full object-cover">
                                    @else
                                        {{ strtoupper(substr($activeChat->full_name, 0, 1)) }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-[#261911] truncate">{{ $activeChat->full_name }}</h4>
                                    <p class="text-xs text-gray-500 font-medium">{{ $isActiveAdmin ? 'Tim Admin DECOR' : 'Pelanggan DECOR' }}</p>
                                </div>
                            </div>

                            @if(isset($isFreeChat) && $isFreeChat)
                                <div class="flex items-center gap-2 bg-[#FAF1E8] border border-primary/25 px-3.5 py-2 rounded-xl text-xs font-bold text-primary tabular-nums transition-all shrink-0"
                                    id="designerTimerContainer">
                                    <i class="fa-solid fa-stopwatch text-[11px]"></i>
                                    <span id="countdown">--:--</span>
                                </div>
                            @endif
                        </div>

                        <!-- CUSTOMER MESSAGES AREA -->
                        <div class="flex-1 overflow-y-auto px-6 py-6 space-y-4" id="message-container">
                            @if($latestConsultation)
                                @php
                                    $consStatusMap = [
                                        0 => ['label' => 'Menunggu Brief', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                        1 => ['label' => 'Dikerjakan', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                        2 => ['label' => 'Ditinjau Klien', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                        3 => ['label' => 'Perlu Revisi', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                                        4 => ['label' => 'Selesai', 'class' => 'bg-green-50 text-green-700 border-green-200'],
                                        5 => ['label' => 'Menunggu ACC', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                        6 => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                                        7 => ['label' => 'Pembayaran', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                        8 => ['label' => 'Penawaran', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                        9 => ['label' => 'Pelunasan', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    ];
                                    $consBadge = $consStatusMap[(int) $latestConsultation->status] ?? ['label' => 'Aktif', 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
                                    $consTypeLabel = $latestConsultation->type === 'request_proposal' ? 'Proyek Desain' : 'Konsultasi Chat';
                                    $consFee = $latestConsultation->budget ?: $latestConsultation->consultation_fee;
                                @endphp
                                <!-- Consultation Context Card -->
                                <div class="flex justify-start">
                                    <div class="w-full max-w-[360px] bg-white rounded-2xl border border-[#EAE0D5] border-l-4 border-l-primary shadow-xs overflow-hidden">
                                        <div class="p-4 space-y-2.5">
                                            <div class="flex items-start justify-between gap-2.5">
                                                <div class="flex items-start gap-2.5 min-w-0">
                                                    <span class="w-8 h-8 rounded-lg bg-[#FAF1E8] border border-primary/20 text-primary flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                        <i class="fa-solid fa-compass-drafting"></i>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <h5 class="text-sm font-bold text-[#261911] leading-snug truncate">{{ $latestConsultation->title ?: 'Konsultasi Desain' }}</h5>
                                                        <p class="text-[11px] text-gray-400 mt-0.5">{{ $consTypeLabel }} &bull; {{ $formatDateId($latestConsultation->created_at) }}</p>
                                                    </div>
                                                </div>
                                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap shrink-0 {{ $consBadge['class'] }}">
                                                    {{ $consBadge['label'] }}
                                                </span>
                                            </div>
                                            @if($consFee)
                                                <div class="pt-1 flex items-center justify-between text-xs border-t border-[#F3ECE4]">
                                                    <span class="text-[11px] text-gray-400">{{ $latestConsultation->budget ? 'Estimasi Anggaran' : 'Biaya Konsultasi' }}</span>
                                                    <span class="text-sm font-bold text-primary tabular-nums">Rp {{ number_format((float) $consFee, 0, ',', '.') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                        <a href="{{ route('designer.consultations.show', $latestConsultation->id) }}"
                                            class="group px-4 py-2.5 bg-[#FAF5EF]/80 border-t border-[#F0E6DB] flex items-center justify-between text-[11px] font-bold text-primary hover:text-primary-dark transition-colors">
                                            <span>Buka Ruang Konsultasi</span>
                                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                                        </a>
                                    </div>
                                </div>
                            @elseif(isset($isFreeChat) && $isFreeChat)
                                <div class="flex justify-center">
                                    <div class="px-4 py-2 text-xs font-medium text-amber-800 bg-amber-50 border border-amber-200/80 rounded-xl text-center">
                                        <i class="fa-solid fa-stopwatch mr-1.5 text-amber-600"></i>Sesi Konsultasi Singkat Gratis bersama {{ $activeChat->full_name }}
                                    </div>
                                </div>
                            @endif

                            @foreach($messages as $msg)
                                @php $mine = $msg->sender_id == Auth::id(); @endphp
                                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[68%] space-y-1">
                                        <div class="px-4 py-3 text-sm leading-relaxed text-left {{ $mine ? 'bg-primary text-white rounded-2xl rounded-br-sm shadow-xs' : 'bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-[#EAE0D5] shadow-xs' }}">
                                            @if($msg->attachment)
                                                @php
                                                    $ext = pathinfo($msg->attachment, PATHINFO_EXTENSION);
                                                    $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                @endphp
                                                <div class="mb-2">
                                                    @if($isImage)
                                                        <a href="{{ asset('storage/' . $msg->attachment) }}" target="_blank">
                                                            <img src="{{ asset('storage/' . $msg->attachment) }}" class="rounded-xl max-w-full h-auto border border-white/20">
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('storage/' . $msg->attachment) }}" target="_blank"
                                                            class="flex items-center gap-2 p-2.5 {{ $mine ? 'bg-white/15' : 'bg-[#FAF5EF]' }} rounded-xl text-xs font-semibold">
                                                            <i class="fa-solid fa-file-lines"></i>
                                                            <span class="truncate">{{ basename($msg->attachment) }}</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($msg->message)
                                                <span>{{ $msg->message }}</span>
                                            @endif
                                        </div>

                                        <p class="text-[10px] font-medium text-gray-400 px-1 tabular-nums {{ $mine ? 'text-right' : 'text-left' }}">
                                            @if(!$mine) {{ $activeChat->full_name }} &bull; @endif
                                            {{ $msg->created_at->format('H.i') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- CUSTOMER UNIFIED COMPOSER -->
                        <div class="px-6 py-4 bg-white border-t border-[#EAE0D5] shrink-0">
                            <form action="{{ route('designer.chats.send') }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $activeChat->id }}">
                                <input type="file" name="attachment" id="chat-attachment" class="hidden"
                                    onchange="document.getElementById('attachment-preview').classList.remove('hidden'); document.getElementById('file-name').textContent = this.files[0].name;">

                                <div id="attachment-preview" class="hidden inline-flex items-center gap-2 bg-[#FAF1E8] px-3 py-1 rounded-lg border border-primary/25">
                                    <i class="fa-solid fa-paperclip text-[10px] text-primary"></i>
                                    <span id="file-name" class="text-xs text-primary font-semibold truncate max-w-[200px]"></span>
                                    <button type="button" onclick="document.getElementById('chat-attachment').value=''; document.getElementById('attachment-preview').classList.add('hidden');" class="text-primary hover:text-red-500 cursor-pointer">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>

                                <div class="flex items-center gap-2 bg-[#FCFAF7] focus-within:bg-white border border-[#E5DDD5] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/15 rounded-2xl px-2.5 py-1.5 transition-all">
                                    <button type="button" onclick="document.getElementById('chat-attachment').click()" title="Lampirkan file"
                                        class="w-9 h-9 rounded-xl text-gray-400 hover:text-primary hover:bg-[#FAF1E8] inline-flex items-center justify-center transition-colors shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-paperclip text-sm"></i>
                                    </button>
                                    <input type="text" name="message" placeholder="Tulis pesan untuk {{ $isActiveAdmin ? 'admin' : 'pelanggan' }}..."
                                        class="flex-1 bg-transparent py-2 px-1 text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 outline-none" autocomplete="off">
                                    <button type="submit" title="Kirim pesan"
                                        class="w-9 h-9 bg-primary hover:bg-primary-dark text-white rounded-xl inline-flex items-center justify-center shadow-xs transition-colors shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-paper-plane text-xs"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="flex-1 flex flex-col items-center justify-center text-center p-10">
                            <div class="w-14 h-14 bg-white border border-[#EAE0D5] rounded-2xl flex items-center justify-center text-primary/50 mb-4 shadow-xs">
                                <i class="fa-regular fa-comments text-xl"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#261911]">Pilih Percakapan</h3>
                            <p class="text-xs text-gray-500 mt-1 max-w-xs">Pilih pelanggan di daftar kiri untuk membaca dan membalas pesan.</p>
                        </div>
                    @endif
                @else
                    @if($activeRfq)
                        @php
                            $activeWorkshopName = $activeRfq->seller->store_name ?? 'Mitra Workshop';
                            $rfqOrder = $activeRfq->order;
                            $rfqQuotation = $activeRfq->latestQuotation;
                            $rfqItems = collect(($rfqQuotation && !empty($rfqQuotation->items)) ? $rfqQuotation->items : ($activeRfq->items ?? []));
                            $rfqAmount = $rfqOrder?->total_amount ?? $rfqQuotation?->total_price ?? $activeRfq->budget_ceiling;
                            $isOrderCompleted = $rfqOrder && $rfqOrder->status === \App\Models\B2bOrder::STATUS_COMPLETED;

                            if ($isOrderCompleted) {
                                $rfqBadge = ['label' => 'Selesai', 'class' => 'bg-green-50 text-green-700 border-green-200'];
                                $cardBorderAccent = 'border-l-green-600';
                            } else {
                                $rfqBadgeMap = [
                                    'PENDING' => ['label' => 'Menunggu Penawaran', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                                    'QUOTED' => ['label' => 'Penawaran Masuk', 'class' => 'bg-blue-50 text-blue-700 border-blue-200'],
                                    'IN_ORDER' => ['label' => 'Dalam Produksi', 'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                                    'REJECTED' => ['label' => 'Ditolak', 'class' => 'bg-red-50 text-red-600 border-red-200'],
                                    'CANCELLED' => ['label' => 'Dibatalkan', 'class' => 'bg-gray-50 text-gray-500 border-gray-200'],
                                ];
                                $rfqBadge = $rfqBadgeMap[$activeRfq->status] ?? ['label' => $activeRfq->status, 'class' => 'bg-gray-50 text-gray-600 border-gray-200'];
                                $cardBorderAccent = match($activeRfq->status) {
                                    'IN_ORDER' => 'border-l-emerald-500',
                                    'QUOTED' => 'border-l-blue-600',
                                    'REJECTED' => 'border-l-red-500',
                                    default => 'border-l-primary',
                                };
                            }
                            $shortCode = \Illuminate\Support\Str::afterLast($activeRfq->rfq_number, '-');
                        @endphp

                        <!-- B2B CHAT HEADER (Clean — Workshop Only) -->
                        <div class="px-6 py-4 border-b border-[#EAE0D5] bg-white flex items-center justify-between gap-4 shrink-0">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-[#FAF1E8] border border-primary/20 flex items-center justify-center font-bold text-primary text-xs shrink-0">
                                    {{ strtoupper(substr($activeWorkshopName, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-sm font-bold text-[#261911] truncate">{{ $activeWorkshopName }}</h4>
                                    <p class="text-xs text-gray-500 font-medium">Mitra Workshop</p>
                                </div>
                            </div>
                        </div>

                        <!-- B2B MESSAGES AREA -->
                        <div class="flex-1 overflow-y-auto px-6 py-6 space-y-4" id="message-container">
                            <!-- Project Summary Card (Sama Seperti Seller, Tanpa Hijau Sage) -->
                            <div class="flex justify-start">
                                <div class="w-full max-w-[380px] bg-white rounded-2xl border border-[#EAE0D5] border-l-4 {{ $cardBorderAccent }} shadow-xs overflow-hidden">
                                    <div class="p-4 space-y-3">
                                        <!-- Top: Icon + Title + Status Badge -->
                                        <div class="flex items-start justify-between gap-2.5">
                                            <div class="flex items-start gap-2.5 min-w-0">
                                                <span class="w-8 h-8 rounded-lg bg-[#FAF1E8] border border-primary/20 text-primary flex items-center justify-center text-xs shrink-0 mt-0.5">
                                                    <i class="fa-solid fa-layer-group"></i>
                                                </span>
                                                <div class="min-w-0">
                                                    <h5 class="text-sm font-bold text-[#261911] leading-snug">{{ $activeRfq->project_name }}</h5>
                                                    <p class="text-[11px] text-gray-400 mt-0.5 tabular-nums" title="{{ $activeRfq->rfq_number }}">
                                                        Proyek #{{ $shortCode }}
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap shrink-0 {{ $rfqBadge['class'] }}">
                                                {{ $rfqBadge['label'] }}
                                            </span>
                                        </div>

                                        <!-- Middle: Clean Item Rows -->
                                        @if($rfqItems->isNotEmpty())
                                            <div class="border-t border-b border-[#F3ECE4] divide-y divide-[#F6F0E8] py-1">
                                                @foreach($rfqItems->take(3) as $item)
                                                    <div class="py-1.5 flex items-center justify-between gap-3 text-xs">
                                                        <span class="text-gray-700 font-medium truncate">{{ $item['name'] ?? 'Item Kustom' }}</span>
                                                        <span class="text-gray-500 font-semibold tabular-nums shrink-0">&times;{{ $item['qty'] ?? 1 }}</span>
                                                    </div>
                                                @endforeach
                                                @if($rfqItems->count() > 3)
                                                    <p class="pt-1.5 pb-0.5 text-[11px] text-gray-400">+{{ $rfqItems->count() - 3 }} item lainnya</p>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Bottom Total & Deadline Row -->
                                        @if($rfqAmount || $activeRfq->deadline)
                                            <div class="flex items-center justify-between gap-3 text-xs">
                                                @if($activeRfq->deadline)
                                                    <span class="inline-flex items-center gap-1.5 text-[11px] text-gray-400 tabular-nums">
                                                        <i class="fa-regular fa-calendar text-[10px]"></i>{{ $formatDateId($activeRfq->deadline) }}
                                                    </span>
                                                @else
                                                    <span class="text-[11px] text-gray-400">Nilai Proyek</span>
                                                @endif
                                                @if($rfqAmount)
                                                    <span class="text-sm font-bold text-primary tabular-nums">Rp {{ number_format((float) $rfqAmount, 0, ',', '.') }}</span>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Footer Action Bar -->
                                    <div class="px-4 py-2.5 bg-[#FAF5EF]/80 border-t border-[#F0E6DB] flex items-center justify-between gap-2 text-[11px] font-bold">
                                        <a href="{{ b2b_route('designer.b2b.negosiasi', $activeRfq) }}"
                                            class="group text-primary hover:text-primary-dark inline-flex items-center gap-1.5 transition-colors">
                                            <i class="fa-regular fa-file-lines text-[11px]"></i>
                                            <span>Detail Proyek</span>
                                            <i class="fa-solid fa-arrow-right text-[9px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                                        </a>
                                        @if($rfqOrder)
                                            <a href="{{ b2b_route('designer.b2b.milestone', $rfqOrder) }}"
                                                class="px-2.5 py-1 rounded-md bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 inline-flex items-center gap-1.5 transition-colors">
                                                <i class="fa-solid fa-list-check text-[10px]"></i>
                                                <span>Pantau Progres</span>
                                            </a>
                                        @elseif($activeRfq->status === 'QUOTED' && $rfqQuotation)
                                            <a href="{{ b2b_route('designer.b2b.quotation', $rfqQuotation) }}"
                                                class="px-2.5 py-1 rounded-md bg-primary/10 hover:bg-primary text-primary hover:text-white border border-primary/25 hover:border-primary inline-flex items-center gap-1.5 transition-colors">
                                                <i class="fa-solid fa-file-invoice-dollar text-[10px]"></i>
                                                <span>Tinjau &amp; DP</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @forelse($b2bMessages as $msg)
                                @php
                                    $mine = $msg->sender_id === Auth::id();
                                    $isSystem = str_starts_with($msg->message, '[Sistem]');
                                    $isProgressUpdate = str_starts_with($msg->message, '[Update Produksi]');
                                @endphp
                                <div class="flex {{ $isSystem ? 'justify-center' : ($mine ? 'justify-end' : 'justify-start') }}">
                                    <div class="{{ $isSystem ? 'max-w-md' : 'max-w-[68%]' }} space-y-1">
                                        @if($isSystem)
                                            <div class="px-4 py-2 text-xs font-medium text-amber-800 bg-amber-50 border border-amber-200/80 rounded-xl text-center">
                                                <i class="fa-solid fa-circle-info mr-1.5 text-amber-600"></i>{{ str_replace('[Sistem] ', '', $msg->message) }}
                                            </div>
                                        @elseif($isProgressUpdate)
                                            @php
                                                $rawUpdate = trim(str_replace('[Update Produksi]', '', $msg->message));
                                                $updateParts = explode(' | ', $rawUpdate, 2);
                                                $updateHeadline = $updateParts[0] ?? $rawUpdate;
                                                $updateNote = $updateParts[1] ?? null;
                                            @endphp
                                            <div class="bg-white border border-emerald-200 rounded-2xl overflow-hidden shadow-xs text-left max-w-[360px]">
                                                <div class="px-3.5 py-2 bg-emerald-50 border-b border-emerald-100 flex items-center gap-2 text-emerald-700">
                                                    <i class="fa-solid fa-circle-check text-xs shrink-0"></i>
                                                    <span class="text-[10px] font-bold uppercase tracking-wider">Update Progres Produksi</span>
                                                </div>
                                                <div class="p-3.5 space-y-1.5">
                                                    <p class="text-xs font-bold text-[#261911] leading-snug">{{ $updateHeadline }}</p>
                                                    @if($updateNote)
                                                        <p class="text-xs text-gray-600 leading-relaxed">{{ $updateNote }}</p>
                                                    @endif
                                                    @if($msg->attachment_url)
                                                        <a href="{{ asset('storage/' . $msg->attachment_url) }}" target="_blank" class="block pt-1">
                                                            <img src="{{ asset('storage/' . $msg->attachment_url) }}" alt="Bukti progres" class="rounded-xl max-h-44 object-cover border border-[#EAE0D5]">
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="px-4 py-3 text-sm leading-relaxed text-left {{ $mine ? 'bg-primary text-white rounded-2xl rounded-br-sm shadow-xs' : 'bg-white text-gray-800 rounded-2xl rounded-bl-sm border border-[#EAE0D5] shadow-xs' }}">
                                                @if($msg->attachment_url)
                                                    @php
                                                        $ext = pathinfo($msg->attachment_url, PATHINFO_EXTENSION);
                                                        $isImage = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    @endphp
                                                    <div class="mb-2">
                                                        @if($isImage)
                                                            <a href="{{ asset('storage/' . $msg->attachment_url) }}" target="_blank">
                                                                <img src="{{ asset('storage/' . $msg->attachment_url) }}" class="rounded-xl max-w-full h-auto border border-white/20">
                                                            </a>
                                                        @else
                                                            <a href="{{ asset('storage/' . $msg->attachment_url) }}" target="_blank"
                                                                class="flex items-center gap-2 p-2.5 {{ $mine ? 'bg-white/15' : 'bg-[#FAF5EF]' }} rounded-xl text-xs font-semibold">
                                                                <i class="fa-solid fa-file-lines"></i>
                                                                <span class="truncate">{{ basename($msg->attachment_url) }}</span>
                                                            </a>
                                                        @endif
                                                    </div>
                                                @endif
                                                <span>{{ $msg->message }}</span>
                                            </div>
                                        @endif

                                        <p class="text-[10px] font-medium text-gray-400 px-1 tabular-nums {{ $isSystem ? 'text-center' : ($mine ? 'text-right' : 'text-left') }}">
                                            @if(!$mine && !$isSystem) {{ $msg->sender->full_name ?? $activeWorkshopName }} &bull; @endif
                                            {{ $msg->created_at->format('H.i') }}
                                        </p>
                                    </div>
                                </div>
                            @empty
                                <div class="py-12 text-center">
                                    <p class="text-xs text-gray-400">Belum ada pesan. Mulai diskusi proyek dengan workshop.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- B2B UNIFIED COMPOSER -->
                        <div class="px-6 py-4 bg-white border-t border-[#EAE0D5] shrink-0">
                            <form action="{{ b2b_route('designer.b2b.negosiasi.message', $activeRfq) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                                @csrf
                                <input type="file" name="attachment" id="b2b-attachment" class="hidden"
                                    onchange="document.getElementById('b2b-attachment-preview').classList.remove('hidden'); document.getElementById('b2b-file-name').textContent = this.files[0].name;">

                                <div id="b2b-attachment-preview" class="hidden inline-flex items-center gap-2 bg-[#FAF1E8] px-3 py-1 rounded-lg border border-primary/25">
                                    <i class="fa-solid fa-paperclip text-[10px] text-primary"></i>
                                    <span id="b2b-file-name" class="text-xs text-primary font-semibold truncate max-w-[200px]"></span>
                                    <button type="button" onclick="document.getElementById('b2b-attachment').value=''; document.getElementById('b2b-attachment-preview').classList.add('hidden');" class="text-primary hover:text-red-500 cursor-pointer">
                                        <i class="fa-solid fa-xmark text-xs"></i>
                                    </button>
                                </div>

                                <div class="flex items-center gap-2 bg-[#FCFAF7] focus-within:bg-white border border-[#E5DDD5] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/15 rounded-2xl px-2.5 py-1.5 transition-all">
                                    <button type="button" onclick="document.getElementById('b2b-attachment').click()" title="Lampirkan file"
                                        class="w-9 h-9 rounded-xl text-gray-400 hover:text-primary hover:bg-[#FAF1E8] inline-flex items-center justify-center transition-colors shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-paperclip text-sm"></i>
                                    </button>
                                    <input type="text" name="message" required placeholder="Tulis pesan untuk mitra workshop..."
                                        class="flex-1 bg-transparent py-2 px-1 text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 outline-none" autocomplete="off">
                                    <button type="submit" title="Kirim pesan"
                                        class="w-9 h-9 bg-primary hover:bg-primary-dark text-white rounded-xl inline-flex items-center justify-center shadow-xs transition-colors shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-paper-plane text-xs"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="flex-1 flex flex-col items-center justify-center text-center p-10">
                            <div class="w-14 h-14 bg-white border border-[#EAE0D5] rounded-2xl flex items-center justify-center text-primary/50 mb-4 shadow-xs">
                                <i class="fa-solid fa-industry text-xl"></i>
                            </div>
                            <h3 class="text-base font-bold text-[#261911]">Pilih Diskusi Proyek</h3>
                            <p class="text-xs text-gray-500 mt-1 max-w-xs">Pilih proyek di daftar kiri untuk melihat percakapan dengan mitra workshop.</p>
                        </div>
                    @endif
                @endif
            </section>
        </div>
    </main>

    <script>
        const msgContainer = document.getElementById('message-container');
        if (msgContainer) {
            msgContainer.scrollTop = msgContainer.scrollHeight;
        }

        @if(isset($isFreeChat) && $isFreeChat)
            let timeLeft = {{ $timeLeft ?? 0 }};
            const timerElement = document.getElementById('countdown');
            const timerContainer = document.getElementById('designerTimerContainer');
            const messageInput = document.querySelector('input[name="message"]');
            const attachButton = document.querySelector('button[onclick*="chat-attachment"]');

            function updateTimer() {
                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    if (timerElement) timerElement.textContent = '00:00';
                    if (messageInput) messageInput.disabled = true;
                    if (attachButton) attachButton.disabled = true;
                    if (timerContainer) {
                        timerContainer.classList.remove('bg-[#FAF1E8]', 'border-primary/25', 'text-primary');
                        timerContainer.classList.add('bg-red-50', 'border-red-200', 'text-red-600');
                        timerContainer.innerHTML = '<i class="fa-solid fa-clock text-[11px]"></i> <span>Waktu Habis</span>';
                    }
                    return;
                }

                const minutes = Math.floor(timeLeft / 60);
                const seconds = Math.floor(timeLeft % 60);
                if (timerElement) {
                    timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                }

                if (timeLeft <= 60 && timerContainer) {
                    timerContainer.classList.remove('bg-[#FAF1E8]', 'border-primary/25', 'text-primary');
                    timerContainer.classList.add('bg-red-50', 'border-red-200', 'text-red-600', 'animate-pulse');
                }

                timeLeft--;
            }

            let timerInterval = null;
            if (timerElement) {
                timerInterval = setInterval(updateTimer, 1000);
                updateTimer();
            }
        @endif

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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Designer - Edit Portofolio</title>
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
        input[type="file"] { display: none; }
        .custom-scroll::-webkit-scrollbar { width: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 10px; }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('designer.partials.sidebar')

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        @include('designer.partials.header', ['title' => 'Edit Portofolio'])

        <form action="{{ route('designer.portfolio.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col">
            @csrf
            @method('PUT')

            @php
                $currentCategory = old('category', $portfolio->category ?? 'Residential');
                $presetCategories = ['Residential', 'Commercial', 'Hospitality'];
                $currentDuration = old('duration', $portfolio->duration);
                $presetDurations = ['1-3 Months', '1-6 Months', '1-9 Months', '1-12 Months'];
                $is360Checked = old('_token') ? (bool) old('is_360') : (bool) $portfolio->is_360;
                $portfolioImageSrc = $portfolio->image_url
                    ? storage_url($portfolio->image_url)
                    : null;
            @endphp

            <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-6xl w-full mx-auto space-y-6">

                <!-- Header Halaman -->
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('designer.portfolio.index') }}" aria-label="Kembali ke Kelola Portofolio" title="Kembali ke Kelola Portofolio"
                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Kelola Portofolio</p>
                        <h1 class="text-xl font-bold tracking-tight text-gray-900 leading-tight">Edit Portofolio</h1>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui foto dokumentasi atau detail informasi proyek portofolio Anda.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-xs space-y-1">
                        <p class="font-bold">Periksa kembali data yang diisi:</p>
                        <ul class="list-disc list-inside space-y-0.5 font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- KOLOM KIRI (5 KOLOM): FOTO PROYEK & PANORAMA 360 -->
                    <div class="lg:col-span-5 bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                        <div class="pb-4 border-b border-gray-100">
                            <h2 class="text-sm font-bold text-gray-900">Foto Proyek</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Format JPG atau PNG, ukuran maksimal 100 MB.</p>
                        </div>

                        <div>
                            <label id="drop-area" class="block w-full aspect-[4/3] bg-white border-2 @error('image') border-red-400 @else border-dashed border-gray-200 @enderror rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-primary/70 hover:bg-[#FAF5EF]/40 transition-colors group relative overflow-hidden">
                                <input type="file" name="image" accept="image/*" onchange="previewImage(this)">

                                @if($portfolioImageSrc)
                                    <img id="image-preview" src="{{ $portfolioImageSrc }}" alt="{{ $portfolio->title }}" class="absolute inset-0 w-full h-full object-cover">
                                    <span id="change-photo-badge" class="inline-flex absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/65 text-white text-[11px] font-semibold backdrop-blur-sm items-center gap-1.5">
                                        <i class="fa-solid fa-camera text-[10px]"></i>
                                        <span>Ganti Foto</span>
                                    </span>
                                    <div id="upload-placeholder" class="hidden text-center px-6">
                                        <div class="w-12 h-12 bg-[#FAF5EF] text-primary border border-[#E8D5B7] rounded-xl flex items-center justify-center mx-auto mb-3 text-lg group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-colors">
                                            <i class="fa-solid fa-camera"></i>
                                        </div>
                                        <p class="text-sm font-semibold text-gray-800">Klik untuk mengganti foto</p>
                                        <p class="text-xs text-gray-400 mt-0.5">Rasio lanskap atau panorama 360° disarankan</p>
                                    </div>
                                @else
                                    <img id="image-preview" alt="Pratinjau foto proyek" class="hidden absolute inset-0 w-full h-full object-cover">
                                    <span id="change-photo-badge" class="hidden absolute bottom-3 right-3 px-3 py-1.5 rounded-lg bg-black/65 text-white text-[11px] font-semibold backdrop-blur-sm items-center gap-1.5">
                                        <i class="fa-solid fa-camera text-[10px]"></i>
                                        <span>Ganti Foto</span>
                                    </span>
                                    <div id="upload-placeholder" class="text-center px-6">
                                        <div class="w-12 h-12 bg-[#FAF5EF] text-primary border border-[#E8D5B7] rounded-xl flex items-center justify-center mx-auto mb-3 text-lg group-hover:bg-primary group-hover:text-white group-hover:border-primary transition-colors">
                                            <i class="fa-solid fa-camera"></i>
                                        </div>
                                        <p class="text-sm font-semibold text-gray-800">Klik untuk memilih foto</p>
                                        <p class="text-xs text-gray-400 mt-0.5">Rasio lanskap atau panorama 360° disarankan</p>
                                    </div>
                                @endif
                            </label>
                            @error('image')
                                <p class="text-xs text-red-600 font-medium mt-2"><i class="fa-solid fa-circle-exclamation mr-1"></i>Format atau ukuran gambar tidak valid.</p>
                            @enderror
                        </div>

                        <!-- Toggle Panorama 360 -->
                        <div class="pt-5 border-t border-gray-100">
                            <label for="is_360" class="flex items-start justify-between gap-4 cursor-pointer select-none">
                                <div class="space-y-1">
                                    <span class="text-xs font-bold text-gray-900 flex items-center gap-2">
                                        <i class="fa-solid fa-vr-cardboard text-primary"></i>
                                        <span>Mode Panorama 360°</span>
                                    </span>
                                    <p class="text-xs text-gray-500 leading-relaxed">
                                        Aktifkan jika foto berformat panorama 360° (equirectangular) agar klien dapat melihat ruangan secara interaktif.
                                    </p>
                                </div>
                                <div class="relative shrink-0 mt-0.5">
                                    <input type="checkbox" name="is_360" id="is_360" value="1" {{ $is360Checked ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 rounded-full transition-colors duration-200 peer-checked:bg-primary"></div>
                                    <div class="absolute left-0.5 top-0.5 bg-white w-5 h-5 rounded-full transition-transform duration-200 shadow-sm peer-checked:translate-x-5"></div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- KOLOM KANAN (7 KOLOM): DETAIL PROYEK -->
                    <div class="lg:col-span-7 bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                        <div class="pb-4 border-b border-gray-100">
                            <h2 class="text-sm font-bold text-gray-900">Detail Proyek</h2>
                            <p class="text-xs text-gray-500 mt-0.5">Informasi utama yang tampil pada halaman portofolio Anda.</p>
                        </div>

                        <div class="space-y-4">
                            <div class="space-y-1.5">
                                <label for="title" class="block text-xs font-semibold text-gray-700">Judul Proyek <span class="text-red-500">*</span></label>
                                <input id="title" type="text" name="title" value="{{ old('title', $portfolio->title) }}" required
                                    placeholder="Contoh: Ruang Keluarga Skandinavia Modern"
                                    class="w-full h-11 bg-white border @error('title') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                @error('title')
                                    <p class="text-xs text-red-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>Judul proyek wajib diisi.</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="category" class="block text-xs font-semibold text-gray-700">Jenis Properti <span class="text-red-500">*</span></label>
                                    <div class="relative">
                                        <select id="category" name="category" required
                                            class="appearance-none w-full h-11 bg-white border border-gray-200 rounded-xl pl-4 pr-10 text-sm font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                            @if($currentCategory && !in_array($currentCategory, $presetCategories))
                                                <option value="{{ $currentCategory }}" selected>{{ $currentCategory }}</option>
                                            @endif
                                            <option value="Residential" {{ $currentCategory == 'Residential' ? 'selected' : '' }}>Hunian (Rumah, Apartemen, Kos)</option>
                                            <option value="Commercial" {{ $currentCategory == 'Commercial' ? 'selected' : '' }}>Komersial (Kantor, Toko, Klinik)</option>
                                            <option value="Hospitality" {{ $currentCategory == 'Hospitality' ? 'selected' : '' }}>Hotel, Vila &amp; Kafe</option>
                                        </select>
                                        <i class="fa-solid fa-chevron-down text-xs text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="budget" class="block text-xs font-semibold text-gray-700">Estimasi Anggaran <span class="text-red-500">*</span></label>
                                    <input id="budget" type="text" name="budget" value="{{ old('budget', $portfolio->budget) }}" required
                                        placeholder="Contoh: Rp50 jt – Rp100 jt"
                                        class="w-full h-11 bg-white border @error('budget') border-red-400 @else border-gray-200 @enderror rounded-xl px-4 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                    @error('budget')
                                        <p class="text-xs text-red-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="duration" class="block text-xs font-semibold text-gray-700">Estimasi Durasi <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <select id="duration" name="duration" required
                                        class="appearance-none w-full h-11 bg-white border @error('duration') border-red-400 @else border-gray-200 @enderror rounded-xl pl-4 pr-10 text-sm font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                        <option value="" disabled {{ !$currentDuration ? 'selected' : '' }}>Pilih durasi pengerjaan</option>
                                        @if($currentDuration && !in_array($currentDuration, $presetDurations))
                                            <option value="{{ $currentDuration }}" selected>{{ $currentDuration }}</option>
                                        @endif
                                        <option value="1-3 Months" {{ $currentDuration == '1-3 Months' ? 'selected' : '' }}>1–3 Bulan</option>
                                        <option value="1-6 Months" {{ $currentDuration == '1-6 Months' ? 'selected' : '' }}>1–6 Bulan</option>
                                        <option value="1-9 Months" {{ $currentDuration == '1-9 Months' ? 'selected' : '' }}>1–9 Bulan</option>
                                        <option value="1-12 Months" {{ $currentDuration == '1-12 Months' ? 'selected' : '' }}>1–12 Bulan</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down text-xs text-gray-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                </div>
                            </div>

                            <div class="space-y-1.5">
                                <label for="description" class="block text-xs font-semibold text-gray-700">Deskripsi Proyek <span class="text-red-500">*</span></label>
                                <textarea id="description" name="description" rows="4" required
                                    placeholder="Jelaskan konsep desain, material utama, dan ruang lingkup pengerjaan..."
                                    class="w-full bg-white border @error('description') border-red-400 @else border-gray-200 @enderror rounded-xl py-3 px-4 text-sm font-medium text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors resize-none custom-scroll">{{ old('description', $portfolio->description) }}</textarea>
                                @error('description')
                                    <p class="text-xs text-red-600 font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i>Deskripsi proyek wajib diisi.</p>
                                @enderror
                            </div>
                        </div>

                        <div class="pt-5 border-t border-gray-100 flex items-center justify-end gap-3">
                            <a href="{{ route('designer.portfolio.index') }}"
                                class="h-10 px-5 border border-gray-200 bg-white rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors inline-flex items-center justify-center">
                                Batal
                            </a>
                            <button type="submit"
                                class="h-10 px-6 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold shadow-sm transition-colors inline-flex items-center justify-center gap-2">
                                <i class="fa-solid fa-check text-[11px]"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </form>

        @include('partials.footer')
    </main>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('image-preview');
            const placeholder = document.getElementById('upload-placeholder');
            const badge = document.getElementById('change-photo-badge');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholder) placeholder.classList.add('hidden');
                    if (badge) {
                        badge.classList.remove('hidden');
                        badge.classList.add('inline-flex');
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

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

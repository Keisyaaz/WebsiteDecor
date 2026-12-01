<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Designer - Studio Identity</title>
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
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; }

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

        .switch { position: relative; display: inline-block; width: 44px; height: 22px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #E5E7EB; transition: .4s; border-radius: 20px; }
        .slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #B5733A; }
        input:checked + .slider:before { transform: translateX(22px); }

        .field-label { display: block; font-size: 0.75rem; line-height: 1rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem; }
        .field-input { width: 100%; background: #fff; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 0 1rem; height: 2.75rem; font-size: 0.875rem; font-weight: 500; color: #1F2937; outline: none; transition: border-color .2s; }
        .field-input:focus { border-color: #B5733A; box-shadow: 0 0 0 3px rgba(181, 115, 58, 0.12); }
        .field-input.has-error { border-color: #F87171; }
        textarea.field-input { height: auto; padding: 0.75rem 1rem; line-height: 1.6; }
        .tab-link { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 0.25rem; margin-right: 2rem; font-size: 0.75rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 2px solid transparent; color: #9CA3AF; }
        .tab-link:hover { color: #B5733A; }
        .tab-link.tab-active { color: #B5733A; border-bottom-color: #B5733A; }
    </style>
</head>
<body class="text-gray-800">

    <!-- SIDEBAR -->
    @include('designer.partials.sidebar')

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">

        <form id="settings-form" action="{{ route('designer.settings.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-w-0">
            @csrf

            @include('designer.partials.header', [
                'title' => 'Settings',
                'extra_action' => '<button type="submit" form="settings-form" class="bg-white text-primary h-9 px-4 sm:px-6 rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-sm hover:bg-white/90 transition-all">Save Profile</button>',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="max-w-6xl mx-auto space-y-6">

                    <!-- Judul Halaman -->
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Settings</p>
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight leading-tight">Studio Identity</h1>
                        <p class="text-xs text-gray-500 mt-1">Kelola identitas studio, status ketersediaan, dan tautan sosial Anda.</p>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-xs">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- TAB NAVIGATION -->
                    <div class="border-b border-gray-200">
                        <nav class="flex flex-wrap">
                            <a href="{{ route('designer.settings') }}" class="tab-link tab-active">Studio Info</a>
                            <a href="{{ route('designer.settings.bank') }}" class="tab-link">Bank &amp; Payout</a>
                        </nav>
                    </div>

                    <!-- BANNER & AVATAR -->
                    <section class="relative">
                        <div class="w-full h-44 sm:h-56 bg-gray-100 rounded-xl overflow-hidden group relative border border-gray-100 shadow-sm">
                            <img id="banner-preview" src="{{ $designer->banner_image ? asset('storage/' . $designer->banner_image) : 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1200' }}" class="w-full h-full object-cover" alt="Studio cover">
                            <label class="absolute inset-0 bg-black/25 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer">
                                <input type="file" name="banner_image" class="hidden" onchange="previewImage(this, 'banner-preview')">
                                <span class="bg-white/20 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-widest px-5 py-2.5 rounded-xl border border-white/30">Update Studio Cover</span>
                            </label>
                        </div>
                        <div class="absolute -bottom-10 left-6 sm:left-8 group">
                            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-white p-1.5 shadow-lg relative overflow-hidden">
                                <img id="avatar-preview" src="{{ $designer->designer_image ? asset('storage/' . $designer->designer_image) : 'https://ui-avatars.com/api/?name='.urlencode($designer->studio_name ?? Auth::user()->full_name).'&background=B5733A&color=fff' }}" class="w-full h-full rounded-xl object-cover" alt="Avatar studio">
                                <label class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all cursor-pointer">
                                    <input type="file" name="designer_image" class="hidden" onchange="previewImage(this, 'avatar-preview')">
                                    <i class="fa-solid fa-camera text-white text-lg"></i>
                                </label>
                            </div>
                        </div>
                    </section>

                    <!-- IDENTITY & STATUS -->
                    <div class="pt-10 grid grid-cols-12 gap-6">
                        <!-- KIRI: Identitas Studio -->
                        <div class="col-span-12 lg:col-span-7">
                            <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5 h-full">
                                <h2 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                    <i class="fa-solid fa-id-card text-primary text-xs"></i> Studio Identity
                                </h2>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="studio_name" class="field-label">Display Name <span class="text-red-500">*</span></label>
                                        <input type="text" id="studio_name" name="studio_name" value="{{ old('studio_name', $designer->studio_name) }}" class="field-input @error('studio_name') has-error @enderror">
                                        @error('studio_name') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="specialty" class="field-label">Specialization</label>
                                        <input type="text" id="specialty" name="specialty" value="{{ old('specialty', $designer->specialty) }}" placeholder="e.g. Expert in Living Room Design" class="field-input @error('specialty') has-error @enderror">
                                        @error('specialty') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="bio" class="field-label">Design Philosophy &amp; Bio</label>
                                    <textarea id="bio" name="bio" rows="5" class="field-input @error('bio') has-error @enderror">{{ old('bio', $designer->bio) }}</textarea>
                                    @error('bio') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="education" class="field-label">Education History</label>
                                        <textarea id="education" name="education" rows="4" placeholder="e.g. B.Arch from University of Indonesia" class="field-input @error('education') has-error @enderror">{{ old('education', $designer->education) }}</textarea>
                                        @error('education') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="awards" class="field-label">Awards &amp; Achievements</label>
                                        <textarea id="awards" name="awards" rows="4" placeholder="e.g. Best Interior Designer 2023" class="field-input @error('awards') has-error @enderror">{{ old('awards', $designer->awards) }}</textarea>
                                        @error('awards') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="instagram_url" class="field-label"><i class="fa-brands fa-instagram mr-1 text-gray-400"></i> Instagram URL</label>
                                        <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $designer->instagram_url) }}" placeholder="https://instagram.com/yourprofile" class="field-input @error('instagram_url') has-error @enderror">
                                        @error('instagram_url') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label for="linkedin_url" class="field-label"><i class="fa-brands fa-linkedin mr-1 text-gray-400"></i> LinkedIn URL</label>
                                        <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $designer->linkedin_url) }}" placeholder="https://linkedin.com/in/yourprofile" class="field-input @error('linkedin_url') has-error @enderror">
                                        @error('linkedin_url') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </section>
                        </div>

                        <!-- KANAN: Status & Jam Operasional -->
                        <div class="col-span-12 lg:col-span-5 space-y-6 flex flex-col">
                            <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                                <div class="flex justify-between items-center gap-4">
                                    <div>
                                        <h2 class="text-sm font-bold text-gray-900">Studio Status</h2>
                                        <p class="text-[11px] text-gray-500 mt-0.5">Tentukan apakah studio menerima proyek baru.</p>
                                    </div>
                                    <label class="switch shrink-0">
                                        <input type="checkbox" name="is_open" {{ $designer->is_open ? 'checked' : '' }}>
                                        <span class="slider"></span>
                                    </label>
                                </div>
                                <div id="status-box" class="p-5 {{ $designer->is_open ? 'bg-green-50 border-green-200 text-green-700' : 'bg-red-50 border-red-200 text-red-700' }} rounded-xl border transition-colors">
                                    <p id="status-text" class="text-xs font-bold">
                                        Currently: {{ $designer->is_open ? 'Open for Projects' : 'Closed for Projects' }}
                                    </p>
                                    <p id="status-subtext" class="text-[11px] font-medium mt-1.5 leading-relaxed">
                                        {{ $designer->is_open ? 'Klien bisa langsung kirim permintaan konsultasi.' : 'Maaf, untuk saat ini kami tidak menerima proyek baru.' }}
                                    </p>
                                </div>
                            </section>

                            <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                                <h2 class="text-sm font-bold text-gray-900">Operating Hours</h2>
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">From</p>
                                        <p class="text-base font-bold text-gray-900">09:00 AM</p>
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Until</p>
                                        <p class="text-base font-bold text-gray-900">06:00 PM</p>
                                    </div>
                                </div>
                                <p class="text-[11px] text-gray-400">Jam operasional studio yang tampil pada profil publik Anda.</p>
                            </section>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="h-10 px-5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold shadow-sm transition-colors inline-flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @include('partials.footer')
    </main>

    <script>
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

        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(previewId).src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Perbarui kartu status tanpa menunggu submit.
        var isOpenToggle = document.querySelector('input[name="is_open"]');
        if (isOpenToggle) {
            isOpenToggle.addEventListener('change', function() {
                const box = document.getElementById('status-box');
                const text = document.getElementById('status-text');
                const subtext = document.getElementById('status-subtext');

                if (this.checked) {
                    box.classList.remove('bg-red-50', 'border-red-200', 'text-red-700');
                    box.classList.add('bg-green-50', 'border-green-200', 'text-green-700');
                    text.innerText = 'Currently: Open for Projects';
                    subtext.innerText = 'Klien bisa langsung kirim permintaan konsultasi.';
                } else {
                    box.classList.remove('bg-green-50', 'border-green-200', 'text-green-700');
                    box.classList.add('bg-red-50', 'border-red-200', 'text-red-700');
                    text.innerText = 'Currently: Closed for Projects';
                    subtext.innerText = 'Maaf, untuk saat ini kami tidak menerima proyek baru.';
                }
            });
        }
    </script>
</body>
</html>

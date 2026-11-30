<header class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm text-white">
    <div class="flex items-center min-w-0">
        <button id="toggle-sidebar" type="button" class="hover:opacity-80 mr-3 sm:mr-4 flex items-center justify-center transition-transform active:scale-95 shrink-0">
            <i class="fa-solid fa-bars-staggered text-xl"></i>
        </button>
        <h2 class="font-bold text-xs uppercase tracking-widest leading-none truncate">{{ $title ?? 'Designer Portal' }}</h2>
    </div>

    <div class="flex items-center space-x-3 sm:space-x-6 shrink-0">
        @isset($extra_action)
            {!! $extra_action !!}
        @endisset

        <a href="{{ b2b_route('designer.dashboard') }}" class="flex items-center space-x-3 bg-white/10 px-3 py-1.5 rounded-xl border border-white/20 hover:bg-white/20 transition-all">
            <span class="text-[10px] font-bold uppercase tracking-widest hidden sm:block">{{ Auth::user()->full_name }}</span>
            <img src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->full_name).'&background=fff&color=B5733A' }}"
                 alt="{{ Auth::user()->full_name }}"
                 class="w-8 h-8 rounded-lg border-2 border-white/20 object-cover">
        </a>
    </div>
</header>

@once
    <script>
        // Halaman pemakai partial ini mendefinisikan window.toggleSidebar sendiri
        // di bagian bawah file. Tombol di atas baru diikat setelah definisi itu
        // tersedia, sehingga tidak menimpa perilaku halaman.
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('toggle-sidebar');

            if (!toggleBtn || toggleBtn.dataset.designerHeaderBound) {
                return;
            }

            toggleBtn.dataset.designerHeaderBound = '1';
            toggleBtn.addEventListener('click', function (event) {
                event.preventDefault();

                if (typeof window.toggleSidebar === 'function') {
                    window.toggleSidebar();
                }
            });
        });
    </script>
@endonce

@include('partials.typography')
<style>
    .nav-search-pill {
        background: #ffffff;
        border: 1px solid rgba(0, 0, 0, 0.08);
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04), 0 4px 12px rgba(0, 0, 0, 0.03);
        transition: border-color 200ms ease-out, box-shadow 200ms ease-out, background-color 200ms ease-out;
    }
    .nav-search-pill:hover {
        border-color: rgba(181, 115, 58, 0.28);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05), 0 8px 18px rgba(0, 0, 0, 0.05);
    }
    .nav-search-pill:focus-within,
    .nav-search-pill.is-open {
        background: #ffffff;
        border-color: #B5733A;
        box-shadow: 0 0 0 4px rgba(181, 115, 58, 0.12), 0 6px 20px rgba(0, 0, 0, 0.06);
    }
    .nav-search-pill input::placeholder {
        color: #9a9590;
    }
    .nav-search-pill:focus-within .nav-search-icon {
        color: #B5733A;
    }
    .nav-search-dropdown {
        opacity: 0;
        transform: translateY(6px);
        pointer-events: none;
        transition: opacity 180ms ease-out, transform 180ms ease-out;
    }
    .nav-search-dropdown.is-visible {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }
    @keyframes navSpin {
        to { transform: rotate(360deg); }
    }
    .nav-search-spinner {
        width: 15px;
        height: 15px;
        border: 1.75px solid rgba(181, 115, 58, 0.22);
        border-top-color: #B5733A;
        border-radius: 9999px;
        animation: navSpin 0.65s linear infinite;
    }
</style>

<header id="decor-main-navbar" class="bg-white/90 backdrop-blur-md border-b border-gray-100 sticky top-0 z-50 transition-shadow duration-300">
    <div class="content-container flex md:grid md:grid-cols-[1fr_auto_1fr] justify-between items-center py-3.5 px-6 mx-auto max-w-[1200px] gap-6">
        <div class="flex items-center gap-6 min-w-0">
            <a href="{{ route('homepage') }}" class="text-2xl font-black tracking-tighter uppercase text-primary hover:opacity-80 transition-all shrink-0">
                DECOR
            </a>

            <!-- Modern Pill Search Bar with Live Dropdown -->
            <div class="relative hidden lg:block w-full max-w-[265px]" id="decor-nav-search">
                <form action="{{ route('customer.catalog') }}" method="GET" id="decor-nav-search-form"
                    class="nav-search-pill flex items-center rounded-full h-10 px-3.5 gap-2.5 w-full">
                    <span class="shrink-0 flex items-center justify-center w-4 h-4">
                        <svg id="decor-search-svg" class="nav-search-icon w-4 h-4 text-[#78716c] transition-colors duration-200"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7.5"></circle>
                            <path d="m20 20-3.8-3.8"></path>
                        </svg>
                        <span id="decor-search-spinner" class="nav-search-spinner hidden" aria-hidden="true"></span>
                    </span>

                    <input type="text" name="search" id="decor-search-input" value="{{ request('search') }}"
                        placeholder="Cari sofa, lampu, atau desainer..." autocomplete="off"
                        class="bg-transparent border-none outline-none text-[12.5px] text-gray-800 w-full min-w-0 leading-none">

                    <button type="button" id="decor-search-clear" aria-label="Hapus pencarian"
                        class="hidden shrink-0 w-5 h-5 rounded-full text-gray-400 hover:text-gray-700 hover:bg-gray-100 flex items-center justify-center transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </form>

                <!-- Search Dropdown Panel -->
                <div id="decor-search-dropdown"
                    class="nav-search-dropdown absolute left-0 sm:w-[390px] top-[calc(100%+10px)] bg-white rounded-2xl border border-[#e7e5e4] shadow-[0_16px_44px_-12px_rgba(0,0,0,0.14),0_4px_12px_rgba(0,0,0,0.04)] overflow-hidden z-[60]">
                    <div id="decor-search-empty-state" class="p-4 space-y-4">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#78716c] mb-2.5">Pencarian Populer</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(['Sofa', 'Meja makan', 'Lampu gantung', 'Kayu jati', 'Japandi'] as $chip)
                                    <button type="button" data-search-chip="{{ $chip }}"
                                        class="px-3 py-1.5 rounded-full text-[11px] font-medium text-gray-700 bg-[#FAF7F4] border border-[#E3DCD6] hover:border-primary hover:text-primary hover:bg-primary/5 transition-all duration-150">
                                        {{ $chip }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div id="decor-search-featured-wrap">
                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#78716c] mb-2">Rekomendasi Produk</p>
                            <div id="decor-search-featured-list" class="space-y-1"></div>
                        </div>
                    </div>

                    <div id="decor-search-results-state" class="hidden">
                        <div id="decor-search-results-body" class="p-3 max-h-[340px] overflow-y-auto space-y-3"></div>
                        <a href="{{ route('customer.catalog') }}" id="decor-search-view-all"
                            class="flex items-center justify-between px-4 py-3 bg-[#FAF8F6] border-t border-gray-100 text-xs font-semibold text-primary hover:bg-primary/5 transition-colors">
                            <span id="decor-search-view-all-text">Lihat semua hasil</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <nav class="hidden md:flex items-center justify-self-center space-x-8 lg:space-x-10 text-[13px] font-medium text-gray-500 tracking-wide shrink-0">
            <a href="{{ route('customer.catalog') }}" class="hover:text-primary transition-all {{ request()->routeIs('customer.catalog', 'customer.product-detail') ? 'text-primary font-semibold' : '' }}">Collections</a>
            <a href="{{ route('customer.designers') }}" class="hover:text-primary transition-all {{ request()->routeIs('customer.designers', 'customer.designer.*') ? 'text-primary font-semibold' : '' }}">Designers</a>
            <a href="{{ route('customer.design-lab') }}" class="hover:text-primary transition-all {{ request()->routeIs('customer.design-lab', 'design-lab') ? 'text-primary font-semibold' : '' }}">AI Studio</a>
        </nav>

        <div class="flex items-center justify-self-end space-x-5 lg:space-x-6 justify-end shrink-0">
            @auth
                <div class="flex items-center gap-4 border-r pr-5 border-gray-100">
                    <div class="text-right hidden sm:block">
                        <p class="text-[9px] uppercase tracking-widest text-gray-400 font-bold leading-none mb-1">Welcome back</p>
                        <p class="text-xs font-bold text-primary capitalize">{{ Auth::user()->full_name }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors" title="Logout">
                            <i class="fa-solid fa-power-off text-sm"></i>
                        </button>
                    </form>
                </div>
                <a href="{{ route('customer.cart') }}" class="text-primary hover:scale-110 transition-transform">
                    <i class="fa-solid fa-bag-shopping text-lg"></i>
                </a>
                <div class="w-9 h-9 rounded-md overflow-hidden border border-gray-200 cursor-pointer hover:border-primary transition-all">
                    <a href="{{ route('customer.profile') }}" class="block w-full h-full">
                        <img src="{{ Auth::user()->avatar_url }}" class="w-full h-full bg-slate-100 object-cover">
                    </a>
                </div>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="text-[11px] font-bold text-gray-600 uppercase tracking-widest hover:text-primary transition-colors">Login</a>
                <a href="{{ route('role.selection') }}" class="text-[11px] font-bold text-white uppercase tracking-widest bg-primary px-5 py-2.5 rounded-full hover:bg-opacity-90 transition-all shadow-md shadow-primary/20">Join Us</a>
            @endguest
        </div>
    </div>
</header>

<script>
(function () {
    if (window.__decorNavSearchInit) return;
    window.__decorNavSearchInit = true;

    const mainNav = document.getElementById('decor-main-navbar');
    window.addEventListener('scroll', () => {
        if (!mainNav) return;
        mainNav.classList.toggle('shadow-sm', window.scrollY > 16);
        closeDropdown();
    }, { passive: true });

    const kbdHint = document.getElementById('decor-search-kbd');
    if (kbdHint) {
        const isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent);
        kbdHint.textContent = isMac ? 'âŒ˜K' : 'Ctrl K';
    }

    const catalogBaseUrl = @json(route('customer.catalog'));
    const suggestUrl = @json(route('customer.search.suggest'));

    // Data awal (panel "populer") diambil sekali lewat endpoint, bukan di setiap page load.
    let products = [];
    let designers = [];
    let featuredLoaded = false;
    let featuredRequest = null;
    let suggestController = null;
    let suggestRequestId = 0;

    const wrap = document.getElementById('decor-nav-search');
    const form = document.getElementById('decor-nav-search-form');
    const input = document.getElementById('decor-search-input');
    const clearBtn = document.getElementById('decor-search-clear');
    const searchSvg = document.getElementById('decor-search-svg');
    const spinner = document.getElementById('decor-search-spinner');
    const dropdown = document.getElementById('decor-search-dropdown');
    const emptyState = document.getElementById('decor-search-empty-state');
    const featuredWrap = document.getElementById('decor-search-featured-wrap');
    const featuredList = document.getElementById('decor-search-featured-list');
    const resultsState = document.getElementById('decor-search-results-state');
    const resultsBody = document.getElementById('decor-search-results-body');
    const viewAllLink = document.getElementById('decor-search-view-all');
    const viewAllText = document.getElementById('decor-search-view-all-text');

    if (!wrap || !input || !dropdown) return;

    function esc(str) {
        return String(str || '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    }

    function renderProductRow(p) {
        return `
            <a href="${esc(p.url)}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#FAF7F4] transition-colors group">
                <img src="${esc(p.thumb)}" alt="${esc(p.name)}" class="w-11 h-11 rounded-lg object-cover bg-gray-100 border border-gray-100 shrink-0">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-gray-900 group-hover:text-primary transition-colors truncate">${esc(p.name)}</p>
                    <p class="text-[10.5px] text-[#78716c] truncate mt-0.5">${esc(p.meta)}</p>
                </div>
                <span class="text-[11px] font-bold text-primary shrink-0">${esc(p.price)}</span>
            </a>
        `;
    }

    function renderDesignerRow(d) {
        return `
            <a href="${esc(d.url)}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-[#FAF7F4] transition-colors group">
                <img src="${esc(d.thumb)}" alt="${esc(d.name)}" class="w-9 h-9 rounded-full object-cover border border-secondary shrink-0">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-gray-900 group-hover:text-primary transition-colors truncate">${esc(d.name)}</p>
                    <p class="text-[10.5px] text-[#78716c] truncate">${esc(d.meta)}</p>
                </div>
                <span class="text-[10px] font-semibold text-primary bg-primary/10 px-2 py-0.5 rounded-full shrink-0">Desainer</span>
            </a>
        `;
    }

    if (featuredList) {
        featuredList.innerHTML = '';
    }

    function loadFeatured() {
        if (featuredLoaded || featuredRequest) return featuredRequest;

        featuredRequest = fetch(`${suggestUrl}?q=`, { headers: { 'Accept': 'application/json' } })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (!data) return;
                featuredLoaded = true;
                if (featuredList) featuredList.innerHTML = (data.featured || []).map(renderProductRow).join('');
                if (featuredWrap) featuredWrap.classList.toggle('hidden', !(data.featured || []).length);
            })
            .catch(() => {
                if (featuredWrap) featuredWrap.classList.add('hidden');
            })
            .finally(() => {
                featuredRequest = null;
            });

        return featuredRequest;
    }

    function fetchSuggest(query) {
        if (suggestController) suggestController.abort();
        suggestController = new AbortController();
        const requestId = ++suggestRequestId;

        setLoading(true);

        return fetch(`${suggestUrl}?q=${encodeURIComponent(query)}`, {
            headers: { 'Accept': 'application/json' },
            signal: suggestController.signal,
        })
            .then(res => res.ok ? res.json() : Promise.reject(new Error('request failed')))
            .then(data => {
                if (requestId !== suggestRequestId) return;
                products = data.products || [];
                designers = data.designers || [];
                renderResults(query);
            })
            .catch(error => {
                if (error.name === 'AbortError' || requestId !== suggestRequestId) return;
                products = [];
                designers = [];
                renderResults(query);
            })
            .finally(() => {
                if (requestId === suggestRequestId) setLoading(false);
            });
    }

    function updateControls() {
        const hasVal = input.value.trim().length > 0;
        if (clearBtn) clearBtn.classList.toggle('hidden', !hasVal);
        if (kbdHint) kbdHint.classList.toggle('xl:inline-flex', !hasVal);
    }

    function setLoading(isLoading) {
        if (searchSvg) searchSvg.classList.toggle('hidden', isLoading);
        if (spinner) spinner.classList.toggle('hidden', !isLoading);
    }

    function openDropdown() {
        dropdown.classList.add('is-visible');
        form.classList.add('is-open');
    }

    function closeDropdown() {
        dropdown.classList.remove('is-visible');
        form.classList.remove('is-open');
    }

    function renderResults(query) {
        const q = query.trim().toLowerCase();
        if (!q) {
            emptyState.classList.remove('hidden');
            resultsState.classList.add('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        resultsState.classList.remove('hidden');

        const matchedProducts = products.slice(0, 4);
        const matchedDesigners = designers.slice(0, 2);

        let html = '';
        if (matchedProducts.length) {
            html += `<div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#78716c] px-2 mb-1.5">Produk</p><div class="space-y-0.5">${matchedProducts.map(renderProductRow).join('')}</div></div>`;
        }
        if (matchedDesigners.length) {
            html += `<div><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#78716c] px-2 mb-1.5">Desainer Interior</p><div class="space-y-0.5">${matchedDesigners.map(renderDesignerRow).join('')}</div></div>`;
        }
        if (!html) {
            html = `<div class="py-6 px-3 text-center">
                <p class="text-xs font-semibold text-gray-800">Tidak ada hasil langsung untuk "${esc(query.trim())}"</p>
                <p class="text-[11px] text-[#78716c] mt-1">Tekan Enter untuk mencari di seluruh katalog DECOR.</p>
            </div>`;
        }

        resultsBody.innerHTML = html;
        if (viewAllLink) viewAllLink.href = `${catalogBaseUrl}?search=${encodeURIComponent(query.trim())}`;
        if (viewAllText) viewAllText.textContent = `Lihat semua hasil untuk "${query.trim()}"`;
    }

    let searchDebounce = null;
    input.addEventListener('focus', () => {
        updateControls();
        loadFeatured();
        renderResults(input.value);
        openDropdown();
    });

    input.addEventListener('input', () => {
        updateControls();
        openDropdown();
        clearTimeout(searchDebounce);
        const val = input.value;
        if (!val.trim()) {
            if (suggestController) suggestController.abort();
            setLoading(false);
            products = [];
            designers = [];
            renderResults('');
            return;
        }
        searchDebounce = setTimeout(() => fetchSuggest(val), 250);
    });

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            input.value = '';
            if (suggestController) suggestController.abort();
            setLoading(false);
            updateControls();
            products = [];
            designers = [];
            renderResults('');
            input.focus();
        });
    }

    wrap.querySelectorAll('[data-search-chip]').forEach(btn => {
        btn.addEventListener('click', () => {
            const term = btn.getAttribute('data-search-chip') || '';
            input.value = term;
            updateControls();
            clearTimeout(searchDebounce);
            fetchSuggest(term);
            input.focus();
        });
    });

    document.addEventListener('click', (e) => {
        if (!wrap.contains(e.target)) closeDropdown();
    });

    document.addEventListener('keydown', (e) => {
        const tag = (document.activeElement && document.activeElement.tagName) || '';
        const isTyping = ['INPUT', 'TEXTAREA', 'SELECT'].includes(tag) || (document.activeElement && document.activeElement.isContentEditable);

        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            input.focus();
            input.select();
            openDropdown();
        } else if (e.key === '/' && !isTyping) {
            e.preventDefault();
            input.focus();
            openDropdown();
        } else if (e.key === 'Escape' && dropdown.classList.contains('is-visible')) {
            closeDropdown();
            input.blur();
        }
    });

    loadFeatured();
    updateControls();
})();
</script>

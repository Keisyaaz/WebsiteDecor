@php
    $site_name = "DECOR";
    
    // Inisialisasi hitungan
    $subtotal = 0;
    $stockIssue = false;
    $stockIssueNames = [];
    $selectedCount = 0;
    $selectableCount = 0;
    $allSelected = false;
    $storeGroups = collect();
    if($cart && $cart->cartItems) {
        foreach ($cart->cartItems as $item) {
            $itemStock = (int) ($item->product->stock ?? 0);
            if($itemStock > 0) {
                $selectableCount++;
            }
            // Tandai item terpilih yang stoknya tidak mencukupi
            if($item->is_selected && $itemStock < (int) $item->quantity) {
                $stockIssue = true;
                $stockIssueNames[] = $item->product->name;
            }
            // Hanya hitung yang dicentang (is_selected)
            if($item->is_selected) {
                $selectedCount++;
                $subtotal += ($item->product->price * $item->quantity);
            }
        }

        $allSelected = $selectableCount > 0
            && $cart->cartItems->filter(fn($item) => (int) ($item->product->stock ?? 0) > 0)
                ->every(fn($item) => (bool) $item->is_selected);

        // Kelompokkan item per toko/seller seperti marketplace
        $storeGroups = $cart->cartItems
            ->groupBy(fn($item) => $item->product->seller_id ?? 0)
            ->map(function ($items) {
                $selectableItems = $items->filter(fn($item) => (int) ($item->product->stock ?? 0) > 0);
                $selectedItems = $items->filter(fn($item) => (bool) $item->is_selected);

                return [
                    'seller' => $items->first()->product->seller,
                    'items' => $items,
                    'selected_count' => $selectedItems->count(),
                    'selectable_count' => $selectableItems->count(),
                    'selected_subtotal' => $selectedItems->sum(fn($item) => $item->product->price * $item->quantity),
                    'all_selected' => $selectableItems->isNotEmpty()
                        && $selectableItems->every(fn($item) => (bool) $item->is_selected),
                ];
            });
    }

    // Biaya tambahan (Contoh Rp 150.000)
    $shipping = $subtotal > 0 ? 150000 : 0; 
    $taxes = $subtotal * 0.11; // PPN 11%
    $total_amount = $subtotal + $shipping + $taxes;
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Curation — {{ $site_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        secondary: '#E3DCD6',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #ffffff; }
        .content-container { max-width: 1200px; margin: 0 auto; }
        .custom-checkbox { accent-color: #B5733A; width: 18px; height: 18px; cursor: pointer; }
    </style>
</head>
<body class="text-gray-800">

    @include('customer.partials.navbar')

    @include('customer.partials.flash')

    <main class="py-12 content-container px-6">
        <header class="mb-12">
            <h1 class="text-5xl font-bold tracking-tight mb-2">Your Cart</h1>
            <span class="text-[10px] uppercase tracking-[0.2em] text-gray-400 font-bold">
                {{ $selectedCount }} of {{ $cart ? $cart->cartItems->count() : 0 }} Pieces Selected
                @if($storeGroups->count() > 0)
                    &middot; {{ $storeGroups->count() }} Toko
                @endif
            </span>
        </header>

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_380px] gap-16">
            <section class="space-y-10">
                @if($cart && $cart->cartItems->count() > 0)
                    <form action="{{ route('customer.cart.toggle-all') }}" method="POST"
                          class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 pb-5">
                        @csrf
                        @method('PATCH')
                        <label class="flex items-center gap-3 cursor-pointer select-none">
                            <input type="hidden" name="is_selected" value="0">
                            <input type="checkbox" name="is_selected" value="1" class="custom-checkbox"
                                   onchange="this.form.submit()"
                                   {{ $selectableCount === 0 ? 'disabled' : '' }}
                                   {{ $allSelected ? 'checked' : '' }}>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-gray-800">Pilih Semua Toko</span>
                        </label>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">
                            {{ $selectedCount }} dipilih &middot; {{ $selectableCount }} tersedia
                        </span>
                    </form>

                    @foreach ($storeGroups as $sellerId => $group)
                    @php
                        $seller = $group['seller'];
                        $storeName = $seller->store_name ?? 'Toko Dekor';
                        $storeUrl = ($seller && $seller->status === 'approved')
                            ? route('customer.store', $seller->id)
                            : null;
                    @endphp
                    <div class="border border-gray-200 rounded-2xl overflow-hidden">
                        {{-- Header toko --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-gray-50/70 px-5 py-4 border-b border-gray-200">
                            <div class="flex items-center gap-3">
                                <form action="{{ route('customer.cart.toggle-all') }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="is_selected" value="0">
                                    @if($sellerId)
                                        <input type="hidden" name="seller_id" value="{{ $sellerId }}">
                                    @endif
                                    <input type="checkbox" name="is_selected" value="1" class="custom-checkbox"
                                           onchange="this.form.submit()"
                                           title="Pilih semua item dari toko ini"
                                           {{ $group['selectable_count'] === 0 ? 'disabled' : '' }}
                                           {{ $group['all_selected'] ? 'checked' : '' }}>
                                </form>
                                <{{ $storeUrl ? 'a' : 'div' }}
                                    @if($storeUrl) href="{{ $storeUrl }}" @endif
                                    class="flex items-center gap-2.5 {{ $storeUrl ? 'group/store' : '' }}">
                                    <span class="w-8 h-8 rounded-full bg-white border border-gray-200 flex items-center justify-center text-primary text-xs {{ $storeUrl ? 'group-hover/store:border-primary/40' : '' }} transition-colors">
                                        <i class="fa-solid fa-store"></i>
                                    </span>
                                    <span>
                                        <span class="block text-sm font-bold text-gray-800 {{ $storeUrl ? 'group-hover/store:text-primary' : '' }} transition-colors">{{ $storeName }}</span>
                                        <span class="block text-[9px] uppercase tracking-widest text-gray-400 font-bold">
                                            {{ $group['selected_count'] }} dari {{ $group['items']->count() }} item dipilih
                                        </span>
                                    </span>
                                </{{ $storeUrl ? 'a' : 'div' }}>
                            </div>
                            <div class="text-right">
                                <span class="block text-[9px] uppercase tracking-widest text-gray-400 font-bold">Subtotal Toko</span>
                                <span class="text-sm font-bold text-primary">Rp {{ number_format($group['selected_subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="px-5 divide-y divide-gray-100">
                            @foreach ($group['items'] as $item)
                            @php
                                $itemStock = (int) ($item->product->stock ?? 0);
                                $isOutOfStock = $itemStock <= 0;
                            @endphp
                            <div class="flex flex-col md:flex-row items-start md:items-center gap-6 py-6">
                                <div class="flex items-center h-full pt-1">
                                    <form action="{{ route('customer.cart.toggle', $item->id) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_selected" value="0">
                                        <input type="checkbox" name="is_selected" value="1" class="custom-checkbox"
                                               onchange="this.form.submit()"
                                               {{ $isOutOfStock ? 'disabled' : '' }}
                                               {{ $item->is_selected ? 'checked' : '' }}>
                                    </form>
                                </div>

                                <div class="flex flex-1 flex-col md:flex-row gap-8 w-full">
                                    <img src="{{ $item->product->images->first()->img_url ?? 'https://via.placeholder.com/400' }}"
                                         class="w-full md:w-44 h-44 object-cover rounded-lg bg-gray-50 {{ $isOutOfStock ? 'opacity-60' : '' }}" alt="{{ $item->product->name }}">

                                    <div class="flex-1 flex flex-col justify-between">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                                <h2 class="text-xl font-bold {{ $isOutOfStock ? 'text-gray-400' : '' }}">{{ $item->product->name }}</h2>
                                                @if($isOutOfStock)
                                                    <span class="text-[9px] font-black uppercase tracking-wider text-red-600 bg-red-50 px-2 py-1 rounded-full">Stok Habis</span>
                                                @elseif($itemStock <= 5)
                                                    <span class="text-[9px] font-black uppercase tracking-wider text-amber-600 bg-amber-50 px-2 py-1 rounded-full">Sisa {{ $itemStock }}</span>
                                                @else
                                                    <span class="text-[9px] font-black uppercase tracking-wider text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Stok {{ $itemStock }}</span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-400">{{ $item->product->category->name ?? 'Furniture' }}</p>
                                            @if($item->is_selected && $itemStock < (int) $item->quantity)
                                                <p class="text-[11px] text-red-500 font-semibold mt-2">Jumlah melebihi stok tersedia. Kurangi jumlahnya untuk melanjutkan.</p>
                                            @endif
                                        </div>

                                        <div class="flex items-center gap-6 mt-4">
                                            <div class="flex items-center gap-4 bg-gray-50 px-4 py-2 rounded">
                                                <form action="{{ route('customer.cart.decrement', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="hover:text-primary transition-colors focus:outline-none">−</button>
                                                </form>

                                                <span class="text-sm font-medium">{{ sprintf("%02d", $item->quantity) }}</span>

                                                <form action="{{ route('customer.cart.increment', $item->id) }}" method="POST" class="m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="hover:text-primary transition-colors focus:outline-none {{ $item->quantity >= $itemStock ? 'opacity-30 cursor-not-allowed' : '' }}" {{ $item->quantity >= $itemStock ? 'disabled' : '' }}>+</button>
                                                </form>
                                            </div>

                                            <form action="{{ route('customer.cart.remove', $item->id) }}" method="POST" class="m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-[10px] uppercase tracking-widest font-bold text-gray-300 hover:text-red-500 transition-colors focus:outline-none">✕ Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-lg font-bold {{ $isOutOfStock ? 'text-gray-400' : 'text-primary' }}">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-20 bg-gray-50 rounded-2xl">
                        <p class="text-gray-400 mb-4">Your curation is empty.</p>
                        <a href="{{ route('customer.catalog') }}" class="text-primary font-bold text-sm underline underline-offset-4 hover:opacity-80 transition-opacity">Explore Collections</a>
                    </div>
                @endif
            </section>

            <aside>
                <div class="bg-gray-50 p-8 rounded-2xl sticky top-28">
                    <h3 class="text-lg font-bold mb-8">Order Summary</h3>
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between text-xs uppercase tracking-wider text-gray-500">
                            <span>Subtotal</span>
                            <!-- Ubah ke format Rupiah -->
                            <span class="font-bold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs uppercase tracking-wider text-gray-500">
                            <span>Shipping</span>
                            <!-- Ubah ke format Rupiah -->
                            <span class="font-bold text-gray-900">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-xs uppercase tracking-wider text-gray-500">
                            <span>PPN (11%)</span>
                            <!-- Ubah ke format Rupiah -->
                            <span class="font-bold text-gray-900">Rp {{ number_format($taxes, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 pt-8 flex justify-between items-end mb-8">
                        <span class="text-sm uppercase font-bold tracking-widest">Total Amount</span>
                        <!-- Ubah ke format Rupiah -->
                        <span class="text-2xl font-bold text-primary">Rp {{ number_format($total_amount, 0, ',', '.') }}</span>
                    </div>

                    @if($stockIssue)
                        <div class="flex items-start gap-3 bg-red-50 border border-red-100 rounded-xl px-4 py-3 mb-6">
                            <i class="fa-solid fa-circle-exclamation text-red-500 text-sm mt-0.5"></i>
                            <p class="text-[11px] text-red-600 leading-relaxed font-medium">Beberapa item melebihi stok
                                tersedia ({{ implode(', ', $stockIssueNames) }}). Sesuaikan jumlah atau hapus item
                                tersebut sebelum checkout.</p>
                        </div>
                    @endif

                    <a href="{{ route('customer.checkout') }}" class="block w-full">
                        <button class="w-full bg-primary text-white py-5 rounded-sm text-xs font-bold uppercase tracking-widest transition shadow-lg shadow-primary/20 {{ ($subtotal == 0 || $stockIssue) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-opacity-90' }}" {{ ($subtotal == 0 || $stockIssue) ? 'disabled' : '' }}>
                            Proceed to Checkout
                        </button>
                    </a>
                </div>
            </aside>
        </div>
    </main>

 @include('customer.partials.footer')

</body>
</html>
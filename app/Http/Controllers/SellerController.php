<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Seller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductImage;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Voucher;
use App\Models\Support;
use App\Models\B2bOrder;
use Barryvdh\DomPDF\Facade\Pdf;

class SellerController extends Controller
{
    // ==========================================
    // 1. DASHBOARD & MENU LAINNYA
    // ==========================================

    public function dashboard(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();
        $selectedYear = $request->get('year', date('Y'));

        // 1. Total Produk Aktif
        $totalProducts = Product::where('seller_id', $seller->id)->count();

        // 2. Pesanan Pending (Status 'pending' atau 'unpaid')
        $newOrdersCount = Order::whereHas('orderItems.product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->whereIn('status', ['pending', 'unpaid'])->count();

        // 3. Estimasi Pendapatan (Pesanan reguler diproses ke atas + Proyek B2B yang sudah dicairkan Admin)
        $retailRevenue = OrderItem::whereHas('product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->whereHas('order', function ($q) {
            $q->whereIn('status', ['processing', 'shipped', 'delivered', 'completed']);
        })->sum(DB::raw('price * quantity'));

        $b2bPaidRevenue = B2bOrder::whereHas('rfq', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->where('payout_status', B2bOrder::PAYOUT_PAID)->sum('total_amount');

        $estimatedRevenue = (float) $retailRevenue + (float) $b2bPaidRevenue;

        // 4. Rating Toko (Rata-rata review produk)
        $averageRating = Review::whereHas('product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->avg('rating') ?: 0;

        // 5. Data Chart (Januari sampai Desember pada tahun terpilih)
        $months = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
        $revenueData = [];
        
        for ($m = 1; $m <= 12; $m++) {
            $start = "$selectedYear-" . str_pad($m, 2, '0', STR_PAD_LEFT) . "-01 00:00:00";
            $end = date("Y-m-t 23:59:59", strtotime($start));

            $rev = OrderItem::whereHas('product', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->whereHas('order', function ($q) use ($start, $end) {
                $q->whereIn('status', ['processing', 'shipped', 'delivered', 'completed'])
                    ->whereBetween('created_at', [$start, $end]);
            })->sum(DB::raw('price * quantity'));

            $b2bRev = B2bOrder::whereHas('rfq', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->where('payout_status', B2bOrder::PAYOUT_PAID)
                ->whereRaw('COALESCE(payout_paid_at, updated_at) BETWEEN ? AND ?', [$start, $end])
                ->sum('total_amount');

            $revenueData[] = (float) $rev + (float) $b2bRev;
        }

        // Ambil daftar tahun dari order (untuk filter) + Tambahkan minimal 3 tahun terakhir
        $dbYears = Order::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->toArray();
            
        $currentYear = (int)date('Y');
        $defaultYears = [$currentYear, $currentYear - 1, $currentYear - 2];
        
        $availableYears = array_unique(array_merge($dbYears, $defaultYears));
        rsort($availableYears); // Urutkan dari yang terbaru

        // 6. Pesanan Terbaru
        $recentOrders = Order::whereHas('orderItems.product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->with(['customer.user'])
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact(
            'seller',
            'totalProducts',
            'newOrdersCount',
            'estimatedRevenue',
            'averageRating',
            'months',
            'revenueData',
            'recentOrders',
            'selectedYear',
            'availableYears'
        ));
    }

    private function buildReportQuery(Request $request, Seller $seller, string $startDate, string $endDate)
    {
        $query = OrderItem::whereHas('product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->whereHas('order', function ($q) use ($startDate, $endDate) {
            $q->where('status', 'completed')
                ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        })->with(['order.customer.user', 'product.category']);

        if ($request->filled('category_id')) {
            $categoryId = (int) $request->input('category_id');
            $query->whereHas('product', function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            });
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $cleanId = preg_replace('/[^0-9]/', '', $search);

            $query->where(function ($q) use ($search, $cleanId) {
                $q->whereHas('product', function ($qProd) use ($search) {
                    $qProd->where('name', 'like', "%{$search}%");
                })->orWhereHas('order', function ($qOrder) use ($search, $cleanId) {
                    $qOrder->where('return_code', 'like', "%{$search}%")
                        ->orWhereHas('customer.user', function ($qUser) use ($search) {
                            $qUser->where('full_name', 'like', "%{$search}%");
                        });

                    if ($cleanId !== '') {
                        $qOrder->orWhere('id', (int) $cleanId);
                    }
                });
            });
        }

        return $query;
    }

    public function reportIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        $search = $request->get('search', '');
        $categoryId = $request->get('category_id', '');

        if ($startDate > $endDate) {
            return redirect()->route('seller.reports', array_filter([
                'start_date' => $endDate,
                'end_date' => $endDate,
                'search' => $search,
                'category_id' => $categoryId,
            ]))->with('warning', 'Periode tidak valid: Dari Tanggal tidak boleh melebihi Sampai Tanggal. Tanggal telah disesuaikan.');
        }

        $categoryIds = \App\Models\Product::where('seller_id', $seller->id)
            ->whereNotNull('category_id')
            ->distinct()
            ->pluck('category_id');
        $categories = \App\Models\Category::whereIn('id', $categoryIds)->orderBy('name')->get();

        $baseQuery = $this->buildReportQuery($request, $seller, $startDate, $endDate);

        $allTransactions = (clone $baseQuery)->latest()->get();
        $transactions = (clone $baseQuery)->latest()->paginate(5)->withQueryString();

        $b2bPaidOrders = collect();
        if (!$request->filled('category_id')) {
            $b2bQuery = B2bOrder::whereHas('rfq', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->where('payout_status', B2bOrder::PAYOUT_PAID)
                ->whereRaw('COALESCE(payout_paid_at, updated_at) BETWEEN ? AND ?', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

            if ($request->filled('search')) {
                $s = trim((string) $request->input('search'));
                $b2bQuery->where(function ($q) use ($s) {
                    $q->where('order_number', 'like', "%{$s}%")
                        ->orWhereHas('rfq', fn ($rq) => $rq->where('project_name', 'like', "%{$s}%"));
                });
            }

            $b2bPaidOrders = $b2bQuery->get();
        }

        $totalRevenue = (float) $allTransactions->sum(fn($item) => $item->price * $item->quantity)
            + (float) $b2bPaidOrders->sum('total_amount');

        $newOrdersCount = 0; // Transactions are now filtered to completed only

        $orderCount = $allTransactions->groupBy('order_id')->count() + $b2bPaidOrders->count();
        $averageOrder = $orderCount > 0 ? $totalRevenue / $orderCount : 0;

        return view('seller.reports', compact(
            'transactions',
            'totalRevenue',
            'newOrdersCount',
            'averageOrder',
            'orderCount',
            'startDate',
            'endDate',
            'categories',
            'search',
            'categoryId'
        ));
    }

    public function downloadReport(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->endOfMonth()->toDateString());
        if ($startDate > $endDate) {
            [$startDate, $endDate] = [$endDate, $startDate];
        }
        $search = trim((string) $request->get('search', ''));
        $selectedCategoryName = $request->filled('category_id')
            ? \App\Models\Category::where('id', (int) $request->input('category_id'))->value('name')
            : null;

        $transactions = $this->buildReportQuery($request, $seller, $startDate, $endDate)
            ->latest()
            ->get();

        $b2bPaidSum = !$request->filled('category_id')
            ? (float) B2bOrder::whereHas('rfq', fn ($q) => $q->where('seller_id', $seller->id))
                ->where('payout_status', B2bOrder::PAYOUT_PAID)
                ->whereRaw('COALESCE(payout_paid_at, updated_at) BETWEEN ? AND ?', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum('total_amount')
            : 0.0;

        $totalRevenue = (float) $transactions->sum(fn($item) => $item->price * $item->quantity) + $b2bPaidSum;

        $pdf = Pdf::loadView('seller.pdf_report', compact(
            'transactions',
            'totalRevenue',
            'startDate',
            'endDate',
            'seller',
            'search',
            'selectedCategoryName'
        ));

        return $pdf->download('Sales_Report_' . $startDate . '_to_' . $endDate . '.pdf');
    }

    // Fungsi Support/Komplain agar tidak error 'Route not defined'
    public function support()
    {
        return view('seller.Support.support');
    }

    public function submitSupport(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Support::create([
            'user_id' => Auth::id(),
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Komplain Anda telah dikirim ke Admin. Mohon tunggu respon kami.');
    }

    public function supportChat()
    {
        return view('seller.Support.chat');
    }

    public function chatIndex(Request $request, $userId = null)
    {
        $authId = Auth::id();
        $search = $request->input('search');

        $tab = $request->input('tab', 'customer');
        if (! in_array($tab, ['customer', 'b2b'], true)) {
            $tab = 'customer';
        }

        $seller = Seller::where('user_id', $authId)->first();
        $b2bEnabled = (bool) ($seller && $seller->b2b_enabled);

        if ($tab === 'b2b' && ! $b2bEnabled) {
            $tab = 'customer';
        }

        $b2bUnread = 0;
        if ($b2bEnabled) {
            $b2bUnread = \App\Models\B2bNegotiation::where('is_read', false)
                ->where('sender_id', '!=', $authId)
                ->whereHas('rfq', function ($q) use ($seller) {
                    $q->where('seller_id', $seller->id);
                })->count();
        }

        $conversations = collect();
        $activeChat = null;
        $messages = [];

        $b2bConversations = collect();
        $activeRfq = null;
        $b2bMessages = collect();

        if ($tab === 'customer') {
            // Get unique users who have messaged this seller
            $conversations = \App\Models\Chat::where('receiver_id', $authId)
                ->orWhere('sender_id', $authId)
                ->with(['sender', 'receiver'])
                ->latest()
                ->get()
                ->map(function ($chat) use ($authId) {
                    return $chat->sender_id == $authId ? $chat->receiver : $chat->sender;
                })
                ->unique('id')
                ->values();

            if ($search) {
                $conversations = $conversations->filter(function ($user) use ($search) {
                    return $user && stripos($user->full_name, $search) !== false;
                })->values();
            }

            if ($userId) {
                $activeChat = \App\Models\User::findOrFail($userId);
                $messages = \App\Models\Chat::where(function ($q) use ($authId, $userId) {
                    $q->where('sender_id', $authId)->where('receiver_id', $userId);
                })
                    ->orWhere(function ($q) use ($authId, $userId) {
                        $q->where('sender_id', $userId)->where('receiver_id', $authId);
                    })
                    ->with('product')
                    ->oldest()
                    ->get();

                // Mark as read
                \App\Models\Chat::where('sender_id', $userId)
                    ->where('receiver_id', $authId)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);
            }
        } else {
            $b2bConversations = \App\Models\B2bRfq::forSeller($seller->id)
                ->whereHas('negotiations')
                ->with([
                    'designer.user',
                    'negotiations' => fn ($q) => $q->latest(),
                ])
                ->withCount(['negotiations as unread_count' => function ($q) use ($authId) {
                    $q->where('sender_id', '!=', $authId)->where('is_read', false);
                }])
                ->get()
                ->sortByDesc(fn ($rfq) => optional($rfq->negotiations->first())->created_at)
                ->values();

            if ($search) {
                $b2bConversations = $b2bConversations->filter(function ($rfq) use ($search) {
                    return stripos($rfq->project_name ?? '', $search) !== false
                        || stripos(optional(optional($rfq->designer)->user)->full_name ?? '', $search) !== false
                        || stripos(optional($rfq->designer)->studio_name ?? '', $search) !== false;
                })->values();
            }

            $rfqId = $request->input('rfq');
            if ($rfqId) {
                $activeRfq = \App\Models\B2bRfq::forSeller($seller->id)->findOrFail($rfqId);

                $b2bMessages = $activeRfq->negotiations()->with('sender')->oldest()->get();

                $marked = $activeRfq->negotiations()
                    ->where('sender_id', '!=', $authId)
                    ->where('is_read', false)
                    ->update(['is_read' => true]);

                $b2bUnread = max(0, $b2bUnread - $marked);
            }
        }

        return view('seller.chats.index', compact(
            'tab', 'conversations', 'activeChat', 'messages',
            'b2bConversations', 'activeRfq', 'b2bMessages', 'b2bUnread', 'b2bEnabled'
        ));
    }

    public function sendChatMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx,zip|max:5120'
        ]);

        if (!$request->message && !$request->hasFile('attachment')) {
            return back()->with('error', 'Pesan atau lampiran harus diisi.');
        }

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat_attachments', 'public');
        }

        \App\Models\Chat::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message ?? '',
            'attachment' => $attachmentPath,
        ]);

        return redirect()->back();
    }

    // ==========================================
    // 2. KELOLA PRODUK (CRUD)
    // ==========================================

    // READ: Daftar Produk
    public function productIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();
        $query = Product::with(['images', 'category'])
            ->where('seller_id', $seller->id);

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(5)->withQueryString();
        return view('seller.products.index', compact('products'));
    }

    // CREATE: Form Tambah
    public function createProduct()
    {
        $categories = Category::all();
        $styles = ['Minimalist', 'Modern', 'Industrial', 'Japandi', 'Classic', 'Bohemian'];
        $materials = ['Oak', 'Walnut', 'Fabric', 'Leather', 'Stone'];
        return view('seller.products.create', compact('categories', 'styles', 'materials'));
    }

    // STORE: Simpan Tambah
    public function storeProduct(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $request->validate([
            'price' => 'required|numeric|min:0|max:1000000000',
        ], [
            'price.max' => 'Harga produk tidak valid (terlalu mahal). Maksimal Rp 1.000.000.000',
            'price.min' => 'Harga produk tidak boleh kurang dari 0',
        ]);

        // 1. Simpan data produk utama
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $request->category_id,
            'style' => $request->style,
            'material' => $request->material,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        // 2. Simpan gambar ke database
        if ($request->hasFile('images')) {
            foreach($request->file('images') as $file) {
                // Simpan file fisik
                $path = $file->store('products', 'public');

                // Simpan record ke tabel product_images
                ProductImage::create([
                    'product_id' => $product->id,
                    'img_url' => '/storage/' . $path
                ]);
            }
        }

        return redirect()->route('seller.products.index')->with('success', 'Produk ' . $product->name . ' berhasil ditambahkan!');
    }

    // EDIT: Form Ubah
    public function editProduct($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        // Keamanan: Cek apakah ini produk milik dia sendiri
        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')->with('error', 'Akses ditolak!');
        }

        $categories = Category::all();
        $styles = ['Minimalist', 'Modern', 'Industrial', 'Japandi', 'Classic', 'Bohemian'];
        $materials = ['Oak', 'Walnut', 'Fabric', 'Leather', 'Stone'];

        return view('seller.products.edit', compact('product', 'categories', 'styles', 'materials'));
    }

    // UPDATE: Simpan Ubah
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'price' => 'required|numeric|min:0|max:1000000000',
        ], [
            'price.max' => 'Harga produk tidak valid (terlalu mahal). Maksimal Rp 1.000.000.000',
            'price.min' => 'Harga produk tidak boleh kurang dari 0',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'style' => $request->style,
            'material' => $request->material,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        // Hapus gambar yang dipilih untuk dihapus
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $img = ProductImage::where('id', $imageId)->where('product_id', $product->id)->first();
                if ($img) {
                    $oldPath = str_replace('/storage/', '', $img->img_url);
                    Storage::disk('public')->delete($oldPath);
                    $img->delete();
                }
            }
        }

        // Proses jika Seller mengupload gambar baru saat edit (APPEND)
        if ($request->hasFile('images')) {
            // Simpan gambar baru
            foreach($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'img_url' => '/storage/' . $path
                ]);
            }
        }

        return redirect()->route('seller.products.index')->with('success', 'Detail produk berhasil diperbarui!');
    }

    // DELETE: Hapus Produk
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        if ($product->seller_id !== $seller->id) {
            return redirect()->route('seller.products.index')->with('error', 'Akses ditolak!');
        }

        // Hapus gambar fisik dari storage sebelum menghapus data
        $images = ProductImage::where('product_id', $product->id)->get();
        foreach ($images as $img) {
            $path = str_replace('/storage/', '', $img->img_url);
            Storage::disk('public')->delete($path);
        }

        // Hapus data produk (otomatis hapus product_images jika database pakai onDelete('cascade'))
        $product->delete();

        return redirect()->route('seller.products.index')->with('success', 'Produk berhasil dihapus dari galeri.');
    }

    // ==========================================
    // 3. KELOLA PESANAN
    // ==========================================

    public function orderIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $baseOrderQuery = Order::whereHas('orderItems.product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        });

        $rawCounts = (clone $baseOrderQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => (int) $rawCounts->sum(),
            'pending' => (int) ($rawCounts['pending'] ?? 0),
            'waiting_verification' => (int) ($rawCounts['waiting_verification'] ?? 0),
            'paid' => (int) ($rawCounts['paid'] ?? 0),
            'shipped' => (int) ($rawCounts['shipped'] ?? 0),
            'completed' => (int) ($rawCounts['completed'] ?? 0),
            'cancelled' => (int) ($rawCounts['cancelled'] ?? 0),
        ];

        $query = (clone $baseOrderQuery)->with(['customer.user', 'orderItems.product.images'])->latest();

        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('return_code', 'like', "%{$search}%")
                  ->orWhereHas('customer.user', function($qUser) use ($search) {
                      $qUser->where('full_name', 'like', "%{$search}%")
                            ->orWhere('username', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(5)->withQueryString();
        $currentStatus = $request->query('status', 'all');

        return view('seller.orders.index', compact('orders', 'currentStatus', 'statusCounts'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::with(['customer', 'orderItems'])->findOrFail($id);
        $order->update([
            'status' => $request->status
        ]);

        $statusMap = [
            'paid' => ['Pembayaran Dikonfirmasi', 'Pembayaran Anda telah diterima. Pesanan segera kami proses.'],
            'processing' => ['Sedang Diproses', 'Pesanan Anda sedang dikemas dan disiapkan untuk pengiriman.'],
            'shipped' => ['Dalam Pengiriman', 'Pesanan Anda telah diserahkan ke kurir dan sedang dalam perjalanan.'],
            'completed' => ['Pesanan Selesai', 'Terima kasih telah berbelanja di DECOR.'],
            'cancelled' => ['Pesanan Dibatalkan', 'Pesanan ini telah dibatalkan. Hubungi kami jika ada pertanyaan.'],
        ];

        if (isset($statusMap[$request->status])) {
            [$label, $note] = $statusMap[$request->status];
            $this->notifyCustomerOrderUpdate($order, $label, $note);
        }

        return back()->with('success', 'Status pesanan #' . $id . ' berhasil diperbarui dan terkirim ke chat pelanggan!');
    }

    private function currentSeller()
    {
        return Seller::where('user_id', Auth::id())->firstOrFail();
    }

    /**
     * Query pesanan yang hanya berisi produk milik seller tertentu.
     */
    private function sellerOrdersQuery($sellerId)
    {
        return Order::whereHas('orderItems.product', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        });
    }

    /**
     * Pastikan pesanan milik seller yang login (mencegah akses lintas seller).
     */
    private function findSellerOrder($id)
    {
        return $this->sellerOrdersQuery($this->currentSeller()->id)->findOrFail($id);
    }

    private function findSellerReturn($id)
    {
        return \App\Models\ProductReturn::whereHas('order.orderItems.product', function ($query) {
            $query->where('seller_id', $this->currentSeller()->id);
        })->findOrFail($id);
    }

    /**
     * Muat pesanan dengan hanya item milik seller yang login.
     */
    private function loadSellerOrder(Order $order, array $relations = []): Order
    {
        $sellerId = $this->currentSeller()->id;

        return $order->load(array_merge([
            'orderItems' => fn ($q) => $q->whereHas('product', fn ($p) => $p->where('seller_id', $sellerId)),
            'orderItems.product.images',
        ], $relations));
    }

    /**
     * Apakah pesanan lama ini juga berisi produk dari seller lain?
     */
    private function orderHasOtherSellers(Order $order): bool
    {
        $sellerId = $this->currentSeller()->id;

        return $order->orderItems()
            ->whereHas('product', fn ($q) => $q->where('seller_id', '!=', $sellerId))
            ->exists();
    }

    public function validatePayment(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $order = Order::with(['customer', 'orderItems'])->findOrFail($id);

        if ($request->action === 'approve') {
            $order->update(['status' => 'paid']);
            $this->notifyCustomerOrderUpdate($order, 'Pembayaran Dikonfirmasi', 'Pembayaran Anda telah diverifikasi. Pesanan segera kami siapkan.');
            return back()->with('success', 'Pembayaran untuk pesanan #' . $id . ' berhasil dikonfirmasi!');
        } else {
            $order->update(['status' => 'pending', 'payment_proof' => null]);
            $this->notifyCustomerOrderUpdate($order, 'Bukti Pembayaran Perlu Diunggah Ulang', 'Mohon unggah ulang bukti pembayaran yang jelas pada halaman pesanan Anda.');
            return back()->with('error', 'Pembayaran untuk pesanan #' . $id . ' ditolak. Customer diminta mengupload ulang.');
        }
    }

    public function showOrder($id)
    {
        $order = Order::with(['customer.user', 'orderItems.product.images', 'productReturn'])->findOrFail($id);
        return view('seller.orders.show', compact('order'));
    }

    // CETAK: Invoice (invoice.blade.php)
    public function printInvoice($id)
    {
        return $this->invoiceResponse($id);
    }

    public function downloadPdfInvoice($id)
    {
        [$order, $isMultiSellerOrder] = $this->buildSellerInvoice($id);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice-pdf', compact('order', 'isMultiSellerOrder'));
        return $pdf->download('invoice-' . $order->id . '.pdf');
    }

    /**
     * Siapkan data invoice dari sudut pandang toko yang sedang login.
     *
     * Satu order bisa berisi produk dari beberapa toko, jadi invoice seller
     * hanya memuat item miliknya sendiri. Tanpa ini, seller bisa melihat
     * harga dan pesanan toko lain dalam order yang sama.
     *
     * @return array{0: Order, 1: bool}
     */
    private function buildSellerInvoice($id): array
    {
        $order = Order::with(['customer.user', 'orderItems.product.seller'])->findOrFail($id);

        $user = Auth::user();
        $seller = $user ? Seller::where('user_id', $user->id)->first() : null;

        $ownItems = collect();
        if ($seller) {
            $ownItems = $order->orderItems
                ->filter(fn($item) => optional($item->product)->seller_id === $seller->id)
                ->values();
        }

        // Seller hanya melihat produknya sendiri; pembeli/admin melihat semua.
        if ($seller && $ownItems->isNotEmpty()) {
            $order->setRelation('orderItems', $ownItems);
        }

        $allSellerIds = OrderItem::where('order_id', $order->id)
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->pluck('products.seller_id')
            ->filter()
            ->unique();

        $isMultiSellerOrder = $allSellerIds->count() > 1;

        return [$order, $isMultiSellerOrder];
    }

    private function invoiceResponse($id)
    {
        [$order, $isMultiSellerOrder] = $this->buildSellerInvoice($id);

        return view('seller.orders.invoice', compact('order', 'isMultiSellerOrder'));
    }

    // CETAK: Label Pengiriman (label.blade.php)
    public function printLabel($id)
    {
        $order = Order::with(['customer.user', 'orderItems.product.seller'])->findOrFail($id);

        // Label dicetak per toko: tampilkan hanya produk milik seller yang login.
        $user = Auth::user();
        $seller = $user ? Seller::where('user_id', $user->id)->first() : null;

        if ($seller) {
            $ownItems = $order->orderItems
                ->filter(fn($item) => optional($item->product)->seller_id === $seller->id)
                ->values();

            if ($ownItems->isNotEmpty()) {
                $order->setRelation('orderItems', $ownItems);
            }
        }

        return view('seller.orders.label', compact('order'));
    }

    // ==========================================
    // 4. KELOLA KOMPLAIN / PENGEMBALIAN (RETURNS)
    // ==========================================

    public function complaintIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $baseQuery = \App\Models\ProductReturn::with(['order.customer.user', 'order.orderItems.product'])
            ->whereHas('order.orderItems.product', function ($query) use ($seller) {
                $query->where('seller_id', $seller->id);
            });

        $allReturns = (clone $baseQuery)->latest()->get();

        $statusFilter = $request->query('status');
        $returnsQuery = (clone $baseQuery)->latest();

        if ($statusFilter == 'pending') {
            $returnsQuery->where('status', 'pending');
        } elseif ($statusFilter == 'resolved') {
            $returnsQuery->whereIn('status', ['approved', 'rejected']);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $cleanId = preg_replace('/[^0-9]/', '', $search);
            $returnsQuery->where(function ($q) use ($search, $cleanId) {
                $q->where('reason', 'like', "%{$search}%")
                    ->orWhereHas('order.customer.user', function ($qUser) use ($search) {
                        $qUser->where('full_name', 'like', "%{$search}%");
                    });
                if ($cleanId !== '') {
                    $q->orWhere('order_id', (int) $cleanId);
                }
            });
        }

        $returns = $returnsQuery->paginate(5)->withQueryString();

        $counts = [
            'all' => $allReturns->count(),
            'pending' => $allReturns->where('status', 'pending')->count(),
            'resolved' => $allReturns->whereIn('status', ['approved', 'rejected'])->count(),
        ];

        return view('seller.complaint.index', [
            'returns' => $returns,
            'counts' => $counts,
            'currentStatus' => $statusFilter ?? 'all'
        ]);
    }

    public function complaintDetail($id)
    {
        $seller = Seller::where('user_id', Auth::id())->first();
        $return = \App\Models\ProductReturn::with(['order.customer.user', 'order.orderItems.product.images'])
            ->findOrFail($id);

        return view('seller.complaint.detail', compact('return'));
    }

    public function approveReturn($id)
    {
        $return = \App\Models\ProductReturn::with('order.orderItems')->findOrFail($id);
        
        DB::transaction(function () use ($return) {
            $return->update(['status' => 'approved']);
            
            $originalOrder = $return->order;
            $originalOrder->update(['status' => 'return approved']);

            if ($return->return_type === 'exchange') {
                // Create new order
                $newOrder = Order::create([
                    'customer_id' => $originalOrder->customer_id,
                    'total_price' => $originalOrder->total_price,
                    'voucher_id' => $originalOrder->voucher_id,
                    'discount_amount' => $originalOrder->discount_amount,
                    'shipping_courier' => $originalOrder->shipping_courier,
                    'shipping_recipient' => $originalOrder->shipping_recipient,
                    'shipping_phone' => $originalOrder->shipping_phone,
                    'shipping_city' => $originalOrder->shipping_city,
                    'shipping_province' => $originalOrder->shipping_province,
                    'shipping_postal_code' => $originalOrder->shipping_postal_code,
                    'shipping_address' => $originalOrder->shipping_address,
                    'payment_method' => $originalOrder->payment_method,
                    'status' => 'paid', // Automatically paid as it's an exchange
                    'payment_proof' => $originalOrder->payment_proof,
                    'return_code' => 'RET-' . $originalOrder->id,
                ]);

                foreach ($originalOrder->orderItems as $item) {
                    OrderItem::create([
                        'order_id' => $newOrder->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                    ]);
                    
                    // Decrement stock for the new order
                    $item->product->decrement('stock', $item->quantity);
                }
            }
        });

        return redirect()->route('seller.complaint.index')->with('success', 'Return request has been approved.');
    }

    public function rejectReturn($id)
    {
        $return = \App\Models\ProductReturn::findOrFail($id);
        $return->update(['status' => 'rejected']);

        return redirect()->route('seller.complaint.index')->with('success', 'Return request has been rejected.');
    }

    public function reviewIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        // Ambil semua review dari produk milik seller ini
        $baseQuery = \App\Models\Review::with(['product.images', 'customer.user'])
            ->whereHas('product', function ($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            });

        $allReviews = (clone $baseQuery)->latest()->get();

        $filteredQuery = (clone $baseQuery);
        if ($request->filled('rating')) {
            $filteredQuery->where('rating', (int) $request->input('rating'));
        }
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('product', fn($qp) => $qp->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('customer.user', fn($qc) => $qc->where('full_name', 'like', "%{$search}%"));
            });
        }

        $reviews = $filteredQuery->latest()->paginate(5)->withQueryString();

        // Hitung Rating Rata-rata Seller dari seluruh review
        $averageRating = $allReviews->avg('rating') ?: 0;
        $totalReviews = $allReviews->count();

        // Data untuk Bar Rating (5 star, 4 star, dll)
        $ratingCounts = [
            5 => $allReviews->where('rating', 5)->count(),
            4 => $allReviews->where('rating', 4)->count(),
            3 => $allReviews->where('rating', 3)->count(),
            2 => $allReviews->where('rating', 2)->count(),
            1 => $allReviews->where('rating', 1)->count(),
        ];

        // Sentiment Score Logic
        $sentimentScore = 'Neutral';
        if ($averageRating >= 4.5)
            $sentimentScore = 'Excellent';
        elseif ($averageRating >= 4.0)
            $sentimentScore = 'Very Good';
        elseif ($averageRating >= 3.0)
            $sentimentScore = 'Good';
        elseif ($averageRating >= 2.0)
            $sentimentScore = 'Fair';
        else
            $sentimentScore = 'Poor';

        // Response Rate Logic
        $repliedReviews = $allReviews->whereNotNull('reply')->count();
        $responseRate = $totalReviews > 0 ? ($repliedReviews / $totalReviews) * 100 : 0;

        return view('seller.reviews', compact('reviews', 'averageRating', 'totalReviews', 'ratingCounts', 'sentimentScore', 'responseRate'));
    }
    public function replyReview(Request $request, $id)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $review = \App\Models\Review::findOrFail($id);
        $review->update([
            'reply' => $request->reply,
        ]);

        return redirect()->back()->with('success', 'Reply posted successfully.');
    }

    public function settings()
    {
        $user = Auth::user();
        $seller = Seller::where('user_id', $user->id)->firstOrFail();
        return view('seller.Settings.index', compact('seller'));
    }

    public function bankSettings()
    {
        $seller = Seller::where('user_id', Auth::id())->firstOrFail();
        return view('seller.Settings.bank', compact('seller'));
    }

    public function updateSettings(Request $request)
    {
        $user = Auth::user();
        $seller = Seller::where('user_id', $user->id)->firstOrFail();

        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:1000',
            'store_address' => 'nullable|string|max:500',
            'bank_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:50',
            'store_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:2048',
            'store_banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ], [
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $data = $request->only(['store_name', 'store_description', 'store_address', 'bank_name', 'account_number']);

        if ($request->hasFile('store_image')) {
            if ($seller->store_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($seller->store_image);
            }
            $data['store_image'] = $request->file('store_image')->store('sellers/logos', 'public');
        }

        if ($request->hasFile('store_banner')) {
            if ($seller->store_banner) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($seller->store_banner);
            }
            $data['store_banner'] = $request->file('store_banner')->store('sellers/banners', 'public');
        }

        $seller->update($data);

        $successMessage = 'Pengaturan toko berhasil diperbarui!';

        if ($request->filled('current_password')) {
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            if (!$request->filled('new_password')) {
                return back()->withErrors(['new_password' => 'Password baru harus diisi.']);
            }
            
            $user->update(['password' => \Illuminate\Support\Facades\Hash::make($request->new_password)]);
            $successMessage = 'Pengaturan toko dan password berhasil diperbarui!';
        } elseif ($request->filled('new_password')) {
            return back()->withErrors(['current_password' => 'Password saat ini harus diisi untuk mengubah password.']);
        }

        return back()->with('success', $successMessage);
    }

    // ==========================================
    // 5. KELOLA VOUCHER
    // ==========================================

    public function voucherIndex(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();
        $query = Voucher::where('seller_id', $seller->id);

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $today = now()->toDateString();
            $status = $request->input('status');
            if ($status === 'active') {
                $query->whereDate('start_date', '<=', $today)
                    ->whereDate('end_date', '>=', $today)
                    ->where('quota', '>', 0);
            } elseif ($status === 'scheduled') {
                $query->whereDate('start_date', '>', $today);
            } elseif ($status === 'ended') {
                $query->where(function ($q) use ($today) {
                    $q->whereDate('end_date', '<', $today)
                        ->orWhere('quota', '<=', 0);
                });
            }
        }

        $vouchers = $query->latest()->paginate(5)->withQueryString();
        return view('seller.vouchers.index', compact('vouchers'));
    }

    public function createVoucher()
    {
        return view('seller.vouchers.create');
    }

    public function storeVoucher(Request $request)
    {
        $seller = Seller::where('user_id', Auth::id())->first();

        $request->validate([
            'code' => [
                'required', 
                'string', 
                'max:50', 
                \Illuminate\Validation\Rule::unique('vouchers', 'code')->where(function ($query) use ($seller) {
                    return $query->where('seller_id', $seller->id);
                })
            ],
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:fixed,percentage',
            'discount_value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'quota' => 'required|integer|min:1',
        ], [
            'code.unique' => 'Kode voucher ini sudah Anda gunakan sebelumnya. Silakan buat kode lain.',
            'end_date.after' => 'Tanggal kadaluarsa harus lebih lambat dari tanggal mulai.',
        ]);

        Voucher::create([
            'seller_id' => $seller->id,
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_discount' => $request->max_discount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quota' => $request->quota,
        ]);

        return redirect()->route('seller.vouchers.index')->with('success', 'Voucher berhasil dibuat!');
    }

    public function editVoucher($id)
    {
        $voucher = Voucher::findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        if ($voucher->seller_id !== $seller->id) {
            return redirect()->route('seller.vouchers.index')->with('error', 'Akses ditolak!');
        }

        return view('seller.vouchers.edit', compact('voucher'));
    }

    public function updateVoucher(Request $request, $id)
    {
        $voucher = Voucher::findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        if ($voucher->seller_id !== $seller->id) {
            return redirect()->route('seller.vouchers.index')->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'code' => [
                'required', 
                'string', 
                'max:50', 
                \Illuminate\Validation\Rule::unique('vouchers', 'code')->where(function ($query) use ($seller) {
                    return $query->where('seller_id', $seller->id);
                })->ignore($id)
            ],
            'name' => 'required|string|max:255',
            'discount_type' => 'required|in:fixed,percentage',
            'discount_value' => 'required|numeric|min:0',
            'min_purchase' => 'nullable|numeric|min:0',
            'max_discount' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'quota' => 'required|integer|min:1',
        ], [
            'code.unique' => 'Kode voucher ini sudah Anda gunakan sebelumnya. Silakan gunakan kode lain.',
            'end_date.after' => 'Tanggal kadaluarsa harus lebih lambat dari tanggal mulai.',
        ]);

        $voucher->update([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'discount_type' => $request->discount_type,
            'discount_value' => $request->discount_value,
            'min_purchase' => $request->min_purchase ?? 0,
            'max_discount' => $request->max_discount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'quota' => $request->quota,
        ]);

        return redirect()->route('seller.vouchers.index')->with('success', 'Voucher berhasil diperbarui!');
    }

    public function deleteVoucher($id)
    {
        $voucher = Voucher::findOrFail($id);
        $seller = Seller::where('user_id', Auth::id())->first();

        if ($voucher->seller_id !== $seller->id) {
            return redirect()->route('seller.vouchers.index')->with('error', 'Akses ditolak!');
        }

        $voucher->delete();
        return redirect()->route('seller.vouchers.index')->with('success', 'Voucher berhasil dihapus.');
    }
    private function productImageMessages(): array
    {
        return [
            'images.required' => 'Minimal satu foto produk wajib diunggah.',
            'images.array' => 'Foto produk tidak valid, silakan pilih ulang.',
            'images.min' => 'Minimal satu foto produk wajib diunggah.',
            'images.max' => 'Maksimal 8 foto untuk setiap produk.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran tiap foto maksimal 8 MB.',
            'images.*.uploaded' => 'Foto gagal diunggah. Ukuran file melebihi batas server, coba kompres atau perkecil fotonya.',
        ];
    }

    /**
     * Ubah nilai img_url (path relatif atau URL absolut) menjadi path relatif
     * di disk "public", mis. "products/x.png".
     */
    private function storageRelativePath(?string $url): string
    {
        $path = parse_url((string) $url, PHP_URL_PATH) ?: (string) $url;

        return str_replace('storage/', '', ltrim($path, '/'));
    }
    private function notifyCustomerOrderUpdate(Order $order, string $statusLabel, string $note): void
    {
        $receiverUserId = optional($order->customer)->user_id;
        if (!$receiverUserId) {
            return;
        }

        \App\Models\Chat::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $receiverUserId,
            'product_id' => optional($order->orderItems->first())->product_id,
            'message' => "[Update Pesanan] Pesanan #{$order->id} — {$statusLabel} | {$note}",
            'is_read' => false,
        ]);
    }

    // READ: Detail Pesanan (show.blade.php)
}
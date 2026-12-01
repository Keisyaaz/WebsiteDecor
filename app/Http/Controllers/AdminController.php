<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Designer;
use App\Models\Seller;
use App\Models\Customer;
use App\Models\Support;
use App\Models\B2bOrder;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // 1. Stats Utama
        $totalSales = \App\Models\Order::sum('total_price');
        $totalConsultations = \App\Models\ConsultationQuote::where('status', 'accepted')->sum('amount');
        
        $adminFees = ($totalSales + $totalConsultations) * 0.05;
        
        $stats = [
            'total_fees'    => $adminFees,
            'active_sellers' => \App\Models\Seller::count(),
            'active_designers' => \App\Models\Designer::count(),
            'total_transactions' => \App\Models\Order::count() + \App\Models\Consultation::where('status', \App\Models\Consultation::STATUS_COMPLETED)->count(),
        ];

        // 2. Data Grafik (Dummy 8 bulan terakhir)
        $revenueData = [1.2, 2.1, 1.8, 2.8, 2.2, 3.5, 3.2, 4.5]; // Dalam juta
        
        // 3. Transaksi Produk Terbaru
        $recentSellerTransactions = \App\Models\OrderItem::with(['product.seller.user', 'order'])
            ->latest()
            ->take(2)
            ->get();
            
        // 4. Transaksi Desainer Terbaru
        $recentDesignerTransactions = \App\Models\ConsultationQuote::with(['consultation.designer.user'])
            ->where('status', 'accepted')
            ->latest()
            ->take(2)
            ->get();

        return view('Admin.dashboard', compact('stats', 'revenueData', 'recentSellerTransactions', 'recentDesignerTransactions'));
    }

    public function userManagement(Request $request)
    {
        $roleFilter = $request->get('role');

        $query = User::query();

        if ($roleFilter && $roleFilter !== 'semua') {
            $query->where('role', strtolower($roleFilter));
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $users = $query->latest()->get();

        $stats = [
            'total' => User::count(),
            'designers' => User::where('role', 'designer')->count(),
            'sellers' => User::where('role', 'seller')->count(),
            'customers' => User::where('role', 'customer')->count(),
        ];

        return view('Admin.user-management', compact('users', 'stats', 'roleFilter'));
    }

    public function warnUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $duration = $request->get('duration');
        $reason = $request->get('reason') ?: $request->get('message', 'Anda telah melakukan pelanggaran peraturan platform.');

        if ($duration === 'deactivate') {
            if ($user->seller) {
                $user->seller->update([
                    'status' => 'rejected',
                    'rejection_reason' => 'Akun dinonaktifkan: ' . $reason,
                ]);
            }
            if ($user->designer) {
                $user->designer->update([
                    'status' => 'rejected',
                    'rejection_reason' => 'Akun dinonaktifkan: ' . $reason,
                ]);
            }
            $user->notify(new \App\Notifications\ViolationWarning("[AKUN DINONAKTIFKAN] Alasan: {$reason}"));
            return back()->with('success', "Akun {$user->full_name} telah dinonaktifkan.");
        }

        $fullMessage = $duration
            ? "[SUSPENSI {$duration} HARI] Alasan: {$reason}"
            : $reason;

        // Notify the user
        $user->notify(new \App\Notifications\ViolationWarning($fullMessage));

        $feedback = $duration
            ? "Sanksi Suspensi (Ban {$duration} Hari) berhasil diterapkan kepada {$user->full_name}."
            : "Warning notification has been sent to {$user->full_name}";

        return back()->with('success', $feedback);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'User has been banned and deleted from the platform.');
    }

    public function productValidation(Request $request)
    {
        $statusFilter = $request->get('status', 'semua');
        
        $query = \App\Models\Product::with(['seller.user', 'category', 'images']);
        
        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }
        
        $products = $query->latest()->get();
        
        $stats = [
            'pending' => \App\Models\Product::where('status', 'pending')->count(),
            'approved' => \App\Models\Product::where('status', 'approved')->count(),
            'rejected' => \App\Models\Product::where('status', 'rejected')->count(),
            'total' => \App\Models\Product::count(),
        ];
        
        return view('Admin.product-validation', compact('products', 'stats', 'statusFilter'));
    }

    public function approveProduct($id)
    {
        $product = \App\Models\Product::findOrFail($id);
        $product->update(['status' => 'approved']);
        
        return back()->with('success', 'Produk ' . $product->name . ' telah disetujui dan dipublikasikan.');
    }

    public function rejectProduct(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ], [
            'message.required' => 'Alasan penolakan harus diisi.'
        ]);

        $product = \App\Models\Product::findOrFail($id);
        $product->update(['status' => 'rejected']);
        
        // Notify seller
        $message = $request->get('message');
        $product->seller->user->notify(new \App\Notifications\ViolationWarning($message));
        
        return back()->with('success', 'Produk ' . $product->name . ' telah ditolak.');
    }

    public function sellerMonitor(Request $request)
    {
        $sellers = Seller::with(['user'])->get()->map(function($seller) {
            // Order selesai dipakai untuk metrik penjualan, bukan untuk status.
            $completedOrders = \App\Models\Order::whereHas('orderItems.product', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->where('status', 'completed');

            $totalSales = $completedOrders->sum('total_price');
            $transactionCount = $completedOrders->count();
            $lastOrder = $completedOrders->latest()->first();
            $lastTransactionDate = $lastOrder ? $lastOrder->created_at : null;

            // Kelengkapan etalase. Kolom tunggal "status" pada products menyimpan
            // status moderasi (approved/rejected), bukan status tampil.
            $products = \App\Models\Product::where('seller_id', $seller->id)->get(['id', 'status', 'stock']);
            $totalProducts = $products->count();
            $approvedProducts = $products->where('status', 'approved')->count();
            $rejectedProducts = $products->where('status', 'rejected')->count();
            $inStockProducts = $products->where('status', 'approved')->where('stock', '>', 0)->count();
            $outOfStockProducts = $products->where('status', 'approved')->where('stock', '<=', 0)->count();

            // Aktivitas toko = kapan produk terakhir ditambahkan/diperbarui.
            $lastProductUpdate = $products->isNotEmpty()
                ? \App\Models\Product::where('seller_id', $seller->id)->latest('updated_at')->value('updated_at')
                : null;

            $issues = [];
            if ($totalProducts === 0) {
                $issues[] = 'Belum ada produk';
            } elseif ($inStockProducts === 0) {
                $issues[] = 'Semua produk habis';
            }
            if ($outOfStockProducts > 0 && $inStockProducts > 0) {
                $issues[] = $outOfStockProducts . ' produk habis';
            }
            if ($rejectedProducts > 0) {
                $issues[] = $rejectedProducts . ' produk ditolak';
            }

            // Status diturunkan dari akun + kelengkapan etalase, bukan dari umur pesanan.
            if ($seller->status === 'rejected') {
                $status = 'Banned';
                $health = 'Akun ditolak';
            } elseif ($seller->status !== 'approved') {
                $status = 'Warning';
                $health = 'Menunggu verifikasi';
            } elseif ($totalProducts === 0) {
                $status = 'Warning';
                $health = 'Etalase kosong';
            } elseif ($inStockProducts === 0) {
                $status = 'Warning';
                $health = 'Stok habis';
            } elseif ($rejectedProducts > 0) {
                $status = 'Warning';
                $health = 'Ada produk ditolak';
            } else {
                $status = 'Active';
                $health = 'Etalase siap jual';
            }

            return (object)[
                'id' => 'SEL-' . str_pad($seller->id, 3, '0', STR_PAD_LEFT),
                'db_id' => $seller->id,
                'user_id' => $seller->user_id,
                'name' => $seller->store_name,
                'owner' => $seller->user->full_name,
                'total_sales' => $totalSales,
                'transactions' => $transactionCount,
                'rating' => $seller->rating ?? 0.0,
                'status' => $status,
                'health' => $health,
                'issues' => $issues,
                'b2b_status' => $seller->b2b_status ?? 'not_registered',
                'b2b_enabled' => (bool)$seller->b2b_enabled,
                'last_active' => $lastTransactionDate ? $lastTransactionDate->diffForHumans() : null,
                'last_update' => $lastProductUpdate ? \Illuminate\Support\Carbon::parse($lastProductUpdate)->diffForHumans() : null,
                'last_update_at' => $lastProductUpdate ? \Illuminate\Support\Carbon::parse($lastProductUpdate) : null,
                'total_products' => $totalProducts,
                'in_stock' => $inStockProducts,
                'out_of_stock' => $outOfStockProducts,
                'rejected_products' => $rejectedProducts,
                'joined' => $seller->created_at->format('M Y'),
                'admin_fee' => $totalSales * 0.05,
            ];
        });

        $stats = [
            'total' => $sellers->count(),
            'active' => $sellers->where('status', 'Active')->count(),
            'warning' => $sellers->where('status', 'Warning')->count(),
            'banned' => $sellers->where('status', 'Banned')->count(),
        ];

        return view('Admin.seller-monitor', compact('sellers', 'stats'));
    }

    public function designerMonitor(Request $request)
    {
        $designers = Designer::with(['user', 'portfolios'])->get()->map(function($designer) {
            // Get consultation stats
            $consultations = \App\Models\Consultation::where('designer_id', $designer->id);
            $projectCount = $consultations->where('status', \App\Models\Consultation::STATUS_COMPLETED)->count();
            
            // Revenue from accepted quotes
            $revenue = \App\Models\ConsultationQuote::whereHas('consultation', function($q) use ($designer) {
                $q->where('designer_id', $designer->id);
            })->where('status', 'accepted')->sum('amount');

            return (object)[
                'id' => 'DES-' . str_pad($designer->id, 3, '0', STR_PAD_LEFT),
                'db_id' => $designer->id,
                'user_id' => $designer->user_id,
                'name' => $designer->user->full_name,
                'spec' => $designer->specialty,
                'projects' => $projectCount,
                'rate' => 0, // Placeholder
                'rating' => 4.9, // Placeholder
                'status' => $designer->status === 'approved' ? ($projectCount > 0 ? 'Verified' : 'Warning') : ucfirst($designer->status),
                'revenue' => 'Rp ' . number_format($revenue / 1000000, 1) . 'M',
                'joined' => $designer->created_at->format('M Y'),
            ];
        });

        $stats = [
            ['label' => 'Total Designers', 'value' => $designers->count(), 'icon' => 'pen-tool', 'note' => 'registered'],
            ['label' => 'Active', 'value' => $designers->where('status', 'Verified')->count(), 'icon' => 'check-circle', 'note' => 'taking projects'],
            ['label' => 'Warning', 'value' => $designers->whereIn('status', ['Warning', 'Pending', 'Suspended'])->count(), 'icon' => 'alert-triangle', 'note' => 'under review'],
            ['label' => 'Banned', 'value' => $designers->whereIn('status', ['Banned', 'Rejected'])->count(), 'icon' => 'x-circle', 'note' => 'removed'],
        ];

        return view('Admin.designer-monitor', compact('designers', 'stats'));
    }
    public function accountValidation(Request $request)
    {
        $type = $request->get('type', 'seller'); // 'seller' or 'designer'
        $status = $request->get('status', 'pending');

        if ($type === 'seller') {
            $query = Seller::with('user');
        } else {
            $query = Designer::with('user');
        }

        if ($status && $status !== 'semua') {
            $query->where('status', $status);
        }

        $accounts = $query->latest()->get();

        $totalVerified = Seller::where('status', 'approved')->count() + Designer::where('status', 'approved')->count();
        $totalRejected = Seller::where('status', 'rejected')->count() + Designer::where('status', 'rejected')->count();

        $stats = [
            'pending_sellers' => Seller::where('status', 'pending')->count(),
            'pending_designers' => Designer::where('status', 'pending')->count(),
            'total_verified' => $totalVerified,
            'total_rejected' => $totalRejected,
        ];

        return view('Admin.account-validation', compact('accounts', 'stats', 'type', 'status'));
    }

    public function approveAccount(Request $request, $id)
    {
        $type = $request->get('type');
        if ($type === 'seller') {
            $account = Seller::findOrFail($id);
        } else {
            $account = Designer::findOrFail($id);
        }

        $account->update(['status' => 'approved', 'rejection_reason' => null]);

        return back()->with('success', 'Account has been approved successfully.');
    }

    public function rejectAccount(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:seller,designer',
            'reason' => 'required|string|max:500'
        ]);

        if ($request->type === 'seller') {
            $account = Seller::findOrFail($id);
        } else {
            $account = Designer::findOrFail($id);
        }

        $account->update([
            'status' => 'rejected',
            'rejection_reason' => $request->reason
        ]);

        return redirect()->route('admin.account.validation', ['type' => $request->type])->with('success', 'Akun berhasil ditolak.');
    }

    public function sellerDetail($id)
    {
        $seller = Seller::with(['user', 'products.images', 'products.category'])->findOrFail($id);

        $orders = \App\Models\Order::whereHas('orderItems.product', function ($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->where('status', 'completed');

        $lastOrder = $orders->latest()->first();
        $lastTransactionDate = $lastOrder ? $lastOrder->created_at : null;
        $isWarning = ($seller->status === 'approved') && (!$lastTransactionDate || $lastTransactionDate->diffInDays(now()) > 30);

        return view('Admin.seller-detail', compact('seller', 'isWarning'));
    }

    public function toggleB2b($id)
    {
        $seller = Seller::findOrFail($id);
        $newEnabled = ! $seller->b2b_enabled;
        $seller->update([
            'b2b_enabled' => $newEnabled,
            'b2b_status' => $newEnabled ? 'approved' : 'not_registered',
            'b2b_rejection_reason' => $newEnabled ? null : $seller->b2b_rejection_reason,
        ]);

        return redirect()
            ->route('admin.seller-detail', $seller->id)
            ->with('success', $newEnabled
                ? "Layanan Pesanan Proyek berhasil diaktifkan untuk {$seller->store_name}. Toko kini tampil di katalog desainer."
                : "Layanan Pesanan Proyek dinonaktifkan untuk {$seller->store_name}.");
    }

    /**
     * Halaman manajemen pencairan dana B2B / Proyek (Escrow Payout).
     */
    public function rejectB2b(Request $request, $id)
    {
        $seller = Seller::findOrFail($id);

        $validated = $request->validate([
            'b2b_rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'b2b_rejection_reason.required' => 'Alasan penolakan wajib diisi agar seller dapat memperbaiki pengajuannya.',
        ]);

        $seller->update([
            'b2b_enabled' => false,
            'b2b_status' => 'rejected',
            'b2b_rejection_reason' => $validated['b2b_rejection_reason'],
        ]);

        return redirect()
            ->route('admin.seller-detail', $seller->id)
            ->with('success', "Pengajuan Layanan Pesanan Proyek {$seller->store_name} ditolak. Seller dapat mengajukan ulang setelah memperbaiki data.");
    }

    public function designerDetail($id)
    {
        $designer = Designer::with(['user', 'portfolios'])->findOrFail($id);
        $rabQuotes = \App\Models\ConsultationQuote::with(['consultation.customer.user'])
            ->whereHas('consultation', function ($q) use ($designer) {
                $q->where('designer_id', $designer->id);
            })
            ->latest()
            ->get();

        $completedCount = \App\Models\Consultation::where('designer_id', $designer->id)
            ->where('status', \App\Models\Consultation::STATUS_COMPLETED)
            ->count();
        $isWarning = ($designer->status === 'approved' && $completedCount === 0) || in_array($designer->status, ['suspended', 'warning']);

        return view('Admin.designer-detail', compact('designer', 'isWarning', 'rabQuotes'));
    }
    public function deleteProduct($id)
    {
        $product = \App\Models\Product::with('images')->findOrFail($id);

        if (\App\Models\OrderItem::where('product_id', $product->id)->exists()) {
            return back()->with('error', 'Produk "' . $product->name . '" sudah memiliki riwayat pesanan sehingga tidak dapat dihapus. Gunakan status kurasi untuk menyembunyikannya.');
        }

        foreach ($product->images as $img) {
            $relative = $this->storageRelativePath($img->img_url);
            if ($relative !== '') {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($relative);
            }
        }

        $productName = $product->name;
        $product->delete();

        return back()->with('success', 'Produk "' . $productName . '" berhasil dihapus dari katalog seller.');
    }

    /**
     * Hapus karya portofolio desainer dari panel admin.
     */
    public function deletePortfolio($id)
    {
        $portfolio = \App\Models\DesignerPortfolio::findOrFail($id);

        $relative = $this->storageRelativePath($portfolio->image_url);
        if ($relative !== '') {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($relative);
        }

        $title = $portfolio->title ?: ('#' . $portfolio->id);
        $portfolio->delete();

        return back()->with('success', 'Karya "' . $title . '" berhasil dihapus dari portofolio desainer.');
    }

    /**
     * Ubah URL gambar (absolut/relatif) menjadi path relatif pada disk "public".
     */
    private function storageRelativePath(?string $url): string
    {
        if (! $url) {
            return '';
        }

        $path = preg_match('#^https?://#i', $url)
            ? (parse_url($url, PHP_URL_PATH) ?: '')
            : $url;

        $path = ltrim($path, '/');

        return preg_replace('#^storage/#', '', $path) ?? '';
    }

    /**
     * Daftar pengajuan pencairan dana B2B (payout escrow).
     */
    public function b2bPayout(Request $request)
    {
        $statusFilter = $request->get('status', B2bOrder::PAYOUT_REQUESTED);
        if (! in_array($statusFilter, [B2bOrder::PAYOUT_REQUESTED, B2bOrder::PAYOUT_PAID], true)) {
            $statusFilter = B2bOrder::PAYOUT_REQUESTED;
        }

        $orders = B2bOrder::with(['rfq.seller.user', 'rfq.designer.user'])
            ->where('payout_status', $statusFilter)
            ->orderByRaw('COALESCE(payout_requested_at, updated_at) DESC')
            ->paginate(15)
            ->withQueryString();

        $requestedQuery = B2bOrder::where('payout_status', B2bOrder::PAYOUT_REQUESTED);
        $paidQuery = B2bOrder::where('payout_status', B2bOrder::PAYOUT_PAID);

        $stats = [
            'requested' => (clone $requestedQuery)->count(),
            'requested_amount' => (clone $requestedQuery)->sum('total_amount'),
            'paid' => (clone $paidQuery)->count(),
            'paid_amount' => (clone $paidQuery)->sum('total_amount'),
        ];

        return view('Admin.b2b-payout', compact('orders', 'stats', 'statusFilter'));
    }

    /**
     * Setujui pencairan dana B2B: REQUESTED -> PAID.
     */
    public function approveB2bPayout($id)
    {
        $order = B2bOrder::with('rfq.seller')->findOrFail($id);

        if ($order->payout_status !== B2bOrder::PAYOUT_REQUESTED) {
            return redirect()
                ->route('admin.b2b-payout')
                ->with('error', "Pencairan {$order->order_number} tidak dalam status menunggu persetujuan.");
        }

        $order->update([
            'payout_status' => B2bOrder::PAYOUT_PAID,
            'payout_paid_at' => now(),
        ]);

        $store = $order->rfq?->seller?->store_name ?? 'seller';

        return redirect()
            ->route('admin.b2b-payout')
            ->with('success', "Pencairan {$order->order_number} untuk {$store} ditandai sudah dibayar.");
    }
    public function customerSupport(Request $request)
    {
        $statusFilter = $request->get('status', 'semua');
        $search = $request->get('search');

        $query = Support::whereHas('user', function($q) {
            $q->where('role', 'customer');
        })->with('user');

        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('full_name', 'like', "%$search%");
                  });
            });
        }

        $tickets = $query->latest()->get();

        $stats = [
            'open' => Support::whereHas('user', fn($q) => $q->where('role', 'customer'))->where('status', 'pending')->count(),
            'replied' => Support::whereHas('user', fn($q) => $q->where('role', 'customer'))->where('status', 'replied')->count(),
            'resolved' => Support::whereHas('user', fn($q) => $q->where('role', 'customer'))->where('status', 'resolved')->count(),
        ];

        return view('Admin.customer-support', compact('tickets', 'stats', 'statusFilter'));
    }

    public function sellerSupport(Request $request)
    {
        $statusFilter = $request->get('status', 'semua');
        $search = $request->get('search');
        
        $query = Support::whereHas('user', function($q) {
            $q->where('role', 'seller');
        })->with('user');

        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('full_name', 'like', "%$search%");
                  });
            });
        }

        $tickets = $query->latest()->get();

        $stats = [
            'open' => Support::whereHas('user', fn($q) => $q->where('role', 'seller'))->where('status', 'pending')->count(),
            'replied' => Support::whereHas('user', fn($q) => $q->where('role', 'seller'))->where('status', 'replied')->count(),
            'resolved' => Support::whereHas('user', fn($q) => $q->where('role', 'seller'))->where('status', 'resolved')->count(),
        ];

        return view('Admin.seller-support', compact('tickets', 'stats', 'statusFilter'));
    }

    public function designerSupport(Request $request)
    {
        $statusFilter = $request->get('status', 'semua');
        $search = $request->get('search');
        
        $query = Support::whereHas('user', function($q) {
            $q->where('role', 'designer');
        })->with('user');

        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('subject', 'like', "%$search%")
                  ->orWhere('message', 'like', "%$search%")
                  ->orWhereHas('user', function($uq) use ($search) {
                      $uq->where('full_name', 'like', "%$search%");
                  });
            });
        }

        $tickets = $query->latest()->get();

        $stats = [
            'open' => Support::whereHas('user', fn($q) => $q->where('role', 'designer'))->where('status', 'pending')->count(),
            'replied' => Support::whereHas('user', fn($q) => $q->where('role', 'designer'))->where('status', 'replied')->count(),
            'resolved' => Support::whereHas('user', fn($q) => $q->where('role', 'designer'))->where('status', 'resolved')->count(),
        ];

        return view('Admin.designer-support', compact('tickets', 'stats', 'statusFilter'));
    }

    public function replySupport(Request $request, $id)
    {
        $support = Support::findOrFail($id);
        $support->update([
            'admin_reply' => $request->reply,
            'status' => 'replied'
        ]);

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    public function updateSupportStatus(Request $request, $id)
    {
        $support = Support::findOrFail($id);
        $support->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }

    public function portfolioValidation(Request $request)
    {
        $statusFilter = $request->get('status', 'pending'); // Default to pending

        $query = \App\Models\DesignerPortfolio::with(['designer.user']);

        if ($statusFilter && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        $portfolios = $query->latest()->get();

        $stats = [
            'pending' => \App\Models\DesignerPortfolio::where('status', 'pending')->count(),
            'approved' => \App\Models\DesignerPortfolio::where('status', 'approved')->count(),
            'rejected' => \App\Models\DesignerPortfolio::where('status', 'rejected')->count(),
            'total' => \App\Models\DesignerPortfolio::count(),
        ];

        return view('Admin.portofolio-validation', compact('portfolios', 'stats', 'statusFilter'));
    }

    public function approvePortfolio($id)
    {
        $portfolio = \App\Models\DesignerPortfolio::findOrFail($id);
        $portfolio->update(['status' => 'approved']);

        return back()->with('success', 'Portofolio telah disetujui dan dipublikasikan.');
    }

    public function rejectPortfolio(Request $request, $id)
    {
        $portfolio = \App\Models\DesignerPortfolio::findOrFail($id);
        $portfolio->update(['status' => 'rejected']);

        return back()->with('success', 'Portofolio telah ditolak.');
    }

    public function updateSettings(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|min:8|confirmed',
        ], [
            'current_password.required_with' => 'Password saat ini wajib diisi jika Anda ingin mengganti password baru.',
            'new_password.min' => 'Password baru minimal harus terdiri dari 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        if ($request->filled('new_password')) {
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
        }

        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function designerChat(Request $request, $userId = null)
    {
        $adminId = \Illuminate\Support\Facades\Auth::id();
        $search = $request->input('search');

        // Only designers who chatted with admin
        $conversations = \App\Models\Chat::where(function($q) use ($adminId) {
            $q->where('receiver_id', $adminId)->orWhere('sender_id', $adminId);
        })
        ->whereHas('sender', function($q) { $q->where('role', 'designer'); })
        ->orWhereHas('receiver', function($q) { $q->where('role', 'designer'); })
        ->with(['sender', 'receiver'])
        ->latest()
        ->get()
        ->map(function ($chat) use ($adminId) {
            return $chat->sender_id == $adminId ? $chat->receiver : $chat->sender;
        })
        ->filter(function($user) { return $user->role == 'designer'; })
        ->unique('id')
        ->values();

        if ($search) {
            $conversations = $conversations->filter(function ($user) use ($search) {
                return $user && stripos($user->full_name, $search) !== false;
            })->values();
        }

        $activeChat = null;
        $messages = [];

        if ($userId) {
            $activeChat = \App\Models\User::findOrFail($userId);
            
            $messages = \App\Models\Chat::where(function ($q) use ($adminId, $userId) {
                $q->where('sender_id', $adminId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($adminId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $adminId);
            })
            ->oldest()
            ->get();

            // Mark as read
            \App\Models\Chat::where('sender_id', $userId)
                ->where('receiver_id', $adminId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('Admin.designer-chat', compact('conversations', 'activeChat', 'messages'));
    }

    public function sendDesignerChat(Request $request)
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
            'sender_id' => \Illuminate\Support\Facades\Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message ?? '',
            'attachment' => $attachmentPath,
        ]);

        return back();
    }

    /**
     * Toggle status aktif/nonaktif layanan proyek B2B untuk toko seller.
     */
}
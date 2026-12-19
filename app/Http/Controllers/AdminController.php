<?php

namespace App\Http\Controllers;

use App\Mail\ContactReplyMail;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard overview.
     */
    public function dashboard(Request $request): View
    {
        $totalMessages = Message::count();
        $unreadCount = Message::where('is_read', false)->count();
        $approvedReviews = Testimoni::where('is_approved', true);
        $reviewCount = (clone $approvedReviews)->count();
        $pendingReviewCount = Testimoni::where('is_approved', false)->count();
        $averageRating = $reviewCount > 0 ? round((float) (clone $approvedReviews)->avg('rating'), 1) : 0;

        $catalogSearch = trim((string) $request->query('catalog_search', ''));
        $catalogStatus = strtolower(trim((string) $request->query('catalog_status', '')));
        if (! in_array($catalogStatus, ['aktif', 'draf'], true)) {
            $catalogStatus = '';
        }

        $catalogCounts = [
            'all' => Product::count(),
            'aktif' => Product::where('status', 'aktif')->count(),
            'draf' => Product::where('status', '!=', 'aktif')->count(),
        ];
        $kpis = [
            [
                'label' => 'Total pengunjung',
                'icon' => 'ph-eye',
                'value' => '12.840',
                'badge' => '18,6%',
                'hint' => 'vs bulan lalu',
            ],
            [
                'label' => 'Katalog aktif',
                'icon' => 'ph-cube',
                'value' => Product::where('status', 'aktif')->count(),
                'badge' => '+ ' . Product::where('created_at', '>=', now()->startOfMonth())->count(),
                'hint' => 'anggrek baru bulan ini',
            ],
            [
                'label' => 'Pesan masuk',
                'icon' => 'ph-chat-text',
                'value' => $totalMessages,
                'badge' => $unreadCount . ' belum dibaca',
                'hint' => 'butuh tanggapan Anda',
            ],
            [
                'label' => 'Rata-rata ulasan',
                'icon' => 'ph-star',
                'value' => $reviewCount > 0 ? number_format($averageRating, 1, ',', '.') . ' / 5' : '-',
                'badge' => $reviewCount . ' ulasan',
                'hint' => 'dari pencinta anggrek',
            ],
        ];

        $visitorSeries = [
            ['date' => '01 Nov', 'value' => 240],
            ['date' => '02 Nov', 'value' => 270],
            ['date' => '03 Nov', 'value' => 265],
            ['date' => '04 Nov', 'value' => 295],
            ['date' => '05 Nov', 'value' => 305],
            ['date' => '06 Nov', 'value' => 270],
            ['date' => '07 Nov', 'value' => 325],
            ['date' => '08 Nov', 'value' => 335],
            ['date' => '09 Nov', 'value' => 310],
            ['date' => '10 Nov', 'value' => 365],
            ['date' => '11 Nov', 'value' => 395],
            ['date' => '12 Nov', 'value' => 425],
            ['date' => '13 Nov', 'value' => 405],
            ['date' => '14 Nov', 'value' => 370],
            ['date' => '15 Nov', 'value' => 410],
            ['date' => '16 Nov', 'value' => 445],
            ['date' => '17 Nov', 'value' => 475],
            ['date' => '18 Nov', 'value' => 495],
            ['date' => '19 Nov', 'value' => 465],
            ['date' => '20 Nov', 'value' => 505],
            ['date' => '21 Nov', 'value' => 525],
            ['date' => '22 Nov', 'value' => 500],
            ['date' => '23 Nov', 'value' => 545],
            ['date' => '24 Nov', 'value' => 580],
            ['date' => '25 Nov', 'value' => 540],
            ['date' => '26 Nov', 'value' => 605],
            ['date' => '27 Nov', 'value' => 565],
            ['date' => '28 Nov', 'value' => 645],
            ['date' => '29 Nov', 'value' => 600],
            ['date' => '30 Nov', 'value' => 675],
        ];

        $marketplaceClicks = [
            [
                'name' => 'Shopee',
                'clicks' => '724 klik',
                'percent' => 58,
                'bar_class' => 'progress-bar__fill--green',
            ],
            [
                'name' => 'TikTok Shop',
                'clicks' => '337 klik',
                'percent' => 27,
                'bar_class' => 'progress-bar__fill--dark',
            ],
            [
                'name' => 'Instagram',
                'clicks' => '187 klik',
                'percent' => 15,
                'bar_class' => 'progress-bar__fill--soft',
            ],
        ];

        $orchids = Product::query()
            ->when($catalogSearch !== '', function ($query) use ($catalogSearch) {
                $like = '%' . $catalogSearch . '%';

                $query->where(function ($searchQuery) use ($like) {
                    $searchQuery->where('name', 'like', $like)
                        ->orWhere('sku', 'like', $like);
                });
            })
            ->when($catalogStatus === 'aktif', fn ($query) => $query->where('status', 'aktif'))
            ->when($catalogStatus === 'draf', fn ($query) => $query->where('status', '!=', 'aktif'))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'catalog_page')
            ->withQueryString()
            ->fragment('katalog-anggrek');

        $recentMessages = Message::latest()
            ->orderByDesc('id')
            ->take(5)
            ->get()
            ->map(function ($m) {
                return [
                    'sender' => $m->sender_name,
                    'time' => $m->created_at->diffForHumans(),
                    'excerpt' => \Illuminate\Support\Str::limit($m->body, 60),
                    'unread' => ! $m->is_read,
                ];
            });

        $orders = Order::latest()->get();
        $latestReviews = Testimoni::where('is_approved', true)
            ->latest('created_at')
            ->take(2)
            ->get();

        return view('admin.dashboard', compact(
            'kpis',
            'visitorSeries',
            'marketplaceClicks',
            'orchids',
            'recentMessages',
            'orders',
            'unreadCount',
            'reviewCount',
            'pendingReviewCount',
            'averageRating',
            'latestReviews',
            'catalogSearch',
            'catalogStatus',
            'catalogCounts'
        ));
    }

    public function create(): View
    {
        // Memanggil file view resources/views/admin/product-create.blade.php
        return view('admin.product-create');
    }

    public function edit($id): View
    {
        // Cari produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Lempar ke view edit dengan membawa data produk
        return view('admin.product-edit', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            // Validasi SKU unik, kecuali untuk produk ini sendiri
            'sku' => 'required|string|unique:products,sku,' . $id,
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:aktif,draf',
        ]);

        // 2. Cari produk dan update datanya
        $product = Product::findOrFail($id);
        $product->update([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
        ]);

        // 3. Kembali ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:aktif,draf',
        ]);

        Product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'stock' => $request->stock,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Anggrek berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        // Cari produk berdasarkan ID
        $product = Product::findOrFail($id);

        // Hapus produk dari database
        $product->delete();

        // Kembali ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Produk berhasil dihapus!');
    }

    public function orders(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $paymentStatus = strtolower(trim((string) $request->query('payment_status', '')));
        $orderStatus = strtolower(trim((string) $request->query('order_status', '')));

        $paymentStatusMap = [
            'pending' => ['pending', 'pending_verification'],
            'paid' => ['paid'],
            'failed' => ['failed'],
            'cancelled' => ['cancelled'],
            'refunded' => ['refunded'],
        ];
        $orderStatusMap = [
            'pending' => ['pending', 'menunggu_validasi', 'diproses'],
            'shipped' => ['shipped', 'dikirim'],
            'delivered' => ['delivered', 'selesai'],
            'cancelled' => ['cancelled'],
        ];

        if (! isset($paymentStatusMap[$paymentStatus])) {
            $paymentStatus = '';
        }
        if (! isset($orderStatusMap[$orderStatus])) {
            $orderStatus = '';
        }

        $orders = Order::query()
            ->with('items', 'user')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';

                $query->where(function ($searchQuery) use ($like) {
                    $searchQuery->where('order_code', 'like', $like)
                        ->orWhere('business_name', 'like', $like)
                        ->orWhere('contact_person', 'like', $like)
                        ->orWhere('whatsapp', 'like', $like)
                        ->orWhereHas('items', function ($itemQuery) use ($like) {
                            $itemQuery->where('product_name', 'like', $like);
                        });
                });
            })
            ->when($paymentStatus !== '', function ($query) use ($paymentStatus, $paymentStatusMap) {
                $query->whereIn('payment_status', $paymentStatusMap[$paymentStatus]);
            })
            ->when($orderStatus !== '', function ($query) use ($orderStatus, $orderStatusMap) {
                $query->whereIn('order_status', $orderStatusMap[$orderStatus]);
            })
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders', compact('orders', 'search', 'paymentStatus', 'orderStatus'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('items', 'user')->findOrFail($id);

        return view('admin.order-detail', compact('order'));
    }

    public function validatePayment($id): RedirectResponse
    {
        $order = Order::findOrFail($id);

        if ($order->payment_status === 'paid') {
            return redirect()->back()->with('error', 'Pembayaran pesanan ini sudah divalidasi sebelumnya.');
        }

        if (in_array($order->payment_status, ['cancelled', 'refunded'], true) || $order->order_status === 'cancelled') {
            return redirect()->back()->with('error', 'Pesanan sudah dibatalkan. Pembayaran tidak dapat divalidasi.');
        }

        if (! in_array($order->payment_status, ['pending', 'pending_verification'], true)) {
            return redirect()->back()->with('error', 'Status pembayaran tidak dapat divalidasi.');
        }

        $order->payment_status = 'paid';
        $order->save();
        $order->sendStatusEmail('paid');

        return redirect()->back()->with('success', 'Pembayaran berhasil divalidasi. Status pesanan menjadi LUNAS.');
    }

    public function updateShipping(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|in:pending,shipped,delivered',
        ]);

        $order = Order::findOrFail($id);

        // Hanya bisa update pengiriman jika sudah dibayar
        if ($order->payment_status !== 'paid') {
            return redirect()->back()->with('error', 'Pembayaran belum divalidasi. Tidak bisa mengubah status pengiriman.');
        }

        $oldStatus = $order->order_status;
        $order->order_status = $request->order_status;
        $order->save();

        if ($oldStatus !== $order->order_status) {
            $order->sendStatusEmail('shipping');
        }

        return redirect()->back()->with('success', 'Status pengiriman berhasil diupdate.');
    }

    public function messages(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtolower(trim((string) $request->query('status', '')));

        if (! in_array($status, ['unread', 'read', 'replied'], true)) {
            $status = '';
        }

        $counts = [
            'all' => Message::count(),
            'unread' => Message::where('is_read', false)->count(),
            'read' => Message::where('is_read', true)->count(),
            'replied' => Message::whereNotNull('admin_reply')->count(),
        ];

        $messages = Message::query()
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';

                $query->where(function ($searchQuery) use ($like) {
                    $searchQuery->where('sender_name', 'like', $like)
                        ->orWhere('sender_contact', 'like', $like)
                        ->orWhere('body', 'like', $like)
                        ->orWhere('admin_reply', 'like', $like);
                });
            })
            ->when($status === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($status === 'read', fn ($query) => $query->where('is_read', true))
            ->when($status === 'replied', fn ($query) => $query->whereNotNull('admin_reply'))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $unreadCount = $counts['unread'];

        return view('admin.messages', compact('messages', 'unreadCount', 'counts', 'search', 'status'));
    }

    public function markMessageRead($id): RedirectResponse
    {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => true]);

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function replyMessage(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'admin_reply' => ['nullable', 'string', 'max:2000'],
        ]);

        $message = Message::findOrFail($id);
        $reply = trim((string) ($validated['admin_reply'] ?? ''));

        $message->is_read = true;

        if ($reply === '') {
            $message->admin_reply = null;
            $message->replied_at = null;
            $message->save();

            return back()->with('success', 'Balasan pesan dihapus.');
        }

        $message->admin_reply = $reply;
        $message->replied_at = now();
        $message->save();

        $emailSent = false;
        $contact = trim((string) $message->sender_contact);

        if ($contact !== '' && filter_var($contact, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($contact)->send(new ContactReplyMail($message));
                $emailSent = true;
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $successMessage = $emailSent
            ? 'Balasan tersimpan dan dikirim ke email pengirim.'
            : 'Balasan tersimpan. Kontak pengirim bukan email valid, jadi balasan tidak dikirim otomatis.';

        return back()->with('success', $successMessage);
    }

    public function deleteMessage($id): RedirectResponse
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return back()->with('success', 'Pesan berhasil dihapus.');
    }

    public function reviews(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtolower(trim((string) $request->query('status', '')));

        if (! in_array($status, ['pending', 'approved'], true)) {
            $status = '';
        }

        $counts = [
            'all' => Testimoni::count(),
            'pending' => Testimoni::where('is_approved', false)->count(),
            'approved' => Testimoni::where('is_approved', true)->count(),
        ];

        $reviews = Testimoni::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . $search . '%';

                $query->where(function ($searchQuery) use ($like) {
                    $searchQuery->where('nama_pelanggan', 'like', $like)
                        ->orWhere('role', 'like', $like)
                        ->orWhere('isi_ulasan', 'like', $like)
                        ->orWhere('admin_reply', 'like', $like)
                        ->orWhereHas('user', function ($userQuery) use ($like) {
                            $userQuery->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        });
                });
            })
            ->when($status === 'pending', fn ($query) => $query->where('is_approved', false))
            ->when($status === 'approved', fn ($query) => $query->where('is_approved', true))
            ->latest('created_at')
            ->orderByDesc('id_testimoni')
            ->paginate(10)
            ->withQueryString();

        $pendingCount = $counts['pending'];
        $approvedCount = $counts['approved'];

        return view('admin.reviews', compact('reviews', 'pendingCount', 'approvedCount', 'counts', 'search', 'status'));
    }

    public function approveReview($id): RedirectResponse
    {
        $review = Testimoni::findOrFail($id);
        $review->update(['is_approved' => true]);

        return back()->with('success', 'Ulasan berhasil disetujui dan tampil di halaman utama.');
    }

    public function unapproveReview($id): RedirectResponse
    {
        $review = Testimoni::findOrFail($id);
        $review->update(['is_approved' => false]);

        return back()->with('success', 'Ulasan berhasil disembunyikan dari halaman utama.');
    }

    public function replyReview(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'admin_reply' => ['nullable', 'string', 'max:1000'],
        ]);

        $review = Testimoni::findOrFail($id);
        $review->admin_reply = $request->filled('admin_reply') ? trim($request->input('admin_reply')) : null;
        $review->save();

        return back()->with('success', 'Balasan ulasan berhasil disimpan.');
    }

    public function deleteReview($id): RedirectResponse
    {
        $review = Testimoni::findOrFail($id);
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    public function approveCancel($id)
    {
        $order = Order::findOrFail($id);

        if (!$order->cancel_requested_at) {
            return back()->with('error', 'Tidak ada permintaan pembatalan.');
        }

        $order->order_status = 'cancelled';
        $order->payment_status = 'refunded';
        $order->refund_status = 'refunded';
        $order->cancelled_at = now();
        $order->save();

        return back()->with('success', 'Pembatalan disetujui. Status pesanan menjadi CANCELLED & REFUNDED.');
    }

    public function rejectCancel($id)
    {
        $order = Order::findOrFail($id);

        $order->cancel_reason = null;
        $order->cancel_requested_at = null;
        $order->refund_status = 'none';
        $order->save();

        return back()->with('success', 'Permintaan pembatalan ditolak. Pesanan kembali diproses.');
    }
}

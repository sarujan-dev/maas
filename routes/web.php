<?php

use App\Http\Controllers\OtpController;
use App\Http\Controllers\Vendor\VendorProfileController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Vendor\ChatController as VendorChatController;
use App\Http\Controllers\Admin\VendorApprovalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\User\MarketplaceController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\User\ChatbotController;
use App\Http\Controllers\User\ChatController as UserChatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
 use App\Http\Controllers\Admin\ReportController;

// ── Home ──
Route::get('/', function () {
    $categories = \App\Models\Category::all();
    $topVendors = [];
    foreach ($categories as $category) {
        $vendor = \App\Models\Vendor::with(['category', 'ratings'])
            ->where('status', 'approved')
            ->where('category_id', $category->id)
            ->get()
            ->sortByDesc(fn($v) => $v->averageRating())
            ->first();
        if ($vendor) $topVendors[] = $vendor;
    }
    $useFallbackMock = empty($topVendors);
    return view('welcome', compact('categories', 'topVendors', 'useFallbackMock'));
})->name('welcome');

// ── OTP ──
Route::get('/verify-otp',  [OtpController::class, 'show'])  ->name('otp.verify');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.submit');
Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');

// ══════════════════════════════════════════════
// USER ROUTES
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:user,admin'])->group(function () {

    Route::get('/user/home', [MarketplaceController::class, 'index'])->name('user.home');
    Route::get('/user/vendors/{id}', [MarketplaceController::class, 'vendorProfile'])->name('user.vendor');

    // Cart
    Route::get('/user/cart',         [CartController::class, 'index'])      ->name('user.cart');
    Route::get('/user/cart/json',    [CartController::class, 'getCartJson'])->name('user.cart.json');
    Route::post('/user/cart/add',    [CartController::class, 'add'])        ->name('user.cart.add');
    Route::post('/user/cart/update', [CartController::class, 'update'])     ->name('user.cart.update');
    Route::post('/user/cart/remove', [CartController::class, 'remove'])     ->name('user.cart.remove');
    Route::post('/user/cart/clear',  [CartController::class, 'clear'])      ->name('user.cart.clear');

    // Orders
    Route::get('/user/orders',            [UserOrderController::class, 'index'])->name('user.orders');
    Route::post('/user/orders',           [UserOrderController::class, 'store'])->name('user.orders.store');
    Route::get('/user/orders/{id}/track', [UserOrderController::class, 'track'])->name('user.orders.track');

    Route::get('/user/orders/{id}/status', function ($id) {
        $order = \App\Models\Order::where('user_id', auth()->id())->findOrFail($id);
        return response()->json(['status' => $order->status]);
    })->name('user.orders.status');

    Route::get('/user/profile',         [ProfileController::class, 'showUser'])        ->name('user.profile');
Route::put('/user/profile',         [ProfileController::class, 'updateUser'])       ->name('user.profile.update');
Route::post('/user/profile/avatar', [ProfileController::class, 'uploadUserAvatar']) ->name('user.profile.avatar');

    Route::post('/user/orders/save-location', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'lat'      => 'required|numeric',
            'lng'      => 'required|numeric',
            'order_id' => 'required|exists:orders,id',
        ]);
        $order = \App\Models\Order::where('user_id', auth()->id())->findOrFail($request->order_id);
        $order->update(['delivery_lat' => $request->lat, 'delivery_lng' => $request->lng]);
        return response()->json(['success' => true]);
    })->name('user.save.location');

    // Chat (user ↔ vendor)
    Route::get('/user/chat', function () {
        $latestOrder = \App\Models\Order::where('user_id', auth()->id())->latest()->first();
        if ($latestOrder) {
            return redirect()->route('user.chat', $latestOrder->id);
        }
        return view('user.chat-empty');
    })->name('user.chat.history');

    Route::get('/user/orders/{id}/chat',  [UserChatController::class, 'index'])->name('user.chat');
    Route::post('/user/orders/{id}/chat', [UserChatController::class, 'send']) ->name('user.chat.send');

    // Chat polling
    Route::get('/user/orders/{id}/chat/poll', function ($id, \Illuminate\Http\Request $request) {
        $order    = \App\Models\Order::where('user_id', auth()->id())->findOrFail($id);
        $messages = \App\Models\Message::with('sender')
            ->where('order_id', $id)
            ->where('id', '>', $request->last_id ?? 0)
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => [
                'id'          => $m->id,
                'message'     => $m->message,
                'sender_id'   => $m->sender_id,
                'sender_name' => $m->sender->name,
                'created_at'  => $m->created_at->format('h:i A'),
            ]);
        return response()->json(['messages' => $messages]);
    })->name('user.chat.poll');

    // Ratings & Chatbot
    Route::post('/user/ratings', [RatingController::class, 'store'])->name('user.ratings.store');
    Route::post('/user/chatbot', [ChatbotController::class, 'chat'])->name('user.chatbot');
    Route::get('/user/chatbot', function () {
        return view('user.chatbot');
    })->name('user.chatbot.view');

    // Track vendor
    Route::get('/user/track-vendor/{id}', function ($id) {
        $vendor = \App\Models\Vendor::with(['category', 'location', 'products'])
            ->where('status', 'approved')
            ->findOrFail($id);
        return view('user.track-vendor', compact('vendor'));
    })->name('user.track.vendor');
});

// ══════════════════════════════════════════════
// VENDOR ROUTES
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:vendor,admin'])->group(function () {

    Route::get('/vendor/profile/create', [VendorProfileController::class, 'create'])->name('vendor.profile.create');
    Route::post('/vendor/profile',       [VendorProfileController::class, 'store'])  ->name('vendor.profile.store');
    Route::get('/vendor/pending',        [VendorProfileController::class, 'pending'])->name('vendor.pending');

    Route::middleware(['vendor.approved'])->group(function () {

        // Dashboard
        Route::get('/vendor/dashboard', fn() => view('vendor.dashboard'))->name('vendor.dashboard');

        // Stats
        Route::get('/vendor/stats', function () {
            $vendor = auth()->user()->vendor;
            $orders = \App\Models\Order::where('vendor_id', $vendor->id)
                ->whereDate('created_at', today())->get();
            return response()->json([
                'orders'   => $orders->count(),
                'earnings' => $orders->where('status', 'delivered')->sum('total_amount'),
                'pending'  => $orders->where('status', 'pending')->count(),
            ]);
        })->name('vendor.stats');

        // GPS update
        Route::post('/vendor/location/update', function (\Illuminate\Http\Request $request) {
            $request->validate(['lat' => 'required|numeric', 'lng' => 'required|numeric']);
            $vendor = auth()->user()->vendor;
            if (!$vendor) return response()->json(['success' => false]);
            \App\Models\Location::updateOrCreate(
                ['vendor_id' => $vendor->id],
                [
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                    'updated_at' => now(),
                ]
            );
            $vendor->update(['is_online' => true]);
            event(new \App\Events\VendorLocationUpdated($vendor->id, $request->lat, $request->lng));
            return response()->json(['success' => true]);
        })->name('vendor.location.update');

        Route::post('/vendor/location/offline', function () {
            $vendor = auth()->user()->vendor;
            if ($vendor) $vendor->update(['is_online' => false]);
            return response()->json(['success' => true]);
        })->name('vendor.location.offline');

        // Routes restricted for garbage vendors
        Route::middleware(['block.garbage'])->group(function () {
            // Active order location
            Route::get('/vendor/active-order-location', function () {
                $vendor = auth()->user()->vendor;
                $order  = \App\Models\Order::where('vendor_id', $vendor->id)
                    ->whereIn('status', ['accepted', 'on_the_way'])->latest()->first();
                if (!$order || !$order->delivery_lat) {
                    return response()->json(['lat' => null, 'lng' => null]);
                }
                return response()->json([
                    'lat'     => $order->delivery_lat,
                    'lng'     => $order->delivery_lng,
                    'address' => $order->delivery_address,
                ]);
            })->name('vendor.active.order');

            // Active orders locations (all)
            Route::get('/vendor/active-orders-locations', function () {
                $vendor = auth()->user()->vendor;
                if (!$vendor) return response()->json(['orders' => []]);
                $orders = \App\Models\Order::with('user')
                    ->where('vendor_id', $vendor->id)
                    ->whereIn('status', ['accepted', 'on_the_way'])
                    ->whereNotNull('delivery_lat')
                    ->get()
                    ->map(fn($o) => [
                        'id'           => $o->id,
                        'order_number' => $o->order_number,
                        'customer'     => $o->user->name,
                        'lat'          => $o->delivery_lat,
                        'lng'          => $o->delivery_lng,
                        'total'        => $o->total_amount,
                        'status'       => $o->status,
                    ]);
                return response()->json(['orders' => $orders]);
            })->name('vendor.active.orders.locations');

            // Unread messages
            Route::get('/vendor/unread-messages', function () {
                $count = \App\Models\Message::where('receiver_id', auth()->id())
                    ->where('is_read', false)->count();
                return response()->json(['count' => $count]);
            })->name('vendor.unread.messages');

            // ── Products (all on one page — no create/edit routes needed) ──
            Route::get('/vendor/products',               [ProductController::class, 'index'])         ->name('vendor.products.index');
            Route::post('/vendor/products',              [ProductController::class, 'store'])         ->name('vendor.products.store');
            Route::put('/vendor/products/{id}',          [ProductController::class, 'update'])        ->name('vendor.products.update');
            Route::delete('/vendor/products/{id}',       [ProductController::class, 'destroy'])       ->name('vendor.products.destroy');
            Route::post('/vendor/products/{id}/toggle',  [ProductController::class, 'toggle'])        ->name('vendor.products.toggle');
            Route::post('/vendor/products/{id}/quantity',[ProductController::class, 'updateQuantity'])->name('vendor.products.quantity');
            Route::post('/vendor/products/{id}/image',   [ProductController::class, 'uploadImage'])   ->name('vendor.products.image');

            // ── Orders ──
            Route::get('/vendor/orders',                    [VendorOrderController::class, 'index'])            ->name('vendor.orders');
            Route::post('/vendor/orders/{id}/accept',       [VendorOrderController::class, 'accept'])           ->name('vendor.orders.accept');
            Route::post('/vendor/orders/{id}/on-the-way',   [VendorOrderController::class, 'onTheWay'])         ->name('vendor.orders.ontheway');
            Route::post('/vendor/orders/{id}/verify-otp',   [VendorOrderController::class, 'verifyDeliveryOtp'])->name('vendor.orders.verify-otp');
            Route::post('/vendor/orders/{id}/reject',       [VendorOrderController::class, 'reject'])           ->name('vendor.orders.reject');

            // ── Chat (vendor ↔ customer) ──
            Route::get('/vendor/chat',              [VendorChatController::class, 'history'])->name('vendor.chat.history');
            Route::get('/vendor/orders/{id}/chat',  [VendorChatController::class, 'index']) ->name('vendor.chat');
            Route::post('/vendor/orders/{id}/chat', [VendorChatController::class, 'send'])  ->name('vendor.chat.send');

            // Chat polling
            Route::get('/vendor/orders/{id}/chat/poll', function ($id, \Illuminate\Http\Request $request) {
                $vendor   = auth()->user()->vendor;
                $order    = \App\Models\Order::where('vendor_id', $vendor->id)->findOrFail($id);
                $messages = \App\Models\Message::with('sender')
                    ->where('order_id', $id)
                    ->where('id', '>', $request->last_id ?? 0)
                    ->orderBy('created_at')
                    ->get()
                    ->map(fn($m) => [
                        'id'          => $m->id,
                        'message'     => $m->message,
                        'sender_id'   => $m->sender_id,
                        'sender_name' => $m->sender->name,
                        'created_at'  => $m->created_at->format('h:i A'),
                    ]);
                return response()->json(['messages' => $messages]);
            })->name('vendor.chat.poll');

            // Track Order
            Route::get('/vendor/track-order', function () {
                $vendor = auth()->user()->vendor;
                if (!$vendor) return redirect()->route('vendor.profile.create');
                return view('vendor.track-order');
            })->name('vendor.track-order');

            // Ratings
            Route::get('/vendor/ratings', function () {
                return view('vendor.ratings');
            })->name('vendor.ratings');
        });

        // ── Vendor Route ──
        Route::get('/vendor/route', function () {
            $vendor = auth()->user()->vendor;
            $route  = \App\Models\VendorRoute::where('vendor_id', $vendor->id)->latest()->first();
            return view('vendor.route', compact('route'));
        })->name('vendor.route');

        Route::post('/vendor/route/save', function (\Illuminate\Http\Request $request) {
            $vendor = auth()->user()->vendor;
            $coords = json_decode($request->route_coordinates, true);
            if (!$coords) {
                return response()->json(['success' => false, 'message' => 'Invalid coordinates']);
            }
            \App\Models\VendorRoute::updateOrCreate(
                ['vendor_id' => $vendor->id],
                [
                    'route_coordinates' => $coords,
                    'total_distance'    => $request->total_distance ?? 0,
                    'route_name'        => $request->route_name ?? 'My Route',
                    'is_active'         => true,
                ]
            );
            return response()->json(['success' => true]);
        })->name('vendor.route.save');

        Route::delete('/vendor/route', function () {
            $vendor = auth()->user()->vendor;
            \App\Models\VendorRoute::where('vendor_id', $vendor->id)->delete();
            return response()->json(['success' => true]);
        })->name('vendor.route.delete');

        Route::get('/vendor/profile',         [ProfileController::class, 'showVendor'])        ->name('vendor.profile');
        Route::put('/vendor/profile',         [ProfileController::class, 'updateVendor'])       ->name('vendor.profile.update');
        Route::post('/vendor/profile/avatar', [ProfileController::class, 'uploadVendorAvatar']) ->name('vendor.profile.avatar');
    }); // end vendor.approved
}); // end vendor middleware

// ══════════════════════════════════════════════
// ADMIN ROUTES
// ══════════════════════════════════════════════
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/vendors',               [VendorApprovalController::class, 'index'])  ->name('admin.vendors');
    Route::post('/admin/vendors/{id}/approve', [VendorApprovalController::class, 'approve'])->name('admin.vendors.approve');
    Route::post('/admin/vendors/{id}/reject',  [VendorApprovalController::class, 'reject']) ->name('admin.vendors.reject');

    Route::get('/admin/users',               [AdminUserController::class, 'index'])  ->name('admin.users');
    Route::post('/admin/users/{id}/block',   [AdminUserController::class, 'block'])  ->name('admin.users.block');
    Route::post('/admin/users/{id}/unblock', [AdminUserController::class, 'unblock'])->name('admin.users.unblock');

    Route::get('/admin/orders',   [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/admin/tracking', fn() => view('admin.tracking'))        ->name('admin.tracking');

Route::get('/admin/reports/orders',  [ReportController::class, 'ordersReport']) ->name('admin.reports.orders');
Route::get('/admin/reports/vendors', [ReportController::class, 'vendorsReport'])->name('admin.reports.vendors');
Route::get('/admin/reports/users',   [ReportController::class, 'usersReport'])  ->name('admin.reports.users');
    });

// ══════════════════════════════════════════════
// PUBLIC API ROUTES
// ══════════════════════════════════════════════
Route::get('/api/vendors/locations', function () {
    $vendors = \App\Models\Vendor::with(['category', 'location'])
        ->where('status', 'approved')
        ->whereHas('location')
        ->get()
        ->map(fn($v) => [
            'id'            => $v->id,
            'name'          => $v->business_name,
            'emoji'         => $v->category->emoji  ?? '🚐',
            'category'      => $v->category->name   ?? '',
            'category_slug' => $v->category->slug   ?? '',
            'lat'           => $v->location->lat,
            'lng'           => $v->location->lng,
        ]);
    return response()->json($vendors);
});

Route::get('/api/vendor/{id}/location', function ($id) {
    $location = \App\Models\Location::where('vendor_id', $id)->first();
    if (!$location) return response()->json(['lat' => null, 'lng' => null]);
    return response()->json(['lat' => $location->lat, 'lng' => $location->lng]);
});

Route::get('/api/vendor/{id}/rating', function ($id) {
    $vendor = \App\Models\Vendor::find($id);
    if (!$vendor) return response()->json(['rating' => 0, 'total' => 0]);
    return response()->json([
        'rating' => round($vendor->averageRating(), 1),
        'total'  => $vendor->totalRatings(),
    ]);
});

Route::get('/api/vendor/{id}/route', function ($id) {
    $route = \App\Models\VendorRoute::where('vendor_id', $id)
        ->where('is_active', true)->latest()->first();

    if (!$route) return response()->json(['route' => null]);

    $coords = $route->route_coordinates;
    if (is_string($coords)) {
        $coords = json_decode($coords, true);
    }

    return response()->json([
        'route' => [
            'id'                => $route->id,
            'vendor_id'         => $route->vendor_id,
            'route_name'        => $route->route_name,
            'route_coordinates' => $coords,
            'total_distance'    => $route->total_distance,
            'is_active'         => $route->is_active,
        ]
    ]);
});

// ══════════════════════════════════════════════
// TEST ROUTES (remove in production)
// ══════════════════════════════════════════════
Route::get('/test/set-location', function () {
    $vendor = \App\Models\Vendor::first();
    \App\Models\Location::updateOrCreate(
        ['vendor_id' => $vendor->id],
        ['lat' => 7.2083, 'lng' => 79.8358]
    );
    return 'Vendor location set! ✅';
})->middleware('auth');

Route::get('/test/gemini', function () {
    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'Content-Type'  => 'application/json',
        'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
        'HTTP-Referer'  => 'http://localhost',
        'X-Title'       => 'MaaS Platform',
    ])->post('https://openrouter.ai/api/v1/chat/completions', [
        'model'      => 'meta-llama/llama-3.3-70b-instruct:free',
        'messages'   => [['role' => 'user', 'content' => 'Say hello in one sentence']],
        'max_tokens' => 50,
    ]);
    return $response->json();
});

require __DIR__.'/auth.php';

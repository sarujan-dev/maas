<?php

use App\Http\Controllers\OtpController;
use App\Http\Controllers\Vendor\VendorProfileController;
use App\Http\Controllers\Vendor\ProductController;
use App\Http\Controllers\Vendor\OrderController as VendorOrderController;
use App\Http\Controllers\Admin\VendorApprovalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\User\MarketplaceController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\RatingController;
use App\Http\Controllers\User\ChatbotController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', function () {
    return redirect()->route('login');
});

// OTP routes
Route::get('/verify-otp',  [OtpController::class, 'show'])  ->name('otp.verify');
Route::post('/verify-otp', [OtpController::class, 'verify'])->name('otp.submit');
Route::post('/resend-otp', [OtpController::class, 'resend'])->name('otp.resend');

// ── User routes ──
Route::middleware(['auth', 'role:user,admin'])->group(function () {

    Route::get('/user/home', [MarketplaceController::class, 'index'])->name('user.home');
    Route::get('/user/vendors/{id}', [MarketplaceController::class, 'vendorProfile'])->name('user.vendor');

    Route::get('/user/cart',         [CartController::class, 'index']) ->name('user.cart');
    Route::post('/user/cart/add',    [CartController::class, 'add'])   ->name('user.cart.add');
    Route::post('/user/cart/remove', [CartController::class, 'remove'])->name('user.cart.remove');
    Route::post('/user/cart/clear',  [CartController::class, 'clear']) ->name('user.cart.clear');

    Route::get('/user/orders',            [UserOrderController::class, 'index']) ->name('user.orders');
    Route::post('/user/orders',           [UserOrderController::class, 'store']) ->name('user.orders.store');
    Route::get('/user/orders/{id}/track', [UserOrderController::class, 'track']) ->name('user.orders.track');

    Route::get('/user/orders/{id}/status', function ($id) {
        $order = \App\Models\Order::where('user_id', auth()->id())->findOrFail($id);
        return response()->json(['status' => $order->status]);
    })->name('user.orders.status');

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

    Route::post('/user/ratings', [RatingController::class, 'store'])->name('user.ratings.store');
    Route::post('/user/chatbot', [ChatbotController::class, 'chat'])->name('user.chatbot');

    Route::get('/user/track-vendor/{id}', function ($id) {
        $vendor = \App\Models\Vendor::with(['category', 'location', 'products'])
            ->where('status', 'approved')
            ->findOrFail($id);
        return view('user.track-vendor', compact('vendor'));
    })->name('user.track.vendor');
});

// ── Vendor routes ──
Route::middleware(['auth', 'role:vendor,admin'])->group(function () {

    Route::get('/vendor/profile/create', [VendorProfileController::class, 'create'])->name('vendor.profile.create');
    Route::post('/vendor/profile',       [VendorProfileController::class, 'store'])  ->name('vendor.profile.store');
    Route::get('/vendor/pending',        [VendorProfileController::class, 'pending'])->name('vendor.pending');

    Route::middleware(['vendor.approved'])->group(function () {

        Route::get('/vendor/dashboard', fn() => view('vendor.dashboard'))->name('vendor.dashboard');

        Route::get('/vendor/token', function () {
            $token = auth()->user()->createToken('vendor-app')->plainTextToken;
            return response()->json(['token' => $token]);
        })->name('vendor.token');

        Route::get('/vendor/stats', function () {
            $vendor  = auth()->user()->vendor;
            $orders  = \App\Models\Order::where('vendor_id', $vendor->id)
                ->whereDate('created_at', today())->get();
            return response()->json([
                'orders'   => $orders->count(),
                'earnings' => $orders->where('status', 'delivered')->sum('total_amount'),
                'pending'  => $orders->where('status', 'pending')->count(),
            ]);
        })->name('vendor.stats');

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

        Route::get('/vendor/products',             [ProductController::class, 'index'])  ->name('vendor.products.index');
        Route::get('/vendor/products/create',      [ProductController::class, 'create']) ->name('vendor.products.create');
        Route::post('/vendor/products',            [ProductController::class, 'store'])  ->name('vendor.products.store');
        Route::get('/vendor/products/{id}/edit',   [ProductController::class, 'edit'])   ->name('vendor.products.edit');
        Route::put('/vendor/products/{id}',        [ProductController::class, 'update']) ->name('vendor.products.update');
        Route::delete('/vendor/products/{id}',     [ProductController::class, 'destroy'])->name('vendor.products.destroy');
        Route::post('/vendor/products/{id}/toggle',[ProductController::class, 'toggle']) ->name('vendor.products.toggle');

        // ── Vendor Orders ──
        Route::get('/vendor/orders',                   [VendorOrderController::class, 'index'])           ->name('vendor.orders');
        Route::post('/vendor/orders/{id}/accept',      [VendorOrderController::class, 'accept'])          ->name('vendor.orders.accept');
        Route::post('/vendor/orders/{id}/on-the-way',  [VendorOrderController::class, 'onTheWay'])        ->name('vendor.orders.ontheway');
        Route::post('/vendor/orders/{id}/verify-otp',  [VendorOrderController::class, 'verifyDeliveryOtp'])->name('vendor.orders.verify-otp');
        Route::post('/vendor/orders/{id}/reject',      [VendorOrderController::class, 'reject'])          ->name('vendor.orders.reject');
    });
});

// ── Admin routes ──
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/vendors',               [VendorApprovalController::class, 'index'])  ->name('admin.vendors');
    Route::post('/admin/vendors/{id}/approve', [VendorApprovalController::class, 'approve'])->name('admin.vendors.approve');
    Route::post('/admin/vendors/{id}/reject',  [VendorApprovalController::class, 'reject']) ->name('admin.vendors.reject');

    Route::get('/admin/users',                 [AdminUserController::class, 'index'])  ->name('admin.users');
    Route::post('/admin/users/{id}/block',     [AdminUserController::class, 'block'])  ->name('admin.users.block');
    Route::post('/admin/users/{id}/unblock',   [AdminUserController::class, 'unblock'])->name('admin.users.unblock');

    Route::get('/admin/orders',   [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/admin/tracking', fn() => view('admin.tracking'))->name('admin.tracking');
});

// ── API public routes ──
Route::get('/api/vendors/locations', function () {
    $vendors = \App\Models\Vendor::with(['category', 'location'])
        ->where('status', 'approved')
        ->where('is_online', true)
        ->whereHas('location')
        ->get()
        ->map(fn($v) => [
            'id'            => $v->id,
            'name'          => $v->business_name,
            'category'      => $v->category->name,
            'category_slug' => $v->category->slug,
            'emoji'         => $v->category->emoji,
            'color'         => $v->category->color,
            'lat'           => $v->location->lat,
            'lng'           => $v->location->lng,
        ]);
    return response()->json($vendors);
});

Route::get('/api/vendor/{vendorId}/location', function ($vendorId) {
    $location = \App\Models\Location::where('vendor_id', $vendorId)->first();
    if (!$location) return response()->json(['error' => 'Not found'], 404);
    return response()->json(['lat' => $location->lat, 'lng' => $location->lng]);
});

Route::get('/api/vendor/{vendorId}/rating', function ($vendorId) {
    $vendor = \App\Models\Vendor::findOrFail($vendorId);
    return response()->json([
        'rating' => $vendor->averageRating(),
        'total'  => $vendor->totalRatings(),
    ]);
});

// ── Sanctum API routes ──
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/api/location/update',    [\App\Http\Controllers\Api\LocationController::class, 'update']);
    Route::post('/api/location/offline',   [\App\Http\Controllers\Api\LocationController::class, 'goOffline']);
    Route::post('/api/location/save-user', [\App\Http\Controllers\Api\LocationController::class, 'saveUserLocation']);
});

// ── Test routes (remove in production) ──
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
        'model'    => 'meta-llama/llama-3.3-70b-instruct:free',
        'messages' => [['role' => 'user', 'content' => 'Say hello in one sentence']],
        'max_tokens' => 50,
    ]);
    return $response->json();
});

require __DIR__.'/auth.php';

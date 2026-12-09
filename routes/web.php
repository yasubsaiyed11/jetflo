<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\{Certificate, Partner, Slide};
use App\Support\{Demo, Mailer};
use App\Http\Middleware\RoleCheck;
use App\Http\Controllers\{AuthController, CrudController, OrderController, PortalController, ShopController};

/* ---------- Public ---------- */
Route::get('/', fn() => view('frontend.home', ['slides' => Slide::where('is_active', true)->orderBy('sort_order')->get(), 'partners' => Partner::where('is_active', true)->orderBy('sort_order')->get()]))->name('home');
Route::view('/about', 'frontend.about')->name('about');
Route::get('/products', fn(Request $r) => view('frontend.products', ['items' => Demo::products($r->q, $r->cat)]))->name('products');
Route::get('/products/{slug}', fn($slug) => view('frontend.product', ['p' => Demo::product($slug)]))->name('products.show');
Route::post('/products/{slug}/email', function (Request $r, $slug) {
    $p = Demo::product($slug);
    $d = $r->validate(['email' => auth()->check() ? 'nullable|email' : 'required|email', 'gst_number' => 'nullable|string|max:20']);
    $to = auth()->check() ? auth()->user()->email : $d['email'];
    $gst = $d['gst_number'] ?? null;
    $body = \App\Support\Billing::emailBody($p, $slug, $gst);
    $ok = Mailer::send($to, "Valve details & pricing: {$p['name']}", $body);
    Mailer::send(config('jetflo.email'), "Lead: details of {$p['name']} requested", "Details were emailed to $to" . (auth()->check() ? ' (' . auth()->user()->name . ')' : ' (guest)') . ($gst ? " — GSTIN supplied: $gst" : ''));
    return back()->with($ok ? 'ok' : 'err', $ok ? "Valve details and pricing sent to $to." : 'Email could not be sent right now. Please try again later.');
})->middleware('throttle:5,1')->name('products.email');
Route::get('/gallery', fn() => view('frontend.gallery'))->name('gallery');
Route::view('/facilities', 'frontend.facilities')->name('facilities');
Route::get('/certificates', fn() => view('frontend.certificates', ['certs' => Certificate::latest()->get()]))->name('certificates');
Route::view('/contact', 'frontend.contact')->name('contact');
Route::post('/contact', [ShopController::class, 'enquire'])->middleware('throttle:6,1')->name('contact.send');
Route::post('/enquiries', [ShopController::class, 'enquire'])->middleware('throttle:6,1')->name('enquiries.store');
Route::post('/feedback', function (Request $r) {
    Mailer::send(config('jetflo.email'), 'New feedback', 'Rating: ' . $r->rating . "\n\n" . $r->comments);
    return back()->with('ok', 'Thanks for your feedback!');
})->middleware('throttle:6,1')->name('feedback.send');
Route::view('/cart', 'frontend.cart')->name('cart');

/* ---------- Authentication ---------- */
Route::get('/login', fn() => view('auth.login', ['role' => 'purchaser']))->name('login');
Route::get('/admin/login', fn() => view('auth.login', ['role' => 'admin']))->name('admin.login');
Route::get('/engineer/login', fn() => view('auth.login', ['role' => 'engineer']))->name('engineer.login');
Route::view('/register', 'auth.register')->name('register');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Any logged-in user ---------- */
Route::middleware(RoleCheck::class . ':any')->group(function () {
    Route::get('/checkout', fn() => view('frontend.checkout'))->name('checkout');
    Route::post('/checkout', [ShopController::class, 'place'])->name('checkout.place');
    Route::prefix('account')->name('account.')->group(function () {
        Route::view('/profile', 'account.profile')->name('profile');
        Route::get('/orders', [ShopController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');
        Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
        Route::post('/orders/{order}/verify', [OrderController::class, 'verify'])->name('orders.verify');
        Route::get('/valves', [OrderController::class, 'valves'])->name('valves');
        Route::post('/valves/{asset}/service', [OrderController::class, 'service'])->name('valves.service');
    });
});

/* ---------- Super Admin: add / edit / delete everything ---------- */
Route::middleware(RoleCheck::class . ':super_admin')->prefix('admin')->group(function () {
    Route::post('/reminders/run', [PortalController::class, 'runReminders'])->name('admin.reminders');
    Route::prefix('manage')->name('admin.crud.')->where(['res' => 'products|categories|users|assets|maintenances|alerts|enquiries|orders|certificates|slides|announcements|partners'])->group(function () {
        Route::get('{res}', [CrudController::class, 'index'])->name('index');
        Route::get('{res}/create', [CrudController::class, 'create'])->name('create');
        Route::post('{res}', [CrudController::class, 'store'])->name('store');
        Route::get('{res}/{id}/edit', [CrudController::class, 'edit'])->name('edit');
        Route::put('{res}/{id}', [CrudController::class, 'update'])->name('update');
        Route::delete('{res}/{id}', [CrudController::class, 'destroy'])->name('destroy');
    });
});

/* ---------- Admin / Super Admin (read pages) ---------- */
Route::middleware(RoleCheck::class . ':super_admin,limited_admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/permissions', [PortalController::class, 'permissions'])->middleware(RoleCheck::class . ':super_admin')->name('permissions');
    Route::post('/permissions/{user}', [PortalController::class, 'permissionsUpdate'])->middleware(RoleCheck::class . ':super_admin')->name('permissions.update');
    Route::get('/customers/{user}', [PortalController::class, 'customer'])->name('customers.show');
    Route::post('/orders/{order}/deliver-valves', [OrderController::class, 'deliverValves'])->name('orders.deliverValves');
    Route::get('/valves/{asset}', [PortalController::class, 'asset'])->name('assets.show');
    Route::get('/maintenance/create', fn() => app(PortalController::class)->notifyForm('Maintenance'))->name('maintenance.create');
    Route::get('/alerts/create', fn() => app(PortalController::class)->notifyForm('Alert'))->name('alerts.create');
    Route::post('/notify', [PortalController::class, 'notifyStore'])->name('notify.store');
    Route::get('/{page}', [PortalController::class, 'page'])->where('page', 'products|enquiries|customers|assets|maintenance|alerts|reports|users|logs')->name('page');
});

/* ---------- Engineer (assigned assets only) ---------- */
Route::middleware(RoleCheck::class . ':engineer')->prefix('engineer')->name('engineer.')->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/{page}', [PortalController::class, 'page'])->where('page', 'assets|maintenance|alerts')->name('page');
});

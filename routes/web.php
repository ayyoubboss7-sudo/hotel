<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FactureController;

// ── Public Routes ─────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/services', [HomeController::class, 'services'])->name('services');
Route::get('/api/chambres-disponibles', [App\Http\Controllers\AvailabilityController::class, 'chambresDisponibles']);

Route::get('/copy-images', function() {
    $srcDir = 'C:\\Users\\LENOVO\\.gemini\\antigravity\\brain\\0502200c-a961-4726-bdce-46c58fa3e3ae\\';
    $destDir = public_path('images/');
    
    $files = [
        'simple_room_1777281106112.png' => 'simple.jpg',
        'double_room_1777281119404.png' => 'double.jpg',
        'suite_room_1777281135533.png' => 'suite.jpg',
        'familiale_room_1777281157958.png' => 'familiale.jpg',
        'penthouse_room_1777281212776.png' => 'penthouse.jpg',
        'room_default_1777281238811.png' => 'room-default.jpg'
    ];
    
    foreach ($files as $src => $dest) {
        if (file_exists($srcDir . $src)) {
            copy($srcDir . $src, $destDir . $dest);
        }
    }
    return 'Images copied';
});

// Chambres
Route::get('/chambres', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/chambres/{id}', [RoomController::class, 'show'])->name('rooms.show');

// Restaurant
Route::get('/restaurant', [RestaurantController::class, 'index'])->name('restaurant');

// Réservations (publiques)
Route::get('/reservation/confirmation/{id}', [ReservationController::class, 'confirmation'])
    ->name('reservations.confirmation');
Route::get('/reservation', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservation', [ReservationController::class, 'store'])->name('reservations.store');

// ── Auth Routes ───────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── Auth Required ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::delete('/reservation/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::get('/commandes/restaurant', [App\Http\Controllers\CommandeController::class, 'restaurant'])->name('commandes.restaurant');
    Route::post('/commandes/restaurant', [App\Http\Controllers\CommandeController::class, 'storeRestaurant'])->name('commandes.restaurant.store');
    Route::get('/commandes/cafe', [App\Http\Controllers\CommandeController::class, 'cafe'])->name('commandes.cafe');
    Route::post('/commandes/cafe', [App\Http\Controllers\CommandeController::class, 'storeCafe'])->name('commandes.cafe.store');
});

// ── Admin Routes ──────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('chambres', \App\Http\Controllers\Admin\ChambreController::class);
    Route::resource('reservations', \App\Http\Controllers\Admin\ReservationController::class);
    Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);
    Route::resource('employes', \App\Http\Controllers\Admin\EmployeController::class);
    Route::patch('/orders/{id}', [\App\Http\Controllers\Admin\DashboardController::class, 'updateOrder'])->name('orders.update');
});
// Factures
Route::get('/factures',                     [FactureController::class, 'index'])->name('factures.index');
Route::post('/factures',                    [FactureController::class, 'store'])->name('factures.store');
Route::get('/factures/{id}',               [FactureController::class, 'show'])->name('factures.show');
Route::delete('/factures/{id}',            [FactureController::class, 'destroy'])->name('factures.destroy');
Route::patch('/factures/{id}/paye',        [FactureController::class, 'marquerPaye'])->name('factures.paye');
 
// PDF
Route::get('/factures/{id}/pdf',           [FactureController::class, 'telechargerPdf'])->name('factures.pdf');
Route::get('/factures/{id}/apercu',        [FactureController::class, 'aperçuPdf'])->name('factures.apercu');
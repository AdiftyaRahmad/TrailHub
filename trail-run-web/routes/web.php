<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TicketController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\OrganizerController as AdminOrganizerController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;

// Organizer Controllers
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\EventController as OrganizerEventController;
use App\Http\Controllers\Organizer\RegisterController as OrganizerRegisterController;
use App\Http\Controllers\Organizer\OfficerController as OrganizerOfficerController;

// Officer Controllers
use App\Http\Controllers\Officer\ScannerController;

// Public Routes
Route::get('/', [EventController::class, 'landing'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Google OAuth SSO Routes
Route::get('/auth/google', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // User Registration & Payment Flow
    Route::get('/events/{event}/register', [EventController::class, 'register'])->name('events.register');
    Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
    Route::get('/checkout/{kode}', [PaymentController::class, 'showCheckout'])->name('checkout.show');
    Route::post('/checkout/{kode}/pay', [PaymentController::class, 'mockPay'])->name('checkout.pay');
    Route::post('/checkout/{kode}/finish', [PaymentController::class, 'finishPayment'])->name('checkout.finish');
    Route::get('/checkout/{kode}/check-status', [PaymentController::class, 'checkStatus'])->name('checkout.check-status');
    
    // User Dashboard
    Route::get('/dashboard', function () {
        $registrations = \App\Models\Registration::where('user_id', auth()->id())->with(['eventCategory.event', 'ticket', 'payment'])->get();
        return view('dashboard', compact('registrations'));
    })->name('dashboard');

    // E-Tickets
    Route::get('/tickets/{kode}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{kode}/download', [TicketController::class, 'download'])->name('tickets.download');

    // Favorites
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{event}/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Organizer Self-Registration Form
    Route::get('/organizer/register', [OrganizerRegisterController::class, 'showForm'])->name('organizer.register-form');
    Route::post('/organizer/register', [OrganizerRegisterController::class, 'register'])->name('organizer.register-submit');

    // ==================================================
    // ADMIN ROUTES (role:admin)
    // ==================================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Users Management
        Route::resource('users', AdminUserController::class);

        // Organizers Management
        Route::get('/organizers', [AdminOrganizerController::class, 'index'])->name('organizers.index');
        Route::post('/organizers/{organizer}/approve', [AdminOrganizerController::class, 'approve'])->name('organizers.approve');
        Route::post('/organizers/{organizer}/reject', [AdminOrganizerController::class, 'reject'])->name('organizers.reject');
        Route::delete('/organizers/{organizer}', [AdminOrganizerController::class, 'destroy'])->name('organizers.destroy');

        // Events Management
        Route::get('/events', [AdminEventController::class, 'index'])->name('events.index');
        Route::post('/events/{event}/approve', [AdminEventController::class, 'approve'])->name('events.approve');
        Route::post('/events/{event}/reject', [AdminEventController::class, 'reject'])->name('events.reject');
        Route::delete('/events/{event}', [AdminEventController::class, 'destroy'])->name('events.destroy');

        // Transactions & Registrations
        Route::get('/registrations', [AdminTransactionController::class, 'registrations'])->name('registrations.index');
        Route::get('/transactions', [AdminTransactionController::class, 'transactions'])->name('transactions.index');
    });

    // ==================================================
    // ORGANIZER ROUTES (role:organizer)
    // ==================================================
    Route::middleware('role:organizer')->prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');
        
        // Event Management
        Route::resource('events', OrganizerEventController::class);
        Route::get('/events/{event}/participants', [OrganizerEventController::class, 'participants'])->name('events.participants');
        Route::get('/events/{event}/export-participants', [OrganizerEventController::class, 'exportParticipants'])->name('events.export-participants');

        // Officer Management
        Route::get('/officers', [OrganizerOfficerController::class, 'index'])->name('officers.index');
        Route::post('/officers', [OrganizerOfficerController::class, 'store'])->name('officers.store');
        Route::delete('/officers/{officer}', [OrganizerOfficerController::class, 'destroy'])->name('officers.destroy');
    });



    // ==================================================
    // OFFICER ROUTES (role:officer)
    // ==================================================
    Route::middleware('role:officer')->prefix('officer')->name('officer.')->group(function () {
        Route::get('/portal', function () {
            $user = auth()->user();
            $officer = \App\Models\Officer::with('organizer')->where('user_id', $user->id)->first();
            $recentCheckIns = \App\Models\CheckIn::with(['ticket.registration.participant', 'ticket.registration.eventCategory.event'])
                ->where('petugas_id', $user->id)
                ->orderBy('waktu_scan', 'desc')
                ->take(20)
                ->get();
            $totalScans = \App\Models\CheckIn::where('petugas_id', $user->id)->count();

            return view('officer.portal', compact('officer', 'recentCheckIns', 'totalScans'));
        })->name('portal');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

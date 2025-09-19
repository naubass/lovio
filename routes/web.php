<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Models\User;
use Filament\Pages\Dashboard;
use App\Livewire\Post\ChatPage;
use App\Livewire\Post\ShowPage;
use App\Livewire\Front\HomePage;
use App\Livewire\Post\IndexPage;
use App\Livewire\Post\SearchPage;
use App\Livewire\Front\PacarsPage;
use App\Livewire\Post\BookingPage;
use App\Livewire\Post\ProfilePage;
use App\Livewire\Front\PricingPage;
use App\Livewire\Post\CheckoutPage;
use App\Livewire\Post\SchedulePage;
use App\Livewire\Pacar\ChatPacarPage;
use Illuminate\Support\Facades\Route;
use App\Livewire\Pacar\IndexPacarPage;
use App\Livewire\Post\BookingListPage;
use App\Livewire\Post\BookingShowPage;
use App\Livewire\Post\TransactionPage;
use App\Livewire\Post\UserPricingPage;
use App\Livewire\Front\PacarDetailPage;
use App\Livewire\Pacar\DataCommentPage;
use App\Livewire\Post\CheckoutListPage;
use App\Livewire\Post\ScheduleShowPage;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PostController;
use App\Livewire\Pacar\BookingPacarPage;
use App\Livewire\Pacar\ProfilePacarPage;
use App\Livewire\Post\BookingRiviewPage;
use App\Http\Controllers\FrontController;
use App\Livewire\Pacar\SchedulePacarPage;
use App\Livewire\Post\BookingSuccessPage;
use App\Livewire\Post\CheckoutSuccessPage;
use App\Livewire\Post\TransactionShowPage;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Livewire\Pacar\BookingPacarShowPage;
use App\Livewire\Post\ProfileCompletionForm;
use App\Http\Controllers\DashboardController;
use App\Livewire\Pacar\SchedulePacarShowPage;
use App\Http\Controllers\MidtransWebhookController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Midtrans Payment Routes
Route::match(['get', 'post'], '/dashboard/booking/payment/midtrans/notification',
[MidtransWebhookController::class, 'handle'])
    ->name('booking.payment_midtrans_notification');

Route::get('/', HomePage::class)->name('home');
Route::get('/pacars', PacarsPage::class)->name('pacars.index');
Route::get('/pacars/{pacar:slug}', PacarDetailPage::class)->name('pacars.show');
Route::get('/paket', PricingPage::class)->name('pricing.index');
// Route::get('/testimonials/{pacar}', [FrontController::class, 'testimonials'])->name('testimonials.pacar');

Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::middleware('auth')->group(function () {
    // Route::get('/chat/{chatSession}', ChatPage::class)
    //     ->name('chat.room');
    /**
     * Role: Customer
     */
    Route::middleware(['role:customer'])->group(function () {
        Route::get('/profile/complete', ProfileCompletionForm::class)->name('profile.complete');
    });

        Route::middleware(['role:customer', 'profile.complete'])->group(function () {
        Route::get('/dashboard/pacars', IndexPage::class)->name('dashboard');
        Route::get('/dashboard/pacars/{pacar:slug}', ShowPage::class)->name('dashboard.pacars.show');
        
        // Profile Information
        Route::get('/dashboard/profile', ProfilePage::class)->name('dashboard.profile');
        
        // Booking flow
        Route::get('/dashboard/{pacar}/pricing', UserPricingPage::class)->name('dashboard.pacars.pricing');
        Route::get('/dashboard/booking/{pricing:id}/{pacar:id}', BookingPage::class)->name('dashboard.pacars.booking');
        Route::get('/dashboard/riview/booking', BookingRiviewPage::class)->name('dashboard.riview.booking');
        Route::get('/dashboard/success/booking', BookingSuccessPage::class)->name('dashboard.booking.success');
        Route::get('/dashboard/list/booking', BookingListPage::class)->name('dashboard.list.booking');
        Route::get('/dashboard/show/booking/{id}', BookingShowPage::class)->name('dashboard.show.booking');

        // checkout flow
        Route::get('/dashboard/list/checkout', CheckoutListPage::class)->name('dashboard.list.checkout');
        Route::get('/dashboard/checkout/', CheckoutPage::class)->name('dashboard.checkout');
        Route::get('/dashboard/successful/checkout', CheckoutSuccessPage::class)->name('dashboard.checkout.success');

        // transaction flow
        Route::get('/dashboard/transaction', TransactionPage::class)->name('dashboard.transaction');
        Route::get('/dashboard/view/transaction/{id}', TransactionShowPage::class)->name('dashboard.show.transaction');

        // schedule route
        Route::get('/dashboard/schedule', SchedulePage::class)->name('dashboard.schedule');
        Route::get('/dashboard/date/schedule/{id}', ScheduleShowPage::class)->name('dashboard.show.date');

        // chat room
        Route::get('/chatroom/{chatSession}', ChatPage::class)->name('chat.room')->middleware('auth');
        });
});


        // Role Pacar
        Route::middleware('role:pacar')->group(function () {
        Route::get('/pacar/dashboard', IndexPacarPage::class)->name('pacar.dashboard');
        Route::get('/pacar/comment', DataCommentPage::class)->name('pacar.comment');
        Route::get('/pacar/booking', BookingPacarPage::class)->name('pacar.booking.index');
        Route::get('/pacar/schedule', SchedulePacarPage::class)->name('pacar.schedule');
        Route::get('/pacar/detail/schedule/{id}', SchedulePacarShowPage::class)->name('pacar.show.schedule');
        Route::get('/pacar/booking/{id}', BookingPacarShowPage::class)->name('pacar.booking.show');
        Route::get('/pacar/profile', ProfilePacarPage::class)->name('pacar.profile');
        Route::get('/pacar/chatroom/{chatSession}', ChatPacarPage::class)->name('chat.room.pacar')->middleware('auth');
        // Route::get('/chats/{customer}', [ChatController::class, 'open'])->name('chats.open');
        // Route::post('/chats/{customer}/reply', [ChatController::class, 'reply'])->name('chats.reply');
    });

    /**
     * Role: Admin / Pacar
     */
    Route::middleware('role:pacar|admin')->prefix('manage')->name('manage.')->group(function () {
        // Bisa isi CRUD untuk pacar, pricing, jadwal dll (Filament bawaan biasanya)
    });



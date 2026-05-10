<?php

use App\Http\Controllers\Admin\CancelInvitationController;
use App\Http\Controllers\Auth\AcceptTeamInvitationController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\Profile\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureActiveCustomer;
use App\Livewire\BlogList;
use App\Livewire\BlogPost;
use App\Livewire\CheckoutPage;
use App\Livewire\CheckoutSuccessPage;
use App\Livewire\CollectionPage;
use App\Livewire\Customer\SelectCustomer;
use App\Livewire\Dashboard;
use App\Livewire\ProductPage;
use App\Livewire\Profile\OrdersPage;
use App\Livewire\SearchPage;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

// Public routes.
Route::get('/cookies', [LegalController::class, 'cookies'])->name('legal.cookies');
Route::get('/team/invitation/{token}', AcceptTeamInvitationController::class)->name('team.invitation.accept');
Route::delete('/admin/team/invitation/{invitation}', CancelInvitationController::class)
    ->middleware('auth')
    ->name('admin.team.invitation.cancel');

Route::get('/collections/{slug}', CollectionPage::class)->name('collection.view');
Route::get('/products', CollectionPage::class)->name('product.index');
Route::get('/products/{slug}', ProductPage::class)->name('product.view');
Route::get('search', SearchPage::class)->name('search.view');

/**
 * Display the test profile team view.
 *
 * @return View
 */
Route::get('/test', function () {
    return view('profile.team');
});

Route::fallback(function () {
    return view('errors.404');
});

// Authenticated routes.
Route::middleware('auth')->group(function () {

    Route::get('/select-customer', SelectCustomer::class)->name('customer.select');

    Route::controller(ProfileController::class)
        ->prefix('profile')
        ->name('profile.')
        ->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::patch('/', 'update')->name('update');
            Route::delete('/', 'destroy')->name('destroy');
        });

    // Routes that additionally require an active customer to be selected.
    Route::middleware([EnsureActiveCustomer::class])->group(function () {

        Route::get('/dashboard', Dashboard::class)->name('dashboard');

        Route::get('/profile/orders', OrdersPage::class)->name('profile.orders');
        Route::get('/profile/orders/{order}/invoice', [OrderController::class, 'downloadInvoice'])
            ->name('profile.orders.invoice');

        Route::controller(ProfileController::class)
            ->prefix('profile')
            ->name('profile.')
            ->group(function () {
                Route::get('/team', 'team')->name('team');
            });

    });
});

Route::get('/blog', BlogList::class)->name('blog.index');
Route::get('/blog/{slug}', BlogPost::class)->name('blog.show');

// Checkout Flow
Route::prefix('checkout')->group(function () {
    Route::get('/', CheckoutPage::class)->name('checkout.view');
    Route::get('/success/{orderId}', CheckoutSuccessPage::class)->name('checkout-success.view');
});

require __DIR__.'/auth.php';

<?php

namespace App\Providers;

use App\Models\Transaction;
use App\Services\ProfileService;
use App\Repositories\PacarRepository;
use App\Observers\TransactionObserver;
use App\Repositories\BookingRepository;
use App\Repositories\PricingRepository;
use App\Repositories\ProfileRepository;
use Illuminate\Support\ServiceProvider;
use App\Repositories\TransactionRepository;
use App\Repositories\PacarRepositoryInterface;
use App\Repositories\BookingRepositoryInterface;
use App\Repositories\PricingRepositoryInterface;
use App\Repositories\ProfileRepositoryInterface;
use App\Repositories\TransactionRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(PacarRepositoryInterface::class, PacarRepository::class);
        $this->app->singleton(PricingRepositoryInterface::class, PricingRepository::class);
        $this->app->singleton(BookingRepositoryInterface::class, BookingRepository::class);
        $this->app->singleton(TransactionRepositoryInterface::class, TransactionRepository::class);
        $this->app->singleton(ProfileRepositoryInterface::class, ProfileRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Transaction::observe(TransactionObserver::class);
    }
}

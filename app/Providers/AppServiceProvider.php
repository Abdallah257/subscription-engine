<?php
namespace App\Providers;

use App\Repositories\Implements\SubscriptionRepositoryImplement;
use App\Repositories\Interfaces\SubscriptionRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        $this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepositoryImplement::class);
    }

    public function boot(): void
    {
        //
    }
}

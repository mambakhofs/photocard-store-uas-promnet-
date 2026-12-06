<?php
 
namespace App\Providers;

use Illuminate\Support\Facades\URL; 
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
 
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }
 
    public function boot(): void
    {
        if (str_contains(request()->getHost(), 'ngrok')) {
        URL::forceScheme('https');
        }

        Paginator::useBootstrapFive();
    }
}

<?php

namespace App\Providers;

use App\Data\SchoolData;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.public', function ($view) {
            $notices = SchoolData::notices()->sortByDesc('id');
            $tickerNotice = $notices->firstWhere('pinned_to_ticker', true) ?? $notices->first();

            $view->with('navbarTickerNotice', $tickerNotice);
        });
    }
}

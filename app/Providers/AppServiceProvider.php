<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
        View::composer('*', function ($view) {
            if (!array_key_exists('jumlahPending', $view->getData())) {
                $pending = 0;
                if (Schema::hasTable('peminjaman')) {
                    $pending = DB::table('peminjaman')
                        ->where('status', 'pending')
                        ->count();
                }
                $view->with('jumlahPending', $pending);
            }
        });
    }
}
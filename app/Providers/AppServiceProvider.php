<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

        public function boot(): void
    {

        try {
            $tables = [
                'guests',
                'reservations',
                'folio_items',
                'lecturer_attendances',
                'hk_room_tasks',
                'hk_reports',
                'hk_stock_logs',
            ];
            foreach ($tables as $tbl) {
                if (\Illuminate\Support\Facades\Schema::hasTable($tbl) && !\Illuminate\Support\Facades\Schema::hasColumn($tbl, 'is_practice')) {
                    \Illuminate\Support\Facades\Schema::table($tbl, function (\Illuminate\Database\Schema\Blueprint $table) {
                        $table->boolean('is_practice')->default(false)->index();
                    });
                }
            }
        } catch (\Throwable $e) {
            // Abaikan saat build / sebelum DB siap
        }
        if (config('app.env') === 'production' || str_contains(request()->getHost(), 'vercel.app')) {
            URL::forceScheme('https');
        }
    }
}
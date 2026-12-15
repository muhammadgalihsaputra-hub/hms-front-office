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
        // HMS_PG_CONSTRAINT_FIX_V1
        try {
            if (\Illuminate\Support\Facades\DB::getDriverName() === 'pgsql') {
                // Hapus check constraint lama pada rooms.status & tabel terkait agar semua status FO/HK valid
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE rooms DROP CONSTRAINT IF EXISTS rooms_status_check');
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE rooms ADD CONSTRAINT rooms_status_check CHECK (status IN ('vacant_clean','vacant_dirty','occupied','occupied_clean','occupied_dirty','out_of_order'))");

                if (\Illuminate\Support\Facades\Schema::hasTable('hk_room_tasks')) {
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE hk_room_tasks DROP CONSTRAINT IF EXISTS hk_room_tasks_status_before_check');
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE hk_room_tasks DROP CONSTRAINT IF EXISTS hk_room_tasks_status_after_check');
                }
            }
        } catch (\Throwable $e) {
            // Abaikan jika sudah sesuai atau sedang migrasi awal
        }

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
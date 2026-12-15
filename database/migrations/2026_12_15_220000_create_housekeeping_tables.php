<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hk_items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name', 120);
            $table->string('category', 20); // amenity | linen
            $table->string('unit', 30)->default('pcs');
            $table->integer('stock_clean')->default(0);
            $table->integer('stock_in_use')->default(0);
            $table->integer('stock_dirty')->default(0);
            $table->integer('min_stock')->default(5);
            $table->timestamps();
        });

        Schema::create('hk_stock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hk_item_id')->constrained('hk_items')->onDelete('cascade');
            $table->string('action_type', 30);
            $table->integer('qty');
            $table->string('room_number', 20)->nullable();
            $table->string('actor_name', 120);
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('hk_room_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->string('attendant_name', 120);
            $table->string('task_type', 40)->default('checkout_clean');
            $table->string('status_before', 30);
            $table->string('status_after', 30);
            $table->text('amenities_used')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('hk_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->nullable()->constrained('rooms')->onDelete('set null');
            $table->string('report_type', 20); // lost_found | maintenance
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->string('reported_by', 120);
            $table->string('status', 20)->default('open'); // open | resolved
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hk_reports');
        Schema::dropIfExists('hk_room_tasks');
        Schema::dropIfExists('hk_stock_logs');
        Schema::dropIfExists('hk_items');
    }
};
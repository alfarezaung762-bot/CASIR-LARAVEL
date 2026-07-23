<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_refresh_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_item_id')->constrained('menu_items')->onDelete('cascade');
            $table->integer('old_qty');
            $table->integer('new_qty');
            $table->enum('type', ['auto', 'manual'])->default('auto');
            $table->foreignId('triggered_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('refreshed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_refresh_logs');
    }
};

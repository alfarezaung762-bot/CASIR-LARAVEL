<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->decimal('sell_price', 12, 2)->default(0);
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('photo_url')->nullable();
            $table->text('description')->nullable();
            $table->integer('stock_qty')->default(0);
            $table->integer('stock_default_qty')->default(0);
            $table->boolean('auto_refresh_enabled')->default(false);
            $table->time('refresh_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique();
            $table->foreignId('cashier_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->string('cashier_name_snap');
            $table->string('cashier_role_snap');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->enum('payment_method', ['tunai', 'gopay', 'qris'])->default('tunai');
            $table->enum('payment_status', ['paid', 'pending', 'cancelled'])->default('paid');
            $table->enum('status', ['completed', 'void'])->default('completed');
            $table->text('notes')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamp('deleted_at')->nullable();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

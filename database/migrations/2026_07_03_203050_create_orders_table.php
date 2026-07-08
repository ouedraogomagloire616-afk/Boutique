<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_ref', 20)->unique();
            $table->foreignId('buyer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('shop_id')->constrained()->restrictOnDelete();
            $table->enum('status', ['préparé','transit','livré','annulé','remboursé'])->default('préparé');
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('delivery_fee', 8, 2)->default(1500);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('delivery_address', 300)->nullable();
            $table->string('delivery_city', 80)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['buyer_id','status']);
            $table->index(['shop_id','status']);
            $table->index('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('orders'); }
};

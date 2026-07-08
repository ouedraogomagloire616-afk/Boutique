<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('payment_method_id');
            $table->string('phone_number', 25);
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending','confirmed','failed','refunded'])->default('pending');
            $table->string('transaction_ref', 100)->nullable()->index();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
            $table->index(['order_id','status']);
        });
    }
    public function down(): void { Schema::dropIfExists('payments'); }
};


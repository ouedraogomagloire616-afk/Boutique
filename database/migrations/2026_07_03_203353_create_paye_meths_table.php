<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('payment_methods', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('slug', 20)->unique();
            $table->string('name', 60);
            $table->string('icon', 10);
            $table->string('ussd_code', 20)->nullable();
            $table->boolean('is_active')->default(true);
        });
    }
    public function down(): void { Schema::dropIfExists('payment_methods'); }
};
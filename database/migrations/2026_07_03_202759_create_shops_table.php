<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void {
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('category_id');
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('emoji', 10)->default('🏪');
            $table->text('description')->nullable();
            $table->string('address', 200)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('logo_url', 500)->nullable();
            $table->string('banner_url', 500)->nullable();
            $table->decimal('total_sales', 15, 2)->default(0);
            $table->unsignedSmallInteger('total_products')->default(0);
            $table->unsignedInteger('total_clients')->default(0);
            $table->decimal('avg_rating', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('vacation_mode')->default(false);
            $table->boolean('express_delivery')->default(false);
            $table->timestamps();
            $table->foreign('category_id')->references('id')->on('categories');
            $table->index(['is_active','avg_rating']);
        });
    }
    public function down(): void { Schema::dropIfExists('shops'); }
};

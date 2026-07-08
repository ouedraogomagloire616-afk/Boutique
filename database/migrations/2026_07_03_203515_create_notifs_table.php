<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['order','payment','stock','message','review','delivery','refund','product','system']);
            $table->string('title', 150);
            $table->text('body');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->string('link', 300)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id','is_read']);
            $table->index('created_at');
        });
    }
    public function down(): void { Schema::dropIfExists('notifications'); }
};
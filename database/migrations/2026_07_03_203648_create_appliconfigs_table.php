<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up(): void {
        Schema::create('app_config', function (Blueprint $table) {
            $table->smallIncrements('id');
            $table->string('config_key', 80)->unique();
            $table->string('config_value', 500);
            $table->string('description', 300)->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }
    public function down(): void { Schema::dropIfExists('app_config'); }
};
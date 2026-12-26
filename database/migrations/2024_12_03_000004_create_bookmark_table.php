<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmark', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('acara_id')->constrained('acara')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'acara_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmark');
    }
};

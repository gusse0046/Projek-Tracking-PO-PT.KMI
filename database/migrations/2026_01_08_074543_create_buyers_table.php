<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->string('buyer_code', 50)->unique();
            $table->string('buyer_name', 255);
            $table->string('username', 100)->unique();
            $table->string('password');
            $table->enum('role', ['buyer', 'admin'])->default('buyer');
            $table->timestamps();
            
            $table->index('buyer_code');
            $table->index('username');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyers');
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // Primary key untuk session ID
            $table->unsignedBigInteger('user_id')->nullable(); // Relasi opsional ke tabel users
            $table->string('ip_address', 45)->nullable(); // Alamat IP user
            $table->text('user_agent')->nullable(); // Informasi user agent (browser)
            $table->text('payload'); // Data sesi yang disimpan
            $table->integer('last_activity'); // Timestamp untuk aktivitas terakhir
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};

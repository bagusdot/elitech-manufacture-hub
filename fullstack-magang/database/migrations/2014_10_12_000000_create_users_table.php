<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama pengguna
            $table->string('email')->unique(); // Email yang harus unik
            $table->timestamp('email_verified_at')->nullable(); // Waktu verifikasi email
            $table->string('password'); // Password pengguna
            $table->rememberToken(); // Token untuk "remember me"
            $table->string('role')->default('user'); // Menambahkan kolom role (misal admin, user)
            $table->string('avatar')->nullable(); // Avatar atau foto profil pengguna
            $table->boolean('is_active')->default(true); // Status aktif pengguna
            $table->timestamps(); // Kolom waktu dibuat dan diperbarui
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users'); // Hapus tabel users saat migrasi dibatalkan
    }
};

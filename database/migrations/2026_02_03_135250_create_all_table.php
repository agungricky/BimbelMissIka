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
        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sekolah', 100);
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username')->unique();
            $table->string('password', 100);
            $table->enum('role', ['admin', 'pengajar', 'siswa']);
            $table->string('nama');
            $table->string('alamat');
            $table->string('no_telp')->nullable();
            $table->string('foto')->nullable();
            $table->integer('kelas')->nullable();
            $table->foreignId('sekolah_id')
                ->nullable()
                ->constrained('sekolahs')
                ->cascadeOnDelete();

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('themes', function (Blueprint $table) {
            $table->id();
            $table->string('logo', 100);
            $table->string('navbar', 100);
            $table->string('sidebar', 100);
            $table->string('background', 100);
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('program_belajars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program', 100);
            $table->enum('jenis_program', ['pertemuan', 'paket']);
            $table->decimal('harga', 15, 0);
            $table->timestamps();
        });

        Schema::create('kelass', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 100);
            $table->enum('jenis_kelas', ['privat', 'kelompok']);
            $table->enum('status_kelas', ['aktif', 'non-aktif'])->default('aktif');
            $table->string('sampul_kelas', 100);
            $table->foreignId('program_belajar_id')->references('id')->on('program_belajars')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('siswa_kelass', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('kelas_id')->references('id')->on('kelass')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('pembelajarans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('foto', 100);
            $table->text('catatan')->nullable();
            $table->foreignId('kelas_id')->references('id')->on('kelass')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->integer('siswa_id')->unsigned();
            $table->decimal('nominal', 15, 0);
            $table->date('tanggal_bayar');
            $table->enum('status_bayar', ['terlaksana', 'kuota']);
            $table->foreignId('pembelajaran_id')->references('id')->on('pembelajarans')->onDelete('cascade')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('pembelajarans');
        Schema::dropIfExists('siswa_kelass');
        Schema::dropIfExists('kelass');
        Schema::dropIfExists('program_belajars');
        Schema::dropIfExists('themes');
        Schema::dropIfExists('users');
        Schema::dropIfExists('sekolahs');
    }
};

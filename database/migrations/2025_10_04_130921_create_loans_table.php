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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Relasi ke user (peminjam)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Relasi ke user (penyetuju/admin)
            $table->foreignId('approver_id')->nullable()->constrained('users')->onDelete('set null');

            // Relasi ke item/barang
            $table->foreignId('item_id')->constrained('items')->onDelete('cascade');

            // Status peminjaman (pending, approved, returned)
            $table->enum('status', ['pending', 'approved', 'returned'])->default('pending');

            // Tanggal pinjam dan pengembalian
            $table->dateTime('borrowed_at')->nullable();
            $table->dateTime('returned_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
cmd
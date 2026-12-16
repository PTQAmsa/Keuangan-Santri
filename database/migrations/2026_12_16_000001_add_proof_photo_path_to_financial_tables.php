<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Foto bukti opsional untuk pembayaran santri, pemasukan lainnya, dan
     * pengeluaran. File disimpan di storage; database hanya menyimpan path.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_photo_path')->nullable();
        });

        Schema::table('other_incomes', function (Blueprint $table) {
            $table->string('proof_photo_path')->nullable();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->string('proof_photo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('proof_photo_path');
        });

        Schema::table('other_incomes', function (Blueprint $table) {
            $table->dropColumn('proof_photo_path');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('proof_photo_path');
        });
    }
};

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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->decimal('total_price', 15, 2)->default(0); // Total nilai transaksi
        $table->timestamp('transaction_date'); // Kapan transaksi terjadi
        $table->enum('type', ['in', 'out']); // Masuk (+) atau Keluar (-)
        $table->text('notes')->nullable(); // Catatan tambahan
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            // Relasi Foreign Key
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');

            $table->date('sale_date');
            $table->integer('quantity'); // Tickets sold
            $table->decimal('price_per_ticket', 10, 2);
            $table->string('currency', 3); // Akan kita set default dari purchase
            $table->string('payment_method')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};

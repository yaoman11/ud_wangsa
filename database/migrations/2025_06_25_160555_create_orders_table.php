<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->string('invoice_number')->primary();
            $table->timestamp('order_date');
            $table->date('delivery_date')->nullable();
            $table->enum('status', ['processed', 'delivering', 'completed']);
            $table->double('total_price', 12, 2);
            $table->enum('payment_method', ['cod', 'transfer']);
            $table->string('payment_proof')->nullable();
            $table->unsignedBigInteger('customers_id');
            $table->timestamps();

            $table->foreign('customers_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

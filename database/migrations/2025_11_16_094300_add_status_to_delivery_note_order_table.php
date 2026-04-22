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
        Schema::table('delivery_note_order', function (Blueprint $table) {
            $table->enum('status', ['pending', 'delivered'])
              ->default('pending')
              ->after('proof_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_note_order', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};

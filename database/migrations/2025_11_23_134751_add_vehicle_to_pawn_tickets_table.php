<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('pawn_tickets', function (Blueprint $table) {
        $table->foreignId('vehicle_id')
              ->nullable()
              ->after('gold_item_id')
              ->constrained('vehicles')
              ->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawn_tickets', function (Blueprint $table) {
            //
        });
    }
};

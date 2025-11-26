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
    Schema::create('vehicles', function (Blueprint $table) {
        $table->id();
        $table->string('type'); // Car/Bike/Van/etc
        $table->string('make');
        $table->string('model');
        $table->string('year');
        $table->string('chassis_no')->unique();
        $table->string('engine_no')->unique();
        $table->string('number_plate')->unique();
        $table->string('fuel_type')->nullable();
        $table->string('transmission')->nullable();
        $table->integer('mileage')->nullable();
        $table->string('color')->nullable();

        // Valuation
        $table->decimal('market_value', 12, 2)->default(0);
        $table->decimal('forced_sale_value', 12, 2)->default(0);
        $table->decimal('net_value', 12, 2)->default(0);

        // Storage
        $table->string('storage_location')->nullable();
        $table->string('slot_no')->nullable();
        $table->string('key_no')->nullable();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};

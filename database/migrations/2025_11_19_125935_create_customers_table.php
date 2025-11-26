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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('nic')->unique();          // Sri Lankan NIC
            $table->string('mobile', 15);
            $table->string('email')->nullable();

            $table->text('address');

            $table->date('birthday')->nullable();     // optional birthday
            $table->integer('age')->nullable();       // auto-calculated or manual

            // for pawning systems you normally track:
            $table->string('gender')->nullable();
            $table->string('occupation')->nullable();
            $table->string('photo')->nullable();      // customer profile image

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pawn_ticket_id')->constrained()->onDelete('cascade');
            $table->decimal('amount_paid', 12, 2);

            // How money is split
            $table->decimal('interest_paid', 12, 2)->default(0);
            $table->decimal('principal_paid', 12, 2)->default(0);

            // Remaining balances after this payment
            $table->decimal('remaining_interest', 12, 2)->default(0);
            $table->decimal('remaining_loan', 12, 2)->default(0);

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

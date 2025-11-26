<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pawn_tickets', function (Blueprint $table) {
            $table->id();

            $table->string('ticket_no')->unique();      // e.g. PT-000001

            $table->foreignId('customer_id')
                  ->constrained('customers')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('package_id')
                  ->constrained('packages')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('gold_item_id')
                  ->constrained('gold_items')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->foreignId('service_charge_id')
                  ->nullable()
                  ->constrained('service_charges')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();

            $table->decimal('loan_amount', 12, 2);          // amount given to customer
            $table->decimal('service_charge_amount', 12, 2)->default(0);

            $table->date('start_date');                     // ticket date
            $table->date('due_date')->nullable();           // calculated from package months

            $table->decimal('interest_rate', 5, 2);         // copy from package
            $table->decimal('interest_amount', 12, 2)->default(0);

            $table->string('status')->default('active');    // active, closed, expired, auctioned

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pawn_tickets');
    }
};

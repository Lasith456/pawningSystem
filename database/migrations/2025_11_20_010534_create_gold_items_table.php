<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gold_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // Ring, Chain, Bracelet...
            $table->foreignId('gold_karat_id')
                  ->constrained('gold_karats')
                  ->cascadeOnUpdate()
                  ->restrictOnDelete();
            $table->decimal('weight_grams', 10, 3);     // weight of item
            $table->decimal('market_value', 12, 2);     // weight * price_per_gram
            $table->decimal('damage_amount', 12, 2)->default(0); // value reduction
            $table->decimal('net_value', 12, 2);        // market_value - damage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gold_items');
    }
};

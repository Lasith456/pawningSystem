<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gold_karats', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // e.g. 24K, 22K
            $table->decimal('purity', 5, 2);          // e.g. 99.9, 91.6
            $table->decimal('price_per_gram', 10, 2); // configurable in settings
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gold_karats');
    }
};

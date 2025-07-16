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
        Schema::create('trn_global_item', function (Blueprint $table) {
            $table->id('gitemId'); // Auto-incrementing primary key (non-nullable by default)
            $table->string('gitemName', 100)->nullable(false); // Required string
            $table->tinyInteger('typeId')->nullable(false); // Required tinyInt
            $table->tinyInteger('qualityId')->nullable(false); // Required tinyInt
            $table->tinyInteger('brandId')->nullable(false); // Required tinyInt
            $table->timestamps(); // created_at & updated_at (non-nullable by default)
            $table->unsignedInteger('modifyBy')->nullable(false); // Now required
            $table->boolean('isVisible')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
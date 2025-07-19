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
            $table->id('gItemId'); // Auto-incrementing primary key (non-nullable by default)
            $table->string('gItemName', 100)->nullable(false); // Required string
            $table->unsignedInteger('typeId')->nullable(false); // Required tinyInt
            $table->unsignedInteger('qualityId')->nullable(false); // Required tinyInt
            $table->unsignedInteger('brandId')->nullable(false); // Required tinyInt
            $table->unsignedInteger('modifyBy')->nullable(false); // Now required
            $table->boolean('isVisible')->default(1);
            $table->timestamps(); // created_at & updated_at (non-nullable by default)
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_global_item');
    }
};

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
        Schema::create('trn_global_item_detail', function (Blueprint $table) {
            $table->id('giDetailId'); // Auto-incrementing primary key (non-nullable by default)
            $table->unsignedInteger('gItemId')->nullable(false); // Required positiveInt
            $table->string('scmCode', 20)->nullable(false); // Required string
            $table->unsignedInteger('sizeId')->nullable(false); // Required positiveInt
            $table->unsignedInteger('caseId'); // positiveInt
            $table->unsignedInteger('pUnitId')->nullable(false); // Required positiveInt
            $table->unsignedInteger('sUnitId')->nullable(false); // Required positiveInt
            $table->unsignedInteger('relation')->nullable(false); // Required positiveInt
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
        Schema::dropIfExists('trn_global_item_detail');
    }
};

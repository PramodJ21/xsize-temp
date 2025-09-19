<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trn_global_item_detail', function (Blueprint $table) {
            $table->id('giDetailId');
            $table->unsignedInteger('gItemId')->nullable(false);
            $table->string('scmCode', 20)->nullable(false);
            $table->unsignedInteger('sizeId')->nullable(false);
            $table->unsignedInteger('caseId')->nullable();
            $table->unsignedInteger('pUnitId')->nullable(false);
            $table->unsignedInteger('sUnitId')->nullable(false);
            $table->unsignedInteger('relation')->nullable(false);
            $table->unsignedInteger('modifyBy')->nullable(false);
            $table->boolean('isVisible')->default(1);
            $table->timestamps();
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

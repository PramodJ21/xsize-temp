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
        Schema::create('trn_global_item', function (Blueprint $table) {
            $table->id('gItemId');
            $table->string('gItemName', 100)->nullable(false);
            $table->unsignedInteger('typeId')->nullable(false);
            $table->unsignedInteger('qualityId')->nullable(false);
            $table->unsignedInteger('brandId')->nullable(false);
            $table->unsignedInteger('modifyBy')->nullable(false);
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->timestamps();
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

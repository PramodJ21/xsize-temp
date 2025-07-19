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
        Schema::create('trn_types', function (Blueprint $table) {
            $table->id('typeId'); // BIGINT UNSIGNED
            $table->string('typeName', 20);
            $table->boolean('isVisible')->default(1);
            $table->timestamps();
        });

        Schema::create('trn_brands', function (Blueprint $table) {
            $table->id('brandId');
            $table->foreignId('typeId')->constrained('trn_types', 'typeId')->onDelete('cascade');
            $table->string('brandName', 20);
            $table->boolean('isVisible')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_brands');
        Schema::dropIfExists('trn_types');
    }
};

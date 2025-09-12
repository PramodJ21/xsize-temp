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
        Schema::create('trn_purchase', function (Blueprint $table) {
            $table->id('pId');
            $table->unsignedBigInteger('hotelId')->nullable();
            $table->date('tpDate')->nullable();
            $table->integer('tpNo')->nullable();
            $table->unsignedBigInteger('supplierId')->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->unsignedBigInteger('modifyBy')->nullable();
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->timestamps();


            // $table->foreign('SupplierId')
            //     ->references('SupplierId')
            //     ->on('trn_global_item')
            //     ->onDelete('set null');

            $table->foreign('hotelId')
                ->references('hotelId')
                ->on('trn_hotels')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_purchase');
    }
};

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
        Schema::create('trn_purchase_details', function (Blueprint $table) {
            $table->id('pdId');
            $table->unsignedBigInteger('pId');
            $table->unsignedBigInteger('hotelId')->nullable();
            // $table->unsignedBigInteger('gItemId')->nullable();
            $table->unsignedBigInteger('giDetailId')->nullable();
            $table->string('batch')->nullable();
            $table->string('mfg')->nullable();
            $table->decimal('rate', 10, 2)->nullable();
            $table->decimal('qty', 10, 2)->nullable();
            $table->unsignedBigInteger('modifyBy')->nullable();
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->timestamps();

            // $table->foreign('gItemId')
            //     ->references('gItemId')
            //     ->on('trn_global_item')
            //     ->onDelete('set null');

            $table->foreign('pId')
                ->references('pId')
                ->on('trn_purchase')
                ->onDelete('cascade');

            $table->foreign('giDetailId')
                ->references('giDetailId')
                ->on('trn_global_item_detail')
                ->onDelete('set null');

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
        Schema::dropIfExists('trn_purchase_details');
    }
};

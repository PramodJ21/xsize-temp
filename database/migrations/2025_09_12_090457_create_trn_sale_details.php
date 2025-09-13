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
        Schema::create('trn_sale_details', function (Blueprint $table) {
            $table->id('sdId');
            $table->unsignedBigInteger('sId');
            $table->unsignedBigInteger('hotelId')->nullable();
            $table->unsignedBigInteger('giDetailId')->nullable();
            $table->unsignedBigInteger('sizeId')->nullable();
            $table->date('Date')->nullable();
            $table->decimal('freeQty', 10, 2)->nullable();
            $table->decimal('saleQty', 10, 2)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->unsignedBigInteger('modifyBy')->nullable();
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->timestamps();

            $table->foreign('sId')
                ->references('sId')
                ->on('trn_sale')
                ->onDelete('cascade');

            $table->foreign('sizeId')
                ->references('sizeId')
                ->on('trn_sizes')
                ->onDelete('set null');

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
        Schema::dropIfExists('trn_sale_details');
    }
};

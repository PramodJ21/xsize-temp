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
        Schema::create('trn_my_item', function (Blueprint $table) {
            $table->id('myItemId');
            $table->unsignedBigInteger('adminId')->nullable();
            $table->unsignedBigInteger('hotelId')->nullable(false);
            $table->unsignedBigInteger('gItemId')->nullable();
            $table->unsignedBigInteger('giDetailId')->nullable();
            $table->decimal('purchaseRate', 10, 2)->nullable();
            $table->decimal('saleRate', 10, 2)->nullable();
            $table->decimal('initialStock', 10, 2)->nullable();
            $table->unsignedBigInteger('modifyBy')->nullable();
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->timestamps();

            $table->foreign('gItemId')
                ->references('gItemId')
                ->on('trn_global_item')
                ->onDelete('set null');
            $table->foreign('giDetailId')
                ->references('giDetailId')
                ->on('trn_global_item_detail')
                ->onDelete('set null');
            $table->foreign('adminId')
                ->references('id')
                ->on('users')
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
        Schema::dropIfExists('trn_my_item');
    }
};

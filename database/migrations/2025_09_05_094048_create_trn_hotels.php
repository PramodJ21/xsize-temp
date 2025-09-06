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
        Schema::create('trn_hotels', function (Blueprint $table) {
            $table->id('hotelId');
            $table->unsignedBigInteger('adminId')->nullable();
            $table->string('hotelName', 100);
            $table->string('address', 200)->nullable();
            $table->string('type', 50)->nullable();
            $table->string('licenceNo', 50);
            $table->string('countryLicenceNo', 50)->nullable();
            $table->string('scmUsername', 50)->nullable();
            $table->string('scmPassword', 50)->nullable();
            $table->boolean('isVisible')->default(1);
            $table->boolean('isActive')->default(1);
            $table->unsignedBigInteger('addedBy')->nullable();
            $table->unsignedBigInteger('modifyBy')->nullable();
            $table->timestamps();

            $table->foreign('adminId')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_hotels');
    }
};

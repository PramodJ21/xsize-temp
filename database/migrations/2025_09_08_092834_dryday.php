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
        Schema::create('dry_day', function (Blueprint $table) {
            $table->id('dryDayId');
            $table->string('eventName', 100)->nullable(false);
            $table->date('eventDate')->nullable(false);
            $table->boolean('isVisible')->default(1);
            $table->unsignedBigInteger('modifyBy')->nullable(false);
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dry_day');
    }
};

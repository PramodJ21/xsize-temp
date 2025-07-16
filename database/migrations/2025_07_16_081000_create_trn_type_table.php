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
        Schema::create('trn_type', function (Blueprint $table) {
            $table->tinyIncrements('typeId'); // Auto-incrementing tinyint primary key
            $table->string('typeName', 20)->nullable(false);
            $table->timestamps();
            $table->unsignedInteger('modifyBy')->nullable(false);
            $table->boolean('isVisible')->default(true)->nullable(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trn_type');
    }
};
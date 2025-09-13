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
        Schema::create('mst_supplier', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->string('company', 150)->nullable();
            $table->string('designation', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('pin', 10)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->nullable();

            $table->string('tel_no', 20)->nullable();
            $table->string('mobile_no', 20)->nullable();
            $table->string('fax', 20)->nullable();
            $table->string('email', 150)->nullable();

            $table->string('vat_tin_no', 50)->nullable();
            $table->string('cst_tin_no', 50)->nullable();
            $table->string('pan_no', 20)->nullable();
            $table->string('gstin_no', 50)->nullable();
            $table->string('excise_no', 50)->nullable();

            $table->integer('credit_days')->default(0);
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
        Schema::dropIfExists('mst_supplier');
    }
};

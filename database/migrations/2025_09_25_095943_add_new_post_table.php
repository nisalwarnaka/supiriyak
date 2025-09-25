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
        Schema::create('add_new_posts', function (Blueprint $table) {
            $table->id()->autoIncrement();
            $table->string('vehicle_category');
            $table->string('vehicle_type');
            $table->string('vehicle_brand');
            $table->string('vehicle_model');
            $table->date('manufacture_year');
            $table->date('register_year');
            $table->string('register_number');
            $table->integer('mileage');
            $table->integer('previous_owners_count');
            $table->string('document_type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};

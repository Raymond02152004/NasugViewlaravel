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
        Schema::create('province', function (Blueprint $table) {
            $table->increments('province_id'); // Primary Key, Auto Increment
            $table->unsignedInteger('region_id'); // Foreign key to regions table
            $table->string('province_name', 255);
            $table->timestamps();

            // Optional foreign key constraint (kung meron kang regions table)
            // $table->foreign('region_id')->references('region_id')->on('regions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('province');
    }
};

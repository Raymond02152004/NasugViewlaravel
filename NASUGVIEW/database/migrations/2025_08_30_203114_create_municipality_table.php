<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('municipality', function (Blueprint $table) {
            $table->increments('municipality_id'); // PK Auto Increment
            $table->unsignedInteger('province_id'); // FK to province
            $table->string('municipality_name', 255);

            // Foreign key
            $table->foreign('province_id')
                  ->references('province_id')->on('province')
                  ->onDelete('cascade'); // delete municipalities when province is deleted
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('municipality');
    }
};

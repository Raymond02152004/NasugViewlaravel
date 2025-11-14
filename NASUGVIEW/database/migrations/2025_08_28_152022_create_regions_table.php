<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('region', function (Blueprint $table) {
            $table->increments('region_id');    // Primary key, AUTO_INCREMENT
            $table->string('region_code', 255);
            $table->string('region_name', 255);
            // $table->timestamps(); // kung gusto mo ng created_at at updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('region');
    }
};

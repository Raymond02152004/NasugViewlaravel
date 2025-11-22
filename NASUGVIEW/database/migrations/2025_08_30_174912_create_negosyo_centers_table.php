<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('negosyo_center')) {
      Schema::create('negosyo_center', function (Blueprint $table) {
        $table->increments('negosyo_center_id');
        $table->unsignedInteger('municipality_id');
        $table->string('center_name', 150);
        $table->string('address', 255);
        $table->string('business_councilors', 150)->nullable();
        $table->string('contact_number', 50)->nullable();
        $table->string('email', 100);

        $table->foreign('municipality_id')
          ->references('municipality_id')->on('municipality')
          ->onDelete('cascade');
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('negosyo_center');
  }
};

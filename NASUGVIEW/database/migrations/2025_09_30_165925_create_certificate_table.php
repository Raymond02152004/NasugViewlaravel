<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    if (!Schema::hasTable('certificate')) {
      Schema::create('certificate', function (Blueprint $table) {
        $table->bigIncrements('certificate_id');
        $table->unsignedBigInteger('signup_id')->nullable();

        $table->string('title_main', 60)->default('CERTIFICATE');
        $table->string('title_sub', 80)->nullable()->default('OF PARTICIPATION');
        $table->string('presented', 200)->nullable()->default('This certificate is awarded to');
        $table->date('issue_date')->nullable();

        $table->string('color', 20)->default('#000000');
        $table->string('gold', 20)->default('#d4af37');
        $table->string('border', 10)->default('double');
        $table->string('font', 24)->default('f-georgia');

        // logos (stored as data-URI uploads saved to storage, we keep their URLs here)
        $table->longText('logo_left')->nullable();
        $table->longText('logo_right')->nullable();

        // signatories: JSON array of {name, title}
        $table->json('signatories_json')->nullable();

        $table->string('pdf_path', 512)->nullable();
        $table->timestamps();

        $table->foreign('signup_id')
          ->references('signup_id')->on('signups')
          ->nullOnDelete();
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('certificate');
  }
};

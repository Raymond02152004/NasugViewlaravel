<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessPostsTable extends Migration
{
  public function up()
  {
    if (!Schema::hasTable('business_posts')) {
      Schema::create('business_posts', function (Blueprint $table) {
        $table->bigIncrements('business_id');
        $table->unsignedBigInteger('signup_id');
        $table->string('business_name');
        $table->text('description');
        $table->string('contact_info');
        $table->string('address');
        $table->string('latitude', 50);
        $table->string('longitude', 50);
        $table->string('image_path')->nullable();
        $table->timestamps();

        $table->foreign('signup_id')
          ->references('signup_id')->on('signup') // ← palitan sa 'signups' kung plural ang table mo
          ->onDelete('cascade');

        $table->index('signup_id');
      });
    }
  }

  public function down()
  {
    Schema::dropIfExists('business_posts');
  }
}

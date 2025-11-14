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
        Schema::create('registrations', function (Blueprint $table) {
            $table->bigIncrements('registration_id');
            
            // Foreign keys
            $table->unsignedBigInteger('google_form_id')->nullable();
            $table->unsignedBigInteger('event_id')->nullable();
            
            // Registration details
            $table->string('email');
            $table->string('complete_name');
            $table->string('invited_by')->nullable();
            $table->enum('sex', ['Male', 'Female', 'Other'])->nullable();
            $table->integer('age')->nullable();
            $table->string('social_classification')->nullable();
            $table->boolean('is_ofw')->default(false);
            $table->string('residence')->nullable();
            
            // Business information
            $table->string('business_name')->nullable();
            $table->text('business_address')->nullable();
            $table->string('position')->nullable();
            $table->string('position_other')->nullable();
            
            // Contact and preferences
            $table->string('contact_number')->nullable();
            $table->json('ecommerce')->nullable(); // Array of ecommerce platforms
            $table->string('ecommerce_other')->nullable();
            $table->text('question')->nullable();
            
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('google_form_id')
                  ->references('google_form_id')->on('google_forms')
                  ->onDelete('cascade');
                  
            $table->foreign('event_id')
                  ->references('event_id')->on('events')
                  ->onDelete('cascade');
            
            // Indexes
            $table->index('google_form_id');
            $table->index('event_id');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};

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
        // First, backup any existing data
        $existingData = [];
        if (Schema::hasTable('registrations')) {
            $existingData = DB::table('registrations')->get()->toArray();
        }
        
        // Drop the existing table
        Schema::dropIfExists('registrations');
        
        // Create the table with correct structure
        Schema::create('registrations', function (Blueprint $table) {
            $table->bigIncrements('registration_id');
            
            // Foreign keys
            $table->unsignedBigInteger('signup_id');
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
            $table->foreign('signup_id')
                  ->references('signup_id')->on('signup')
                  ->onDelete('cascade');
                  
            $table->foreign('google_form_id')
                  ->references('google_form_id')->on('google_forms')
                  ->onDelete('cascade');
                  
            $table->foreign('event_id')
                  ->references('event_id')->on('events')
                  ->onDelete('cascade');
            
            // Indexes
            $table->index('signup_id');
            $table->index('google_form_id');
            $table->index('event_id');
            $table->index('email');
        });
        
        // Restore any existing data (map old id to new registration_id)
        if (!empty($existingData)) {
            foreach ($existingData as $row) {
                $data = (array) $row;
                unset($data['id']); // Remove old primary key
                
                // Add default signup_id if not present (you may need to adjust this)
                if (!isset($data['signup_id'])) {
                    $data['signup_id'] = 1; // Default value, adjust as needed
                }
                
                DB::table('registrations')->insert($data);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Backup data
        $existingData = DB::table('registrations')->get()->toArray();
        
        // Drop the new table
        Schema::dropIfExists('registrations');
        
        // Recreate old structure
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('google_form_id')->nullable();
            $table->unsignedBigInteger('event_id')->nullable();
            $table->string('email');
            // ... other columns as they were before
            $table->timestamps();
        });
        
        // Restore data (map registration_id back to id)
        if (!empty($existingData)) {
            foreach ($existingData as $row) {
                $data = (array) $row;
                unset($data['registration_id'], $data['signup_id']);
                DB::table('registrations')->insert($data);
            }
        }
    }
};

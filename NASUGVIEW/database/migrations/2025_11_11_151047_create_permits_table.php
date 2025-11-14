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
        Schema::create('permits', function (Blueprint $table) {
            $table->bigIncrements('permit_id');
            
            // Foreign key (must match signup table's signup_id data type)
            $table->unsignedBigInteger('signup_id');
            
            // Business permit fields
            $table->string('businessIdNo', 100)->nullable();
            $table->string('businessTin', 50)->nullable();
            $table->string('businessPermitNo', 100)->nullable();
            $table->date('dateIssued')->nullable();
            $table->date('validUntil')->nullable();
            
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('signup_id')
                  ->references('signup_id')->on('signup')
                  ->onDelete('cascade');
            
            // Indexes
            $table->index('signup_id');
            $table->index('businessPermitNo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permits');
    }
};

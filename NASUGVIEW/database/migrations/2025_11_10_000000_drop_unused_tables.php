<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop old tables that are no longer needed
        Schema::dropIfExists('answers');
        Schema::dropIfExists('choices');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('responses');
        Schema::dropIfExists('forms');
    }

    public function down(): void
    {
        // Cannot recreate the tables without their full structure
        // If you need to rollback, restore from backup
    }
};
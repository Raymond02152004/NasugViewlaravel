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
        if (Schema::hasTable('permits')) {
            Schema::table('permits', function (Blueprint $table) {
                if (!Schema::hasColumn('permits', 'business_id')) {
                    $table->unsignedBigInteger('business_id')->nullable()->after('signup_id');

                    $table->foreign('business_id')
                        ->references('business_id')->on('businessowneraccount')
                        ->onDelete('cascade');

                    $table->index('business_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('permits')) {
            Schema::table('permits', function (Blueprint $table) {
                if (Schema::hasColumn('permits', 'business_id')) {
                    $table->dropForeign(['business_id']);
                    $table->dropIndex(['business_id']);
                    $table->dropColumn('business_id');
                }
            });
        }
    }
};

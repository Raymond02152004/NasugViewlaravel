<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('certificate')) {
            Schema::table('certificate', function (Blueprint $table) {
                if (Schema::hasColumn('certificate', 'logo_left')) {
                    $table->dropColumn('logo_left');
                }
                if (Schema::hasColumn('certificate', 'logo_right')) {
                    $table->dropColumn('logo_right');
                }
                if (Schema::hasColumn('certificate', 'signatories_json')) {
                    $table->dropColumn('signatories_json');
                }
                if (Schema::hasColumn('certificate', 'sig1_img')) {
                    $table->dropColumn('sig1_img');
                }
                if (Schema::hasColumn('certificate', 'sig1_name')) {
                    $table->dropColumn('sig1_name');
                }
                if (Schema::hasColumn('certificate', 'sig1_title')) {
                    $table->dropColumn('sig1_title');
                }
                if (Schema::hasColumn('certificate', 'sig2_img')) {
                    $table->dropColumn('sig2_img');
                }
                if (Schema::hasColumn('certificate', 'sig2_name')) {
                    $table->dropColumn('sig2_name');
                }
                if (Schema::hasColumn('certificate', 'sig2_title')) {
                    $table->dropColumn('sig2_title');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('certificate')) {
            Schema::table('certificate', function (Blueprint $table) {
                if (!Schema::hasColumn('certificate', 'logo_left')) {
                    $table->longText('logo_left')->nullable()->after('font');
                }
                if (!Schema::hasColumn('certificate', 'logo_right')) {
                    $table->longText('logo_right')->nullable()->after('logo_left');
                }
                if (!Schema::hasColumn('certificate', 'signatories_json')) {
                    $table->longText('signatories_json')->nullable()->after('logo_right');
                }
                if (!Schema::hasColumn('certificate', 'sig1_img')) {
                    $table->longText('sig1_img')->nullable()->after('signatories_json');
                }
                if (!Schema::hasColumn('certificate', 'sig1_name')) {
                    $table->string('sig1_name', 160)->nullable()->after('sig1_img');
                }
                if (!Schema::hasColumn('certificate', 'sig1_title')) {
                    $table->string('sig1_title', 180)->nullable()->after('sig1_name');
                }
                if (!Schema::hasColumn('certificate', 'sig2_img')) {
                    $table->longText('sig2_img')->nullable()->after('sig1_title');
                }
                if (!Schema::hasColumn('certificate', 'sig2_name')) {
                    $table->string('sig2_name', 160)->nullable()->after('sig2_img');
                }
                if (!Schema::hasColumn('certificate', 'sig2_title')) {
                    $table->string('sig2_title', 180)->nullable()->after('sig2_name');
                }
            });
        }
    }
};

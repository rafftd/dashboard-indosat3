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
        Schema::table('posm_requests', function (Blueprint $table) {
            // Change attachment_file from string to json
            $table->json('attachment_files')->nullable()->after('design_link');
        });
        
        // Drop old column if exists
        if (Schema::hasColumn('posm_requests', 'attachment_file')) {
            Schema::table('posm_requests', function (Blueprint $table) {
                $table->dropColumn('attachment_file');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posm_requests', function (Blueprint $table) {
            $table->dropColumn('attachment_files');
            $table->string('attachment_file')->nullable()->after('design_link');
        });
    }
};

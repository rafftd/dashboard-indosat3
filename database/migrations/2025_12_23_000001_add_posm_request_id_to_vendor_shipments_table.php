<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('vendor_shipments', function (Blueprint $table) {
            $table->foreignId('posm_request_id')->nullable()->after('user_id')->constrained('posm_requests')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('vendor_shipments', function (Blueprint $table) {
            $table->dropForeign(['posm_request_id']);
            $table->dropColumn('posm_request_id');
        });
    }
};

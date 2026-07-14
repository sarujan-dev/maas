<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('vendor_routes', function (Blueprint $table) {
        if (!Schema::hasColumn('vendor_routes', 'route_name')) {
            $table->string('route_name')->nullable()->after('vendor_id');
        }
    });
}

    public function down()
    {
        Schema::table('vendor_routes', function (Blueprint $table) {
            $table->dropColumn('route_name');
        });
    }
};

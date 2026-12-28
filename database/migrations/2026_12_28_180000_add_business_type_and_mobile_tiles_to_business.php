<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('business')) {
            Schema::table('business', function (Blueprint $table) {
                if (! Schema::hasColumn('business', 'business_type')) {
                    $table->string('business_type', 40)->nullable()->after('name');
                }
                if (! Schema::hasColumn('business', 'mobile_home_tiles')) {
                    $table->text('mobile_home_tiles')->nullable()->after('business_type');
                }
            });

            DB::table('business')
                ->where('id', 3)
                ->whereNull('business_type')
                ->update(['business_type' => 'agro_distributor']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('business')) {
            Schema::table('business', function (Blueprint $table) {
                if (Schema::hasColumn('business', 'mobile_home_tiles')) {
                    $table->dropColumn('mobile_home_tiles');
                }
                if (Schema::hasColumn('business', 'business_type')) {
                    $table->dropColumn('business_type');
                }
            });
        }
    }
};

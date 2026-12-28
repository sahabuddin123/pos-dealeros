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
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (! Schema::hasColumn('products', 'generic_name')) {
                    $table->string('generic_name', 255)->nullable()->after('name');
                }
                if (! Schema::hasColumn('products', 'composition')) {
                    $table->string('composition', 255)->nullable()->after('generic_name');
                }
                if (! Schema::hasColumn('products', 'dose')) {
                    $table->string('dose', 255)->nullable()->after('composition');
                }
                if (! Schema::hasColumn('products', 'pack_size_label')) {
                    $table->string('pack_size_label', 100)->nullable()->after('dose');
                }
                if (! Schema::hasColumn('products', 'pack_size_qty')) {
                    $table->decimal('pack_size_qty', 10, 4)->nullable()->after('pack_size_label');
                }
            });
        }

        if (! Schema::hasTable('supplier_brands')) {
            Schema::create('supplier_brands', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('business_id')->index();
                $table->unsignedInteger('contact_id')->index();
                $table->unsignedInteger('brand_id')->index();
                $table->timestamps();

                $table->unique(['contact_id', 'brand_id'], 'supplier_brands_contact_brand_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier_brands');

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                foreach (['pack_size_qty', 'pack_size_label', 'dose', 'composition', 'generic_name'] as $col) {
                    if (Schema::hasColumn('products', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};

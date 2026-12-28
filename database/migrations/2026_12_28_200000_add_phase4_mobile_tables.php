<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (! Schema::hasTable('service_job_cards')) {
            Schema::create('service_job_cards', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('business_id')->index();
                $table->unsignedInteger('location_id')->nullable();
                $table->unsignedInteger('contact_id')->nullable()->index();
                $table->string('job_no', 50);
                $table->string('customer_name', 191)->nullable();
                $table->string('customer_mobile', 60)->nullable();
                $table->string('device_name', 191);
                $table->string('serial_imei', 120)->nullable();
                $table->text('problem_description')->nullable();
                $table->decimal('estimated_cost', 22, 4)->default(0);
                $table->date('delivery_date')->nullable();
                $table->string('status', 30)->default('pending');
                $table->text('notes')->nullable();
                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('warranty_claims')) {
            Schema::create('warranty_claims', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedInteger('business_id')->index();
                $table->unsignedInteger('contact_id')->nullable()->index();
                $table->unsignedInteger('product_id')->nullable()->index();
                $table->string('claim_no', 50);
                $table->string('customer_name', 191)->nullable();
                $table->string('product_name', 191)->nullable();
                $table->string('serial_no', 120)->nullable();
                $table->date('purchase_date')->nullable();
                $table->text('problem')->nullable();
                $table->string('status', 30)->default('pending');
                $table->text('resolution_note')->nullable();
                $table->unsignedInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        Schema::table('business', function (Blueprint $table) {
            if (! Schema::hasColumn('business', 'monthly_sales_target')) {
                $table->decimal('monthly_sales_target', 22, 4)->nullable()->after('mobile_home_tiles');
            }
            if (! Schema::hasColumn('business', 'app_pin_hash')) {
                $table->string('app_pin_hash', 255)->nullable()->after('monthly_sales_target');
            }
        });
    }

    public function down()
    {
        // Strictly non-destructive down
    }
};

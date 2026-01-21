<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCbscFieldsToWebsiteHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('website_home_management', function (Blueprint $table) {
            $table->json('cbsc_category_ids')->nullable()->after('slider_ids');
            $table->unsignedBigInteger('cbsc_banner_id')->nullable()->after('cbsc_category_ids');
            $table->json('cbsc_shipping_banner_ids')->nullable()->after('cbsc_banner_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('website_home_management', function (Blueprint $table) {
            $table->dropColumn([
                'cbsc_category_ids',
                'cbsc_banner_id',
                'cbsc_shipping_banner_ids',
            ]);
        });
    }
}

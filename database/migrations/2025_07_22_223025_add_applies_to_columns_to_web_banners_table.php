<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAppliesToColumnsToWebBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('web_banners', function (Blueprint $table) {
            $table->tinyInteger('applies_to')->default(0)->comment('0=none,1=category,2=product')->after('active');
            $table->unsignedBigInteger('category_id')->nullable()->after('applies_to');
            $table->unsignedBigInteger('product_id')->nullable()->after('category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('web_banners', function (Blueprint $table) {
            $table->dropColumn(['applies_to', 'category_id', 'product_id']);
        });
    }
}

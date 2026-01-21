<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategorySectionIdsAndSliderIdsToHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('home_management', function (Blueprint $table) {
            $table->json('category_section_ids')->nullable();
            $table->json('slider_ids')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('home_management', function (Blueprint $table) {
            $table->dropColumn(['category_section_ids', 'slider_ids']);
        });
    }
}

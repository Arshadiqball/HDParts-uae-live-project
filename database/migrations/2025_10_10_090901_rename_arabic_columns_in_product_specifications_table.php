<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameArabicColumnsInProductSpecificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_specifications', function (Blueprint $table) {
            $table->renameColumn('spec_title_arabic', 'spec_title_ar');
            $table->renameColumn('spec_descp_arabic', 'spec_descp_ar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_specifications', function (Blueprint $table) {
            $table->renameColumn('spec_title_ar', 'spec_title_arabic');
            $table->renameColumn('spec_descp_ar', 'spec_descp_arabic');
        });
    }
}

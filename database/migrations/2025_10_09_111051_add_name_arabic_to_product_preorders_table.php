<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArabicToProductPreordersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('product_preorders')) {
            Schema::table('product_preorders', function (Blueprint $table) {
                if (!Schema::hasColumn('product_preorders', 'name_arabic')) {
                    $table->string('name_arabic')->nullable()->after('name');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('product_preorders') && Schema::hasColumn('product_preorders', 'name_arabic')) {
            Schema::table('product_preorders', function (Blueprint $table) {
                $table->dropColumn('name_arabic');
            });
        }
    }
}

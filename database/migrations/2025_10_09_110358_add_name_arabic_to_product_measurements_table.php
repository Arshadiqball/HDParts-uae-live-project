<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArabicToProductMeasurementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         if (Schema::hasTable('product_measurements')) {
            Schema::table('product_measurements', function (Blueprint $table) {
                if (!Schema::hasColumn('product_measurements', 'name_arabic')) {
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
         if (Schema::hasTable('product_measurements') && Schema::hasColumn('product_measurements', 'name_arabic')) {
            Schema::table('product_measurements', function (Blueprint $table) {
                $table->dropColumn('name_arabic');
            });
        }
    }
}

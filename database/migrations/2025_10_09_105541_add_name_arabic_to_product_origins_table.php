<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArabicToProductOriginsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         if (Schema::hasTable('product_origins')) {
            Schema::table('product_origins', function (Blueprint $table) {
                if (!Schema::hasColumn('product_origins', 'name_arabic')) {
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
       if (Schema::hasTable('product_origins') && Schema::hasColumn('product_origins', 'name_arabic')) {
            Schema::table('product_origins', function (Blueprint $table) {
                $table->dropColumn('name_arabic');
            });
        }
    }
}

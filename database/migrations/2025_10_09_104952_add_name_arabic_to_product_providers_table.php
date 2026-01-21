<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArabicToProductProvidersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         if (Schema::hasTable('product_providers')) {
            Schema::table('product_providers', function (Blueprint $table) {
                if (!Schema::hasColumn('product_providers', 'name_arabic')) {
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
        if (Schema::hasTable('product_providers') && Schema::hasColumn('product_providers', 'name_arabic')) {
            Schema::table('product_providers', function (Blueprint $table) {
                $table->dropColumn('name_arabic');
            });
        }
    }
}

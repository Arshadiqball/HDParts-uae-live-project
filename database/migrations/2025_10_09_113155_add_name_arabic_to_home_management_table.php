<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArabicToHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('home_management')) {
            Schema::table('home_management', function (Blueprint $table) {
                if (!Schema::hasColumn('home_management', 'name_arabic')) {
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
         if (Schema::hasTable('home_management')) {
            Schema::table('home_management', function (Blueprint $table) {
                if (Schema::hasColumn('home_management', 'name_arabic')) {
                    $table->dropColumn('name_arabic');
                }
            });
        }
    }
}

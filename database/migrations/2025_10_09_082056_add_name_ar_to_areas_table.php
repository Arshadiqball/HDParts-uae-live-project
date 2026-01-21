<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNameArToAreasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('area')) {
            Schema::table('area', function (Blueprint $table) {
                if (!Schema::hasColumn('area', 'name_ar')) {
                    $table->string('name_ar')->nullable()->after('name');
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
        if (Schema::hasTable('area') && Schema::hasColumn('area', 'name_ar')) {
            Schema::table('area', function (Blueprint $table) {
                $table->dropColumn('name_ar');
            });
        }
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyTypeColumnInHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('home_management')->whereNull('type')->update(['type' => 'category']);

        Schema::table('home_management', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        Schema::table('home_management', function (Blueprint $table) {
            $table->enum('type', ['category', 'product', 'banner', 'category_section', 'slider', 'recently_view'])
                  ->default('category')
                  ->after('name'); 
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
            $table->dropColumn('type');
        });

        Schema::table('home_management', function (Blueprint $table) {
            $table->enum('type', ['category', 'product', 'banner', 'recently_view'])
                  ->default('category')
                  ->after('name');
        });
    }
}

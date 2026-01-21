<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTypeCheckOnHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('home_management', function (Blueprint $table) {
            DB::statement("ALTER TABLE home_management DROP CONSTRAINT home_management_type_check");

            // Recreate with 'brand' included
            DB::statement("
                ALTER TABLE home_management
                ADD CONSTRAINT home_management_type_check
                CHECK (type IN ('category','product','banner','category_section','slider','recently_view','brand'))
            ");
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
            DB::statement("ALTER TABLE home_management DROP CONSTRAINT home_management_type_check");

            DB::statement("
                ALTER TABLE home_management
                ADD CONSTRAINT home_management_type_check
                CHECK (type IN ('category','product','banner','category_section','slider','recently_view'))
            ");
        });
    }
}

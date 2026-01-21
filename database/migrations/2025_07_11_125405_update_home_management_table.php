<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('home_management', function (Blueprint $table) {
            if (!Schema::hasColumn('home_management', 'category_section_ids')) {
                $table->json('category_section_ids')->nullable()->after('banner_ids');
            }

            if (!Schema::hasColumn('home_management', 'slider_ids')) {
                $table->json('slider_ids')->nullable()->after('category_section_ids');
            }
        });

        
        DB::statement("ALTER TABLE home_management DROP CONSTRAINT IF EXISTS home_management_type_check");
        DB::statement("ALTER TABLE home_management ADD CONSTRAINT home_management_type_check CHECK (type IN ('category', 'product', 'banner', 'category_section', 'slider'))");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('home_management', function (Blueprint $table) {
            if (Schema::hasColumn('home_management', 'category_section_ids')) {
                $table->dropColumn('category_section_ids');
            }

            if (Schema::hasColumn('home_management', 'slider_ids')) {
                $table->dropColumn('slider_ids');
            }
        });

        DB::statement("ALTER TABLE home_management DROP CONSTRAINT IF EXISTS home_management_type_check");
        DB::statement("ALTER TABLE home_management ADD CONSTRAINT home_management_type_check CHECK (type IN ('category', 'product', 'banner'))");
    }
}

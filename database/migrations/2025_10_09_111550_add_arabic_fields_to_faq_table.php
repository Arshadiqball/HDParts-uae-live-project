<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArabicFieldsToFaqTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         if (Schema::hasTable('faq')) {
            Schema::table('faq', function (Blueprint $table) {
                if (!Schema::hasColumn('faq', 'title_arabic')) {
                    $table->string('title_arabic')->nullable()->after('title');
                }
                if (!Schema::hasColumn('faq', 'description_arabic')) {
                    $table->text('description_arabic')->nullable()->after('description');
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
        if (Schema::hasTable('faq')) {
            Schema::table('faq', function (Blueprint $table) {
                if (Schema::hasColumn('faq', 'title_arabic')) {
                    $table->dropColumn('title_arabic');
                }
                if (Schema::hasColumn('faq', 'description_arabic')) {
                    $table->dropColumn('description_arabic');
                }
            });
        }
    }
}

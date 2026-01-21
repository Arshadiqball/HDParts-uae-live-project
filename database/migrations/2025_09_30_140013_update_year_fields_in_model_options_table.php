<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateYearFieldsInModelOptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('model_options', function (Blueprint $table) {
            $table->dropColumn('option_year');
            $table->string('start_year')->nullable()->after('option_name');
            $table->string('end_year')->nullable()->after('start_year');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('model_options', function (Blueprint $table) {
            $table->dropColumn(['start_year', 'end_year']);
            $table->string('option_year')->nullable()->after('option_name');
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDimensionsToProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->decimal('weight', 10, 2)->nullable()->after('product_origin_id')->comment('Weight in kg');
            $table->decimal('length', 10, 2)->nullable()->after('weight')->comment('Length in cm');
            $table->decimal('width', 10, 2)->nullable()->after('length')->comment('Width in cm');
            $table->decimal('height', 10, 2)->nullable()->after('width')->comment('Height in cm');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->dropColumn(['weight', 'length', 'width', 'height']);
        });
    }
}

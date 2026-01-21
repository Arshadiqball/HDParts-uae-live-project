<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWholesaleFieldsToProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->tinyInteger('is_wholesale')->default(0)->after('minimum_order_quantity');
            $table->integer('wholesale_quantity')->nullable()->after('is_wholesale');
            $table->decimal('wholesale_discount_percentage', 5, 2)->nullable()->after('wholesale_quantity');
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
            $table->dropColumn(['is_wholesale', 'wholesale_quantity', 'wholesale_discount_percentage']);
        });
    }
}

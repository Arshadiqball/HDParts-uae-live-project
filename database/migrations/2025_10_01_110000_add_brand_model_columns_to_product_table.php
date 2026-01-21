<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBrandModelColumnsToProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_model_id')->nullable()->after('product_brand_id');
            $table->json('model_option_id')->nullable()->after('brand_model_id');

            // Add foreign key constraint if brand_models table exists
            // Uncomment if you want strict referential integrity
            // $table->foreign('brand_model_id')->references('model_id')->on('brand_models')->onDelete('set null');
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
            // Drop foreign key first if it exists
            // $table->dropForeign(['brand_model_id']);

            $table->dropColumn(['brand_model_id', 'model_option_id']);
        });
    }
}

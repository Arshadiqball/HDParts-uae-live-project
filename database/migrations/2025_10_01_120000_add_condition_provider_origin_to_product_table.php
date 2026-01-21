<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddConditionProviderOriginToProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            $table->unsignedBigInteger('product_condition_id')->nullable()->after('brand_model_id');
            $table->unsignedBigInteger('product_provider_id')->nullable()->after('product_condition_id');
            $table->unsignedBigInteger('product_origin_id')->nullable()->after('product_provider_id');

            // Add foreign key constraints
            $table->foreign('product_condition_id')->references('id')->on('product_conditions')->onDelete('set null');
            $table->foreign('product_provider_id')->references('id')->on('product_providers')->onDelete('set null');
            $table->foreign('product_origin_id')->references('id')->on('product_origins')->onDelete('set null');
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
            $table->dropForeign(['product_condition_id']);
            $table->dropForeign(['product_provider_id']);
            $table->dropForeign(['product_origin_id']);

            $table->dropColumn(['product_condition_id', 'product_provider_id', 'product_origin_id']);
        });
    }
}

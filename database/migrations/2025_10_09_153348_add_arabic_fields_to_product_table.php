<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArabicFieldsToProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product', function (Blueprint $table) {
            // Check and add columns only if they don't exist
            if (!Schema::hasColumn('product', 'product_desc_full_arabic')) {
                $table->text('product_desc_full_arabic')->nullable()->after('product_desc_full');
            }
            if (!Schema::hasColumn('product', 'product_desc_short_arabic')) {
                $table->text('product_desc_short_arabic')->nullable()->after('product_desc_short');
            }
            if (!Schema::hasColumn('product', 'buy_return_policy_arabic')) {
                $table->text('buy_return_policy_arabic')->nullable()->after('buy_return_policy');
            }
            if (!Schema::hasColumn('product', 'product_tags')) {
                $table->text('product_tags')->nullable()->after('product_discounted_price');
            }
            if (!Schema::hasColumn('product', 'product_tags_arabic')) {
                $table->text('product_tags_arabic')->nullable()->after('product_tags');
            }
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
            $table->dropColumn([
                'product_desc_full_arabic',
                'product_desc_short_arabic',
                'buy_return_policy_arabic',
                'product_tags',
                'product_tags_arabic'
            ]);
        });
    }
}

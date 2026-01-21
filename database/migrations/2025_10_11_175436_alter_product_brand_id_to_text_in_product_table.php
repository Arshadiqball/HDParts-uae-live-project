<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductBrandIdToTextInProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Create a temporary TEXT column
        \DB::statement("ALTER TABLE product ADD COLUMN product_brand_id_temp TEXT");

        // Copy and convert existing single ID values to JSON array format
        \DB::statement("
            UPDATE product
            SET product_brand_id_temp = CASE
                WHEN product_brand_id IS NOT NULL
                THEN '[\"' || product_brand_id::text || '\"]'
                ELSE NULL
            END
            WHERE product_brand_id IS NOT NULL
        ");

        // Drop the old integer column
        \DB::statement("ALTER TABLE product DROP COLUMN product_brand_id");

        // Rename the temporary column to the original name
        \DB::statement("ALTER TABLE product RENAME COLUMN product_brand_id_temp TO product_brand_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Create a temporary integer column
        \DB::statement("ALTER TABLE product ADD COLUMN product_brand_id_temp INTEGER");

        // Convert JSON arrays back to single IDs (take first element)
        \DB::statement("
            UPDATE product
            SET product_brand_id_temp = CASE
                WHEN product_brand_id IS NOT NULL AND product_brand_id ~ '^\\[.*\\]$'
                THEN (product_brand_id::json->0)::text::integer
                ELSE product_brand_id::integer
            END
            WHERE product_brand_id IS NOT NULL
        ");

        // Drop the TEXT column
        \DB::statement("ALTER TABLE product DROP COLUMN product_brand_id");

        // Rename the temporary column to the original name
        \DB::statement("ALTER TABLE product RENAME COLUMN product_brand_id_temp TO product_brand_id");
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterBrandModelIdToTextInProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Create a temporary TEXT column
        \DB::statement("ALTER TABLE product ADD COLUMN brand_model_id_temp TEXT");

        // Copy and convert existing single ID values to JSON array format
        \DB::statement("
            UPDATE product
            SET brand_model_id_temp = CASE
                WHEN brand_model_id IS NOT NULL
                THEN '[\"' || brand_model_id::text || '\"]'
                ELSE NULL
            END
            WHERE brand_model_id IS NOT NULL
        ");

        // Drop the old bigint column
        \DB::statement("ALTER TABLE product DROP COLUMN brand_model_id");

        // Rename the temporary column to the original name
        \DB::statement("ALTER TABLE product RENAME COLUMN brand_model_id_temp TO brand_model_id");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Create a temporary bigint column
        \DB::statement("ALTER TABLE product ADD COLUMN brand_model_id_temp BIGINT");

        // Convert JSON arrays back to single IDs (take first element)
        \DB::statement("
            UPDATE product
            SET brand_model_id_temp = CASE
                WHEN brand_model_id IS NOT NULL AND brand_model_id ~ '^\\[.*\\]$'
                THEN (brand_model_id::json->0)::text::bigint
                ELSE brand_model_id::bigint
            END
            WHERE brand_model_id IS NOT NULL
        ");

        // Drop the TEXT column
        \DB::statement("ALTER TABLE product DROP COLUMN brand_model_id");

        // Rename the temporary column to the original name
        \DB::statement("ALTER TABLE product RENAME COLUMN brand_model_id_temp TO brand_model_id");
    }
}

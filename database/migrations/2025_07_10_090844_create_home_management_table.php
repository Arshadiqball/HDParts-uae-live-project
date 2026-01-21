<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHomeManagementTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('home_management_models');

        Schema::create('home_management', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['category', 'product', 'banner']);
            $table->unsignedBigInteger('category_id')->nullable();
            $table->json('product_ids')->nullable();
            $table->json('banner_ids')->nullable();
            $table->boolean('active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('home_management');
    }
}

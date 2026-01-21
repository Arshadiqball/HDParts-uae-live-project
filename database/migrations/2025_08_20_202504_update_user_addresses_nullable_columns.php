<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUserAddressesNullableColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
       Schema::table('user_address', function (Blueprint $table) {
            $table->string('address')->nullable()->change();
            $table->string('address_type')->nullable()->change();
            $table->string('location')->nullable()->change();
            $table->string('full_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_address', function (Blueprint $table) {
            $table->string('address')->nullable(false)->change();
            $table->string('address_type')->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
            $table->string('full_name')->nullable(false)->change();
        });
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOptionsToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('size')->nullable();
            $table->string('ice_level')->nullable();
            $table->string('sugar_level')->nullable();
            $table->string('topping')->nullable();
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'size',
                'ice_level',
                'sugar_level',
                'topping'
            ]);
        });
    }
}

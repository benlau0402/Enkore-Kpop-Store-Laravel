<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OrderItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema :: create('order_item', function (Blueprint $table) {
            $table->id('orderItemID');
            $table->string('orderID');
            $table->string('productID');
            $table->string('quantity');
            $table->string('paymentStatus');
            $table->string('shipmmetStatus');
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
        //
    }
}

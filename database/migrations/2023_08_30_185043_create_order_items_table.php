<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable()->comment('Belongs To Order Table.');
            $table->unsignedBigInteger('stock_id')->nullable()->comment('Belongs To Product Quantity Table.');
            $table->integer('quantity')->default(0)->comment('Sell Quantity');
            $table->decimal('purchase_rate', 10, 2)->default(0.0)->comment('Buy Price Per Quantity.');
            $table->decimal('sell_rate', 10, 2)->default(0.0)->comment('Sell Price Per Quantity.');
            $table->decimal('sell_price', 10, 2)->default(0.0)->comment('Including Discount.');
            $table->decimal('discount_rate', 10, 2)->default(0.0)->comment('Sell Quantity.');
            $table->decimal('discount', 10, 2)->default(0.0)->comment('Sell Quantity.');
            $table->decimal('commission', 10, 2)->default(0.0)->comment('Sell Quantity.');
            $table->tinyInteger('is_free')->default(0)->comment('0=No,1=Yes');
            $table->enum('status', ['Active', 'Inactive', 'Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreign('stock_id')->references('id')->on('stock_infos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_items');
    }
};

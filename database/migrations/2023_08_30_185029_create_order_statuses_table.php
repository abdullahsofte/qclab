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
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('office_label')->nullable();
            $table->string('seller_label')->nullable();
            $table->string('customer_label')->nullable();
            $table->string('bg_color')->nullable();
            $table->string('font_color')->nullable();
            $table->enum('is_bkash_paid',['Yes',"No"])->default('No');
            $table->enum('is_online_paid',['Yes',"No"])->default('No');
            $table->enum('is_cash_on',['Yes',"No"])->default('No');
            $table->enum('is_cancel',['Yes',"No"])->default('No');
            $table->enum('is_delivered',['Yes',"No"])->default('No');
            $table->enum('is_processing',['Yes',"No"])->default('Yes');
            $table->enum('is_shipping',['Yes',"No"])->default('No');
            $table->enum('show_for_seller',['Yes',"No"])->default('Yes');
            $table->enum('status',['Active','Inactive','Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_statuses');
    }
};

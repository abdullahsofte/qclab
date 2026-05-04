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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique()->nullable();
            $table->dateTime('order_date')->default(now())->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('address_id')->nullable();
            $table->unsignedBigInteger('union_id')->nullable();
            $table->decimal('product_price', 10, 2)->default(0.0);
            $table->decimal('product_discount', 10, 2)->default(0.0);
            $table->decimal('invoice_discount', 10, 2)->default(0.0);
            $table->decimal('delivery_charge', 10, 2)->default(0.0);
            $table->decimal('commission', 10, 2)->default(0.0)->comment('total commission of sales');
            $table->unsignedBigInteger('voucher_id')->nullable()->comment('Use From Voucher Discount Table');
            $table->tinyInteger('is_bkash_paid')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_online_paid')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_cash_on')->default(1)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_address_printed')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_invoice_printed')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_delivered')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_cancelled')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_proccessing')->default(1)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_packing')->default(0)->comment('0=No,1=Yes.');
            $table->tinyInteger('is_shipping')->default(0)->comment('0=No,1=Yes.');
            $table->enum('status', ['Active', 'Inactive', 'Deleted'])->default('Active');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('address_id')->references('id')->on('customer_addresses')->onDelete('cascade');
            $table->foreign('union_id')->references('id')->on('unions')->onDelete('cascade');
            $table->foreign('voucher_id')->references('id')->on('vouchers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
};

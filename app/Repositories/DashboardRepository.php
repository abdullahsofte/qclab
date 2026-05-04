<?php

namespace App\Repositories;

use App\Interfaces\DashboardInterface;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;

class DashboardRepository implements DashboardInterface
{
    protected $model, $customer, $order, $product;

    public function __construct(
        Customer $customer,
        Order $order,
        Product $product
        )
    {
        $this->customer = $customer;
        $this->order = $order;
        $this->product = $product;
    }

   

    public function activeCustomers()
    {
        return $this->customer->whereNull('deleted_at')->where('status', 'Active');
    }

    public function inactiveCustomers()
    {
        return $this->customer->whereNull('deleted_at')->where('status', 'Inactive');
    }

    public function orders()
    {
        return $this->order->whereNull('deleted_at');
    }

    public function shippingOrders()
    {
        return $this->order->whereNull('deleted_at')->where('is_shipping', '1')->where('status', 'Active');
    }

    public function orderProcessing()
    {
        return $this->order->whereNull('deleted_at')->where('is_proccessing', '1')->where('status', 'Active');
    }

    public function orderCancelled()
    {
        return $this->order->whereNull('deleted_at')->where('is_cancelled', '1')->where('status', 'Active');
    }

    public function orderDelivered()
    {
        return $this->order->whereNull('deleted_at')->where('is_delivered', '1')->where('status', 'Active');
    }

    public function commissions()
    {
        return $this->order->whereNull('deleted_at')->where('status', 'Active');
    }

    public function orderPrice()
    {
        return $this->order->whereNull('deleted_at')->where('status', 'Active');
    }

    public function products()
    {
        return $this->product->whereNull('deleted_at');
    }
}

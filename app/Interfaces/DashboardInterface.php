<?php

namespace App\Interfaces;

interface DashboardInterface
{
   
    public function activeCustomers();
    public function inactiveCustomers();
    public function orders();
    public function shippingOrders();
    public function orderProcessing();
    public function orderCancelled();
    public function orderDelivered();
    public function commissions();
    public function orderPrice();
    public function products();
}

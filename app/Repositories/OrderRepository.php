<?php

namespace App\Repositories;

use App\Interfaces\OrderInterface;
use App\Models\Order;

class OrderRepository implements OrderInterface
{
    protected $model;

    public function __construct(Order $model)
    {
        $this->model = $model;
    }

    // public function list()
    // {
    //     return $this->model->whereNull('deleted_at');
    // }
    public function list()
    {
        return $this->model->query();
    }


    public function all()
    {
        return $this->model->whereNull('deleted_at')->all();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(array $data, $id)
    {
        $dataInfo = $this->model->findOrFail($id);

        $dataInfo->update($data);

        return $dataInfo;
    }

    public function delete($id)
    {
        $dataInfo = $this->model->find($id);

        if (!empty($dataInfo)) {

            $dataInfo->deleted_at = date('Y-m-d H:i:s');

            $dataInfo->status = 'Deleted';

            return ($dataInfo->save());
        }
        return false;
    }


    public function orderListForCustomer()
    {
        return  $this->model->whereNull('deleted_at')
            ->with(['customerInfo', 'deliveryAddress', 'deliveryAreaInfo'])
            ->where("customer_id", auth('customer')->user()->id);
    }

    public function wishlistForCustomer()
    {
        return  $this->model->whereNull('deleted_at')
            ->with(['customerInfo', 'deliveryAddress', 'deliveryAreaInfo'])
            ->where("customer_id", auth('customer')->user()->id);
    }

    public function customerlastDeliveryAddress($customerId)
    {
        return $this->model->where('orders.customer_id', $customerId)
            ->join('customer_addresses', 'customer_addresses.id', '=', 'orders.address_id')
            ->join('view_delivery_areas', 'view_delivery_areas.union_id', '=', 'customer_addresses.union_id')
            ->where('customer_addresses.status', 'Active')
            ->orderBy('orders.id', 'desc')
            ->selectRaw("customer_addresses.*,view_delivery_areas.*")
            ->first();
    }

    public function invoice($order_no)
    {
        return $this->model
            ->with(['customerInfo', 'deliveryAddress', 'orderItems'])
            ->where('order_no', $order_no)
            ->firstOrFail();
    }

    public function invoiceForCustomer($order_no)
    {

        return $this->model
            ->with(['customerInfo', 'deliveryAddress', 'orderItems'])
            ->where('order_no', $order_no)
            ->where('customer_id', auth('customer')->user()->id ?? null)
            ->firstOrFail();
    }
    public function getCustomerTotalOrders()
    {
        return $this->model
            ->where('customer_id', auth('customer')->user()->id ?? null)
            ->count();
    }

    public function orderStatusLogs($order_id)
    {
        return $this->model
            ->with(['customerInfo', 'getAllStatusLogs'])
            ->where('id', $order_id)
            ->firstOrFail();
    }
}

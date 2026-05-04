<?php

namespace App\Services;

use App\Models\ViewDeliveryArea;
use App\Models\Union;
use Carbon\Carbon;

class DeliveryService
{
    protected $model,$unionModel;

    public function __construct(ViewDeliveryArea $model,Union $unionModel)
    {
        $this->model=$model;
        $this->unionModel=$unionModel;
    }

    public function list()
    {
       return $this->model->where('union_status','Active');
    }

    public function updateDeliveryCharge($data,$id) 
    {
        $dataInfo = $this->unionModel->findOrFail($id);

        $dataInfo->update($data);

        return $dataInfo;
    }
}

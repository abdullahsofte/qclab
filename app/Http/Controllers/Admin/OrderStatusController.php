<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use App\Repositories\OrderStatusRepository;
use App\Http\Requests\OrderStatusRequest;
use Exception;
use App\Traits\SystemTrait;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderStatusController extends BaseController
{
    use SystemTrait;
    protected $repository;

    public function __construct(OrderStatusRepository $repository)
    {
        $this->repository = $repository;
    }

    function index() : View {

        $tableHeaders=['Sl/No','office_label','seller_label','customer_label','bg_color', 'font_color', 'is_paid', 'is_cash_on', 'is_cancel', 'is_delivered',
                        'is_processing', 'is_shipping', 'show_for_seller', 'Status','Action'];

        $dataFields=[
            ['fieldName'=>'office_label','class'=>'text-center'],
            ['fieldName'=>'seller_label','class'=>'text-center'],
            ['fieldName'=>'customer_label','class'=>'text-center'],
            ['fieldName'=>'bg_color','class'=>'text-center'],
            ['fieldName'=>'font_color','class'=>'text-center'],
            ['fieldName'=>'is_paid','class'=>'text-center'],
            ['fieldName'=>'is_cash_on','class'=>'text-center'],
            ['fieldName'=>'is_cancel','class'=>'text-center'],
            ['fieldName'=>'is_delivered','class'=>'text-center'],
            ['fieldName'=>'is_processing','class'=>'text-center'],
            ['fieldName'=>'is_shipping','class'=>'text-center'],
            ['fieldName'=>'show_for_seller','class'=>'text-center'],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list();

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        if(request()->filled('email'))
            $query->whereLike('email',request()->email.'%');

        if(request()->filled('phone'))
            $query->whereLike('phone',request()->phone.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.orderStatus.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.orderStatus.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-warning',
                    'icon'=>'edit',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.orderStatus.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash-2',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());
        return view('admins.orderStatus.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.orderStatus.create');
    }

    public function store(OrderStatusRequest $request)
    {
         DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo               = $this->repository->create($data);
            if ($dataInfo)
            {
                $message = 'orderStatus Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'footer_menus',$message);
                $url =  $url = route('admin.orderStatus.index');;
                // $url = (auth('admin')->user()->can('orderStatus-List')) ? route('admin.orderStatus.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create orderStatus.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','orderStatusController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    public function edit():View
    {
        $menus=$this->repository->list();
        $dataInfo=$this->repository->find(request()->id);
        return view('admins.orderStatus.edit',compact('menus','dataInfo'));
    }

    public function update(OrderStatusRequest $request)
    {
        $data = $request->validated();
        $dataInfo = $this->repository->update($data, $request->id);
         DB::beginTransaction();
        try {
            $data = $request->validated();
            $dataInfo = $this->repository->update($data,request()->id);
            // if ($dataInfo->wasChanged())
            if ($dataInfo)
            {
                // dd($dataInfo);
                $message = 'Order Status Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'order_statuses',$message);
                $url = route('admin.orderStatus.index');
                // $url = (auth('admin')->user()->can('orderStatus-List')) ? route('admin.orderStatus.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Order Status.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','orderStatusController','update',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id):JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id))
            {
                $message = 'OrderStatus Deleted Successfully';
                $this->storeAdminWorkLog($id,'OrderStatuss',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete OrderStatus.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','OrderStatusController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

    function changeStatus() : JsonResponse {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged())
            {
                $message = 'OrderStatus '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'OrderStatuss',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." OrderStatus.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','OrderStatusController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Item;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\ItemRequest;
use Illuminate\Support\Facades\DB;
use App\Repositories\ItemRepository;
use App\Repositories\ItemAttributesRepository;
use Illuminate\Routing\Controller as BaseController;

class ItemController extends BaseController
{
    use SystemTrait;

    protected $repository, $itemAttributesRepository;

    public function __construct(ItemRepository $repository, ItemAttributesRepository $itemAttributesRepository)
    {
        $this->repository = $repository;
        $this->itemAttributesRepository = $itemAttributesRepository;
    }
    function index() : View {

        $tableHeaders=['Sl/No','Name','Description','Attributes','Status','Action'];

        $dataFields=[
            ['fieldName'=>'name','class'=>'text-center'],
            ['fieldName'=>'description','class'=>'text-center'],
            ['fieldName'=>'itemAttributes','class'=>'text-left','hasSubField'=>true,'subFieldName'=>'item_attribute_with_type','isArray'=>true,'isMultiDimentionArray'=>true],
            ['fieldName'=>'status','class'=>'text-center'],
        ];


        $query=$this->repository->list()->with(['itemAttributes']);

        if(request()->filled('name'))
            $query->where('name','like',request()->name.'%');

        $datas=$query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes=[
                [
                    'route'=>route('admin.item.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.item.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-warning',
                    'icon'=>'edit',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.item.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash-2',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        $datas=regeneratePagination($formatedDatas,$datas->total(),$datas->perPage(),$datas->currentPage());

        return view('admins.item.index',compact('datas','dataFields','tableHeaders'));
    }

    public function create()
    {
        return view('admins.item.create');
    }

    public function store(ItemRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $itemData['name'] = $data['name'];
            $itemData['description'] = $data['description'];
            $itemDataInfo = $this->repository->create($itemData);

            $array=[];
            foreach($request['attributes'] as $key=>$attribute){
                $this->itemAttributesRepository->create(['item_id' =>$itemDataInfo['id'], 'attribute'=>$attribute,'type'=>$request['attributes_types'][$key]]);
            }
            // $itemAttributesDataInfo = ;


            if ($itemDataInfo) {
                $message = 'Item Created Successfully';
                $this->storeAdminWorkLog($itemDataInfo->id,'Items',$message);
                $url = (auth('admin')->user()->can('Item-List')) ? route('admin.Item.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Created Item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ItemController','store',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit():View
    {
        $dataInfo=$this->repository->find(request()->id);

        return view('admins.Item.edit',compact('dataInfo'));
    }

    public function update(ItemRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $itemData['name'] = $data['name'];
            $itemData['description'] = $data['description'];

            $dataInfo = $this->repository->update($data,request()->id);

            foreach($request['attributes'] as $key=>$attribute){
                if (isset($request['attribute_id'][$key]) != '') {
                    $this->itemAttributesRepository->update(['attribute'=>$request['attributes'][$key],'type'=>$request['attributes_types'][$key]], $request['attribute_id'][$key]);
                } else {
                    $this->itemAttributesRepository->create(['item_id' =>$dataInfo['id'], 'attribute'=>$attribute,'type'=>$request['attributes_types'][$key]]);
                }
            }

            // if ($dataInfo->wasChanged()) {
                $message = 'Item Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Items',$message);
                $url = (auth('admin')->user()->can('item-List')) ? route('admin.item.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            // } else {
            //     DB::rollBack();
            //     $message = "Failed To Updated Item.";
            //     return response()->json($this->warningResponse($message, null, null), 200);
            // }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ItemController','update',substr($err,0,1000));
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
                $message = 'Item Deleted Successfully';
                $this->storeAdminWorkLog($id,'Items',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ItemController','destroy',substr($err,0,1000));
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
                $message = 'Item '.request()->status.' Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'Items',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To ".request()->status." Item.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ItemController','changeStatus',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    // function loadItemFeatures() : View {
    //     $itemInfo=$this->repository->find(request()->id);
    //     return view('admins.products.__itemAttribute',compact('itemInfo'));
    // }

    public function loadItemFeatures(): View
    {
        $itemId = request()->id;
        $productId = request()->product_id;

        $itemInfo = Item::with(['itemAttributes' => function ($query) use ($productId) {
            $query->with(['productAttribute' => function ($subQuery) use ($productId) {
                $subQuery->where('product_id', $productId);
            }]);
        }])->find($itemId);

        return view('admins.products.__itemAttribute', compact('itemInfo'));
    }

}

<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServicesRequest;
use App\Repositories\ServiceCategoryRepository;
use App\Repositories\ServiceRepository;

class ServiceController extends Controller
{
    use SystemTrait;
    protected $repository, $categoryRepository;

    public function __construct(ServiceRepository $repository, ServiceCategoryRepository $categoryRepository)
    {
        $this->repository = $repository;
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Slug', 'Meta Title', 'Meta Keywords', 'Meta Description', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'slug', 'class' => 'text-center'],
            ['fieldName' => 'meta_title', 'class' => 'text-center'],
            ['fieldName' => 'meta_keywords', 'class' => 'text-center'],
            ['fieldName' => 'meta_description', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->repository->list();
        $categories = $this->categoryRepository->activeList();

        if (request()->filled('name')) {
            $query->where('name', 'like', request()->name . '%');
        }

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route'=>route('admin.services.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class'=>getStatusChangeBtn($data->status).' btn- status_change',
                    'icon'=>getStatusChangeIcon($data->status),
                    'text'=>null,
                    'title'=>'Status Change',
                ],
                [
                    'route'=>route('admin.services.edit', ['id' => $data->id]),
                    'class'=>'text-center text-light btn-dark',
                    'icon'=>'edit-2',
                    'text'=>null,
                    'title'=>'Edit',
                ],
                [
                    'route'=>route('admin.services.delete', ['id' => $data->id]),
                    'class'=>'btn-danger text-center text-light delete',
                    'icon'=>'trash',
                    'title'=>null,
                ],
            ];
            return $data;
        });

        return view('admins.service.index', compact('datas', 'tableHeaders', 'dataFields', 'formatedDatas', 'categories'));
    }
    public function create()
    {
        $categories = $this->categoryRepository->activeList();
        return view('admins.service.create', compact('categories'));
    }

    public function store(ServicesRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image')){

                $data['image'] = $this->imageUpload($request->file('image'), 'images/services');
            }

            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'services', $request->content ?? '', 'service')) {
                $message = 'Services Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'services', $message);
                $url =  route('admin.services.create');
                // $url = (auth('admin')->user()->can('services-List')) ? route('admin.services.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Services.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServicesController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit($id)
    {
        $dataInfo = $this->repository->find($id);
        $categories = $this->categoryRepository->activeList();
        if (!$dataInfo) {
            return redirect()->route('admin.services.index')->with('error', 'Service not found.');
        }
        return view('admins.service.edit', compact('dataInfo', 'categories'));
    }

 public function update(ServicesRequest $request) : JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            // dd($data);
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'images/services');


            $dataInfo = $this->repository->update($data,request()->id);
            // dd($dataInfo);
            $deletePreContent = $this->deleteDescription($dataInfo->id,'services','service');

            if ($dataInfo && $this->storeDescription($dataInfo->id,'services',$request->content??'','service')) {
                $message = 'Service Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id,'services',$message);
                $url =  route('admin.services.index');
                // $url = (auth('admin')->user()->can('services-List')) ? route('admin.services.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Service.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ServicesController','update',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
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
                $message = 'Service Deleted Successfully';
                $this->storeAdminWorkLog($id,'services',$message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Service.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }

        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin','ServicesController','destroy',substr($err,0,1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }

    }

    public function changeStatus($id, $status): JsonResponse
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->repository->find($id);
            if (!$dataInfo) {
                return response()->json($this->errorResponse('Service not found.', null, null), 404);
            }

            $dataInfo->status = $status;
            if ($dataInfo->save()) {
                $message = 'Service Status Changed Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'services', $message);
                DB::commit();
                return response()->json($this->successResponse($message, null, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse('Failed to change service status.', null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServicesController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse('Server Errors Occur. Please Try Again.', url()->previous(), null), 200);
        }
    }
}

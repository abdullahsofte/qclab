<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceCategoryRequest;
use App\Repositories\ServiceCategoryRepository;

class ServiceCategoryController extends Controller
{
    use SystemTrait;
    protected $repository;
    public function __construct(ServiceCategoryRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Slug', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'slug', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];


        $query = $this->repository->list();

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.service_category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.service_category.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.service_category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.serviceCategory.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        return view('admins.serviceCategory.create');
    }

  public function store(ServiceCategoryRequest $request)
{
    DB::beginTransaction();
    try {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageUpload($request->file('image'), 'ServiceCategory');
        }

        // dd($data);

        $dataInfo = $this->repository->create($data);

        if ($dataInfo) {
            $message = 'Service Category Store Successfully';
            $this->storeAdminWorkLog($dataInfo->id, 'service_categories', $message);

            $url = route('admin.service_category.create');
            // $url = (auth('admin')->user()->can('Service-Category-List')) ? route('admin.service_category.index') : null;

            DB::commit();
            return response()->json($this->successResponse($message, $url, null), 200);
        } else {
            DB::rollBack();
            $message = "Failed To Create Service Category.";
            return response()->json($this->warningResponse($message, null, null), 200);
        }
    } catch (Exception $err) {
        DB::rollBack();

        $this->storeSystemError('Admin', 'ServiceCategoryController', 'store', substr($err->getMessage(), 0, 1000));

        $message = "Server Errors Occur. Please Try Again.";
        $url = url()->previous();

        return response()->json($this->errorResponse($message, $url, null), 200);
    }
}

    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        return view('admins.serviceCategory.edit', compact('dataInfo'));
    }

    public function update(ServiceCategoryRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            $dataInfo = $this->repository->find(request()->id);

            // যদি নতুন image থাকে, তাহলে পুরান file মুছে ফেলি
            if ($request->hasFile('image')) {
                if (!empty($dataInfo->image) && file_exists(public_path($dataInfo->image))) {
                    unlink(public_path($dataInfo->image));
                }
                $data['image'] = $this->imageUpload($request->file('image'), 'ServiceCategory');
            }

            $dataInfo = $this->repository->update($data, request()->id);

            // dd($dataInfo);
            if ($dataInfo) {
                $message = 'Service Category Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'service_categories', $message);
                $url =  route('admin.service_category.index');
                // $url = (auth('admin')->user()->can('Service-Category-List')) ? route('admin.service_category.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Service Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServiceCategoryController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->repository->find($id);

            if ($this->repository->delete($id)) {
                // পুরানো image file মুছে ফেলি
                if (!empty($dataInfo->image) && file_exists(public_path($dataInfo->image))) {
                    unlink(public_path($dataInfo->image));
                }

                $message = 'Service Category Deleted Successfully';
                $this->storeAdminWorkLog($id, 'service_categories', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Service Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServiceCategoryController', 'destroy', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    function changeStatus(): JsonResponse
    {

        DB::beginTransaction();
        try {

            $dataInfo = $this->repository->changeStatus(request());

            if ($dataInfo->wasChanged()) {
                $message = 'ServiceCategory ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'ServiceCategories', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " ServiceCategory.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ServiceCategoryController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\IndustryRequest;
use App\Repositories\IndustriesCategoryRepository;
use App\Repositories\IndustryRepository;

class IndustryController extends Controller
{
    use SystemTrait;
    protected $repository, $categoryRepository;

    public function __construct(IndustryRepository $repository, IndustriesCategoryRepository $categoryRepository)
    {
        $this->repository = $repository;
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $tableHeaders = ['Sl/No', 'Image', 'Title', 'Meta Title', 'Meta Keywords', 'Meta Description', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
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
                    'route' => route('admin.industry.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.industry.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.industry.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        return view('admins.industry.index', compact('datas', 'tableHeaders', 'dataFields', 'formatedDatas', 'categories'));
    }
    public function create()
    {
        $categories = $this->categoryRepository->activeList();
        return view('admins.industry.create', compact('categories'));
    }

    public function store(IndustryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('image')) {

                $data['image'] = $this->imageUpload($request->file('image'), 'images/industry');
            }

            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'industry', $request->content ?? '', 'service')) {
                $message = 'Industry Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'industry', $message);
                $url =  route('admin.industry.create');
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
            $this->storeSystemError('Admin', 'IndustryController', 'store', substr($err, 0, 1000));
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
            return redirect()->route('admin.industry.index')->with('error', 'Service not found.');
        }
        return view('admins.industry.edit', compact('dataInfo', 'categories'));
    }

    public function update(IndustryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'images/industry');


            $dataInfo = $this->repository->update($data, request()->id);
            $deletePreContent = $this->deleteDescription($dataInfo->id, 'industries', 'industries');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'industries', $request->content ?? '', 'industries')) {
                // dd($dataInfo);
                $message = 'Industry Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'industry', $message);
                $url =  route('admin.industry.index');

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Service.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustryController', 'update', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroy($id): JsonResponse
    {
        DB::beginTransaction();
        try {
            if ($this->repository->delete($id)) {
                $message = 'Service Deleted Successfully';
                $this->storeAdminWorkLog($id, 'industry', $message);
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
            $this->storeSystemError('Admin', 'IndustryController', 'destroy', substr($err, 0, 1000));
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
                $this->storeAdminWorkLog($dataInfo->id, 'industry', $message);
                DB::commit();
                return response()->json($this->successResponse($message, null, null), 200);
            } else {
                DB::rollBack();
                return response()->json($this->warningResponse('Failed to change service status.', null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'IndustryController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            return response()->json($this->errorResponse('Server Errors Occur. Please Try Again.', url()->previous(), null), 200);
        }
    }
}

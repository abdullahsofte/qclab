<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Repositories\ClientRepository;

class ClientController extends Controller
{
    use SystemTrait;
    protected $repository;

    public function __construct(ClientRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Logo', 'Client Name', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'logo', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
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
                    'route' => route('admin.client.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.client.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.client.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.client.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function create()
    {
        return view('admins.client.create');
    }

    public function store(ClientRequest $request)
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('logo'))
                $data['logo']     = $this->imageUpload($request->file('logo'), 'client');

            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                $message = 'Client Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'clients', $message);
                $url = route('admin.client.create');
                // $url = (auth('admin')->user()->can('Client-List')) ? route('admin.client.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();

                $message = "Failed To Create Client.";

                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();

            $this->storeSystemError('Admin', 'AdminController', 'store', substr($err, 0, 1000));

            DB::commit();

            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();

            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        return view('admins.client.edit', compact('dataInfo'));
    }
    public function update(ClientRequest $request)
    {
        DB::beginTransaction();
        try {

            $data = $request->validated();

            if ($request->hasFile('logo'))
                $data['logo']    = $this->imageUpload($request->file('logo'), 'client');

            $dataInfo = $this->repository->update($data, request()->id);

            if ($dataInfo) {

                $message = 'Client Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'clients', $message);
                $url = route('admin.client.index');
                // $url = (auth('admin')->user()->can('Client-List')) ? route('admin.client.index') : null;
                DB::commit();

                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Client.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ClientController', 'update', substr($err, 0, 1000));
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
            if ($this->repository->delete($id)) {
                $message = 'Client Deleted Successfully';
                $this->storeAdminWorkLog($id, 'Clients', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ClientController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Brand ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Brands', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Brand.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ClientController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}

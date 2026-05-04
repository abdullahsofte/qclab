<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Repositories\ProjectRepository;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    use SystemTrait;
    protected $repository;
    public function __construct(ProjectRepository $repository)
    {
        $this->repository = $repository;
    }
    function index(): View
    {

        $tableHeaders = ['Sl/No', 'image', 'title', 'type', 'slug', 'meta_title', 'meta_keywords', 'meta_description', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'title', 'class' => 'text-center'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'slug', 'class' => 'text-center'],
            ['fieldName' => 'meta_title', 'class' => 'text-center'],
            ['fieldName' => 'meta_keywords', 'class' => 'text-center'],
            ['fieldName' => 'meta_description', 'class' => 'text-center'],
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
                    'route' => route('admin.project.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.project.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.project.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.project.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function imageUpload($image, $folder)
    {
        $imageName = Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

        if (!Storage::disk('public')->exists($folder)) {
            Storage::disk('public')->makeDirectory($folder);
        }

        $resizedImage = Image::make($image)->resize(1200, 700)->encode();

        Storage::disk('public')->put($folder . '/' . $imageName, $resizedImage);

        return $folder . '/' . $imageName;
    }

    public function create()
    {
        return view('admins.project.create');
    }

    public function store(ProjectRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'project');


            // dd($data);
            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'project', $request->content ?? '', 'blog')) {
                $message = 'Projects Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'project', $message);
                $url = route('admin.project.create');
                // $url = (auth('admin')->user()->can('blog-List')) ? route('admin.blog.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur. Please Try Again.";
            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        return view('admins.project.edit', compact('dataInfo'));
    }

    public function update(ProjectRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            // dd($data);
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'images/project');


            $dataInfo = $this->repository->update($data, request()->id);
            // dd($dataInfo);
            $deletePreContent = $this->deleteDescription($dataInfo->id, 'projects', 'project');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'projects', $request->content ?? '', 'blog')) {
                $message = 'Project Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'projects', $message);
                $url = route('admin.project.index');
                // $url = (auth('admin')->user()->can('blog-List')) ? route('admin.blog.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update project.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'update', substr($err, 0, 1000));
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
                $message = 'Projects Deleted Successfully';
                $this->storeAdminWorkLog($id, 'blogs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete blog.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'destroy', substr($err, 0, 1000));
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
                $message = 'project ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'project', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " project.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'BlogController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
}

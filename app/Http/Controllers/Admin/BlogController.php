<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Traits\SystemTrait;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\DB;

use Illuminate\Contracts\View\View;
use App\Repositories\BlogRepository;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controller as BaseController;

class BlogController extends BaseController
{
    use SystemTrait;
    protected $repository;
    public function __construct(BlogRepository $repository)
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
                    'route' => route('admin.blog.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.blog.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.blog.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.blog.index', compact('datas', 'dataFields', 'tableHeaders'));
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
        return view('admins.blog.create');
    }

    public function store(BlogRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image']     = $this->imageUpload($request->file('image'), 'blogs');


            // dd($data);
            $dataInfo = $this->repository->create($data);

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'blogs', $request->content ?? '', 'blog')) {
                $message = 'Blog Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = route('admin.blog.create');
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

        return view('admins.blog.edit', compact('dataInfo'));
    }

    public function update(BlogRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            // dd($data);
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'images/blogs');


            $dataInfo = $this->repository->update($data, request()->id);
            // dd($dataInfo);
            $deletePreContent = $this->deleteDescription($dataInfo->id, 'blogs', 'blog');

            if ($dataInfo && $this->storeDescription($dataInfo->id, 'blogs', $request->content ?? '', 'blog')) {
                $message = 'Blog Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = route('admin.blog.index');
                // $url = (auth('admin')->user()->can('blog-List')) ? route('admin.blog.index') : null;

                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update blog.";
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
                $message = 'blog Deleted Successfully';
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
                $message = 'blog ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'blogs', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " blog.";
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

<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use App\Repositories\CategoryRepository;
use App\Http\Requests\CategoryRequest;
use Illuminate\Http\JsonResponse;
use App\Traits\SystemTrait;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CategoryController extends BaseController
{
    use SystemTrait;

    protected $repository;

    public function __construct(CategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    function indexMain(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Main Category Name', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $categories = $this->repository->mainCategory();

        $query = $this->repository->mainActiveList();

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.main.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.main.index', compact('datas', 'dataFields', 'tableHeaders', 'categories'));
    }

    function indexSub(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Sub Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $mainCategories = $this->repository->mainCategory();
        $subCategories = $this->repository->subActiveList();

        $query = $this->repository->subActiveList()->with('parent');

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('parent_id'))
            $query->where('parent_id', request()->parent_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.sub.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.sub.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'));
    }

    function indexChild(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $mainCategories = $this->repository->mainCategory();

        $query = $this->repository->childActiveList()->with('parent');

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('parent_id'))
            $query->where('parent_id', request()->parent_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.child.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.child.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories'));
    }

    function indexTest(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Child Category Name', 'Parent Category', 'Category Type', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'image', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            ['fieldName' => 'parent', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'type', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $mainCategories = $this->repository->mainCategory();
        $subCategories = $this->repository->subCategories();

        $query = $this->repository->testActiveList()
            ->with([
                'parent' => function ($q) {
                    $q->with('parent');
                }
            ]);


        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('parent_id'))
            $query->where('parent_id', request()->parent_id);

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.category.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.category.test.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon' => 'edit-2',
                    'text' => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.category.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.category.test.index', compact('datas', 'dataFields', 'tableHeaders', 'mainCategories', 'subCategories'));
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'category');

            // dd($data);
            $dataInfo = $this->repository->create($data);

            if ($dataInfo) {
                $message = 'Category Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'categories', $message);

                if ($request->type === 'Main') {
                    $url = route('admin.category.main.create');
                } elseif ($request->type === 'Sub') {
                    $url = route('admin.category.sub.create');
                } elseif ($request->type === 'Child') {
                    $url = route('admin.category.child.create');
                } elseif ($request->type === 'Test') {
                    $url = route('admin.category.test.create');
                } else {
                    $url = url()->previous(); // fallback
                }
                // $url = (auth('admin')->user()->can('Category-List')) ? route('admin.category.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }


    public function createMain()
    {

        return view('admins.category.main.create');
    }

    public function createSub()
    {
        $mainCategories = $this->repository->mainCategories();
        // dd($mainCategories);
        return view('admins.category.sub.create', compact('mainCategories'));
    }

    public function createChild()
    {
        $mainCategories = $this->repository->mainCategories();
        $subCategories  = $this->repository->subCategories();
        return view('admins.category.child.create', compact('mainCategories', 'subCategories'));
    }
    public function createTest()
    {
        $mainCategories = $this->repository->mainCategories();
        $subCategories  = $this->repository->subCategories();
        $childCategories  = $this->repository->childCategories();
        return view('admins.category.test.create', compact('mainCategories', 'subCategories', 'childCategories'));
    }

    public function editMain(): View
    {
        $mainCategories = $this->repository->mainActiveList();
        $subCategories = $this->repository->subActiveList();
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.category.main.edit', compact('mainCategories', 'dataInfo', 'subCategories'));
    }
    public function editSub(): View
    {
        $mainCategories = $this->repository->mainCategories();
        $dataInfo = $this->repository->find(request()->id);
        return view('admins.category.sub.edit', compact('mainCategories', 'dataInfo'));
    }

    public function editChilde(): View
    {
        $dataInfo = $this->repository->find(request()->id);
        $parentSubCategory = $this->repository->find($dataInfo->parent_id);

        $mainCategoryId = null;
        if ($parentSubCategory) {
            $mainCategoryId = $parentSubCategory->parent_id;
        }

        $mainCategories = $this->repository->mainCategories();

        return view('admins.category.child.edit', compact('mainCategories', 'dataInfo', 'mainCategoryId'));
    }

    public function editTest(): View
    {
        $dataInfo = $this->repository->find(request()->id);

        // dataInfo হলো Test Category (child)
        $childCategoryId = $dataInfo->id;
        $subCategoryId   = $dataInfo->parent_id;
        $mainCategoryId  = null;

        if ($subCategoryId) {
            $parentSubCategory = $this->repository->find($subCategoryId);
            if ($parentSubCategory) {
                $mainCategoryId = $parentSubCategory->parent_id;
            }
        }

        $mainCategories = $this->repository->mainCategories();

        return view('admins.category.test.edit', compact(
            'mainCategories',
            'dataInfo',
            'mainCategoryId',
            'subCategoryId',
            'childCategoryId'
        ));
    }



    public function update(CategoryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            // dd($data);
            if ($request->hasFile('image'))
                $data['image'] = $this->imageUpload($request->file('image'), 'category');

            $data['updated_at'] = currentTimeStamp();

            $dataInfo = $this->repository->update($data, request()->id);
            if ($dataInfo) {
                $message = 'Category Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'categories', $message);
                if ($request->type === 'Main') {
                    $url = route('admin.category.main.create');
                } elseif ($request->type === 'Sub') {
                    $url = route('admin.category.sub.create');
                } elseif ($request->type === 'Child') {
                    $url = route('admin.category.child.create');
                } else {
                    $url = url()->previous(); // fallback
                }
                // $url = (auth('admin')->user()->can('Category-List')) ? route('admin.category.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'update', substr($err, 0, 1000));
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
                $message = 'Category Deleted Successfully';
                $this->storeAdminWorkLog($id, 'categories', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Category ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Categorys', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Category.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'CategoryController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }
    function loadChildCategory(): JsonResponse
    {

        $dataList = $this->repository->getChildCategories(request()->dataId);
        return response()->json($dataList);
    }

    public function getSubCategories(Request $request)
    {
        $parentId = $request->parent_id;

        $subCategories = $this->repository->getSubCategoriesByParentId($parentId);

        return response()->json($subCategories);
    }

    public function getTestCategories(Request $request)
    {
        $parentId = $request->parent_id;

        $testCategories = $this->repository->getTestCategoriesByParentId($parentId);

        return response()->json($testCategories);
    }
}

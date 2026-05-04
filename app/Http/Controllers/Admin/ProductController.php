<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Illuminate\View\View;
use App\Traits\SystemTrait;
use App\Models\ItemAttribute;
use App\Models\ProductAttribute;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Repositories\ItemRepository;
use App\Repositories\UnitRepository;
use App\Http\Requests\ProductRequest;
use App\Repositories\BrandRepository;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use App\Http\Requests\ProductUpdateRequest;
use App\Repositories\ProductRatingRepository;
use App\Repositories\ProductAttributesRepository;
use Illuminate\Routing\Controller as BaseController;

class ProductController extends BaseController
{
    use SystemTrait;

    protected $repository, $itemRepository, $productService,
         $brandRepository, $unitRepository,
        $categoryRepository, $productAttributesRepository,
         $productRatingRepository;
    public function __construct(
        ProductRepository $repository,
        BrandRepository $brandRepository,
        CategoryRepository $categoryRepository,
        UnitRepository $unitRepository,
        ItemRepository $itemRepository,
        ProductAttributesRepository $productAttributesRepository,
        ProductRatingRepository $productRatingRepository,
        ProductService $productService
    ) {
        $this->repository = $repository;
        $this->brandRepository = $brandRepository;
        $this->categoryRepository = $categoryRepository;
        $this->unitRepository = $unitRepository;
        $this->itemRepository = $itemRepository;
        $this->productAttributesRepository = $productAttributesRepository;
        $this->productRatingRepository = $productRatingRepository;
        $this->productService = $productService;
    }

    function index(): View
    {

        $tableHeaders = ['Sl/No', 'Image', 'Product Name', 'Category', 'Sub Category', 'Child Category', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'thumbnail', 'class' => 'text-center', 'isImage' => true, 'height' => 30, 'width' => 30],
            ['fieldName' => 'name', 'class' => 'text-center'],
            // ['fieldName' => 'brand', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'category', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'subCategory', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],
            ['fieldName' => 'childCategory', 'class' => 'text-center', 'hasSubField' => true, 'subFieldName' => 'name'],

            ['fieldName' => 'status', 'class' => 'text-center'],
        ];


        $categories = $this->categoryRepository->mainActiveList();

        $brands = $this->brandRepository->activeList();

        $query = $this->repository->list();

        if (request()->filled('name'))
            $query->where('name', 'like', request()->name . '%');

        if (request()->filled('category_id'))
            $query->where('category_id', request()->category_id);

        if (request()->filled('sub_category_id'))
            $query->where('sub_category_id', request()->sub_category_id);

        if (request()->filled('child_category_id'))
            $query->where('child_category_id', request()->child_category_id);

        if (request()->filled('brand_id'))
            $query->where('brand_id', request()->brand_id);


        $datas = $query->paginate(40);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes   = [

                [
                    'route' => route('admin.product.status.change', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Inactive' : 'Active']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon'  => getStatusChangeIcon($data->status),
                    'text'  => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.product.edit', ['id' => $data->id]),
                    'class' => 'text-center text-light btn-dark',
                    'icon'  => 'edit-2',
                    'text'  => null,
                    'title' => 'Edit',
                ],
                [
                    'route' => route('admin.product.delete', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon'  => 'trash',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.products.index', compact('datas', 'dataFields', 'tableHeaders', 'categories', 'brands'));
    }

    public function create(): View
    {
        $brands     = $this->brandRepository->activeList();
        $categories = $this->categoryRepository->mainCategories();
        $subCategories = $this->categoryRepository->subCategories();
        $childCategories = $this->categoryRepository->childCategories();
        $units      = $this->unitRepository->activeList();
        $items      = $this->itemRepository->activeList();

        return view('admins.products.create', compact('items', 'brands', 'categories', 'units', 'subCategories', 'childCategories'));
    }
    public function store(ProductRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->validated();
            if ($request->hasFile('thumbnail')) {
                $data['thumbnail']      = $this->imageUpload($request->file('thumbnail'), 'product');
            }

            $dataInfo  = $this->repository->create($data);

            if ($request->hasFile('images')) {
                $this->__multiImageCreate($request->file('images'), 'product', $dataInfo->id);
            }


            if (!empty($request->attribute_id)) {
                foreach ($request->attribute_id as $key => $attribute_id) {
                    $this->productAttributesRepository->create(['product_id' => $dataInfo->id, 'attribute_id' => $attribute_id, 'attribute_value' => $request->attribute_value[$key]]);
                }
            }

            $descriptionFlag = (request()->filled('description')) ? $this->storeDescription($dataInfo->id, 'products', request()->description, 'description') : true;
            $featureFlag = (request()->filled('features')) ? $this->storeDescription($dataInfo->id, 'products', request()->features, 'features') : true;
            $specificationFlag = (request()->filled('specifications')) ? $this->storeDescription($dataInfo->id, 'products', request()->specifications, 'specifications') : true;
            $includeFlag = (request()->filled('includes')) ? $this->storeDescription($dataInfo->id, 'products', request()->includes, 'includes') : true;
            $accessoriesFlag = (request()->filled('accessories')) ? $this->storeDescription($dataInfo->id, 'products', request()->accessories, 'accessories') : true;



            if ($dataInfo && $descriptionFlag && $featureFlag && $specificationFlag && $includeFlag && $accessoriesFlag) {
                $message = 'Product Created Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'products', $message);
                $url = (auth('admin')->user()->can('Products-List')) ? route('admin.products.index') : url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Create Products.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductsController', 'store', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";

            $url = url()->previous();
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function edit(): View
    {
        $brands     = $this->brandRepository->activeList();
        $categories = $this->categoryRepository->mainCategories();
        $subCategories = $this->categoryRepository->subCategories();
        $childCategories = $this->categoryRepository->childCategories();
        $units      = $this->unitRepository->activeList();
        $items      = $this->itemRepository->activeList();

        $dataInfo = $this->repository->find(request()->id);
        $itemAttributes = ItemAttribute::with(['productAttribute' => function ($q) use ($dataInfo) {
            $q->where('product_id', $dataInfo->id);
        }])->where('item_id', $dataInfo->item_id)->get();

        return view('admins.products.edit', compact('dataInfo', 'items', 'brands', 'units', 'categories', 'subCategories', 'childCategories', 'itemAttributes'));
    }

    public function update(ProductUpdateRequest $request)
    {
        // dd($request->validated());
        DB::beginTransaction();
        try {
            $data = $request->validated();

            if ($request->hasFile('thumbnailNew')) {
                // $this->deleteImage('product',  $request->thumbnail);
                $data['thumbnail'] = $this->imageUpload($request->file('thumbnailNew'), 'product');
            }

            if ($request->hasFile('images')) {
                $this->__multiImageUpload($request->file('images'), 'product', request()->id);
            }

            $dataInfo = $this->repository->update($data, request()->id);
            // dd($dataInfo);

            if (!empty($request->attribute_id)) {
                ProductAttribute::where('product_id', $dataInfo->id)->delete();

                foreach ($request->attribute_id as $key => $attribute_id) {
                    $this->productAttributesRepository->create(['product_id' => $dataInfo->id, 'attribute_id' => $attribute_id, 'attribute_value' => $request->attribute_value[$key]]);
                }
            }

            if (request()->filled('description')) {
                $this->deleteDescription($dataInfo->id, 'products', 'description');
                $descriptionFlag = $this->storeDescription($dataInfo->id, 'products', request()->description, 'description');
            } else {
                $descriptionFlag = true;
            }

            if (request()->filled('features')) {
                $this->deleteDescription($dataInfo->id, 'products', 'features');
                $featureFlag = $this->storeDescription($dataInfo->id, 'products', request()->features, 'features');
            } else {
                $featureFlag = true;
            }

            if (request()->filled('specifications')) {
                $this->deleteDescription($dataInfo->id, 'products', 'specifications');
                $specificationFlag = $this->storeDescription($dataInfo->id, 'products', request()->specifications, 'specifications');
            } else {
                $specificationFlag = true;
            }

            if (request()->filled('includes')) {
                $this->deleteDescription($dataInfo->id, 'products', 'includes');
                $includeFlag = $this->storeDescription($dataInfo->id, 'products', request()->includes, 'includes');
            } else {
                $includeFlag = true;
            }

            if (request()->filled('accessories')) {
                $this->deleteDescription($dataInfo->id, 'products', 'accessories');
                $accessoriesFlag = $this->storeDescription($dataInfo->id, 'products', request()->accessories, 'accessories');
            } else {
                $accessoriesFlag = true;
            }

            if ($dataInfo && $descriptionFlag && $featureFlag && $specificationFlag && $includeFlag && $accessoriesFlag) {
                $message = 'Product Updated Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'products', $message);
                $url = route('admin.product.index');
                // $url = (auth('admin')->user()->can('Products-List')) ? route('admin.product.index') : null;
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Update Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'update', substr($err, 0, 1000));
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
                $message = 'Product Deleted Successfully';
                $this->storeAdminWorkLog($id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'destroy', substr($err, 0, 1000));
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
                $message = 'Product ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Product.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'changeStatus', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }



    // product review function
    public function reviewList()
    {

        $tableHeaders = ['Sl/No', 'Customer Name', 'Product Name', 'Rating', 'Review', 'Status', 'Action'];

        $dataFields = [
            ['fieldName' => 'customer_name', 'class' => 'text-center'],
            ['fieldName' => 'product_name', 'class' => 'text-center'],
            ['fieldName' => 'rating', 'class' => 'text-center'],
            ['fieldName' => 'review', 'class' => 'text-center'],
            ['fieldName' => 'status', 'class' => 'text-center'],
        ];

        $query = $this->productRatingRepository->list();


        if (request()->filled('review'))
            $query->whereLike('review', request()->review . '%');

        $datas = $query->paginate(20);

        $formatedDatas = $datas->map(function ($data) {
            $data->hasRoute = true;
            $data->routes = [
                [
                    'route' => route('admin.product.status.change.review', ['id' => $data->id, 'status' => ($data->status == 'Active') ? 'Active' : 'Inactive']),
                    'class' => getStatusChangeBtn($data->status) . ' btn- status_change',
                    'icon' => getStatusChangeIcon($data->status),
                    'text' => null,
                    'title' => 'Status Change',
                ],
                [
                    'route' => route('admin.product.destroyReview', ['id' => $data->id]),
                    'class' => 'btn-danger text-center text-light delete',
                    'icon' => 'trash-2',
                    'title' => null,
                ],
            ];
            return $data;
        });

        $datas = regeneratePagination($formatedDatas, $datas->total(), $datas->perPage(), $datas->currentPage());

        return view('admins.review.index', compact('datas', 'dataFields', 'tableHeaders'));
    }

    public function reviewStatusChange()
    {
        DB::beginTransaction();
        try {
            $dataInfo = $this->productRatingRepository->changeStatus(request());

            if ($dataInfo->wasChanged()) {
                $message = 'Product Review ' . request()->status . ' Successfully';
                $this->storeAdminWorkLog($dataInfo->id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To " . request()->status . " Product Review.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'reviewStatusChange', substr($err, 0, 1000));
            DB::commit();
            $message = "Server Errors Occur.Please Try Again.";
            $url = null;
            return response()->json($this->errorResponse($message, $url, null), 200);
        }
    }

    public function destroyReview($id)
    {
        DB::beginTransaction();
        try {
            if ($this->productRatingRepository->delete($id)) {
                $message = 'Product Review Deleted & Deactivated Successfully';
                $this->storeAdminWorkLog($id, 'Products', $message);
                $url = url()->previous();
                DB::commit();
                return response()->json($this->successResponse($message, $url, null), 200);
            } else {
                DB::rollBack();
                $message = "Failed To Delete Product Review.";
                return response()->json($this->warningResponse($message, null, null), 200);
            }
        } catch (Exception $err) {
            DB::rollBack();
            $this->storeSystemError('Admin', 'ProductController', 'destroyReview', substr($err->getMessage(), 0, 1000));
            $message = "Server Errors Occur. Please Try Again.";
            return response()->json($this->errorResponse($message, null, null), 200);
        }
    }
}

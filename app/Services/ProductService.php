<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Brand;
use App\Models\Product;
use App\Models\ProductImage;

class ProductService
{
    protected $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }


    public function getAllActiveProducts()
    {
        $products = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->get();
        return $this->productMap($products);
    }

    public function mostViewProducts()
    {
        $products = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->orderBy('total_view', 'desc')
            ->get()
            ->take(6);

        return $this->productMap($products);
    }

    public function randomProducts()
    {
        $products = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->inRandomOrder()
            ->get()
            ->take(12);

        return $this->productMap($products);
    }

    // public function latestProduct()
    // {
    //     $products = $this->model->with(['rating'])
    //         ->where('status', 'Active')
    //         ->where('is_special', '!=', 1)
    //         ->orderBy('product_id', 'desc')
    //         ->get()
    //         ->take(12);

    //     return $this->productMap($products);
    // }

    public function latestProduct()
    {
        $brands = Brand::where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
        $products = collect();

        foreach ($brands as $brand) {
            $product = $this->model->with(['rating'])
                ->where('brand_id', $brand->id)
                ->where('status', 'Active')
                ->where('is_special', '!=', 1)
                ->where(function ($q) {
                    $q->whereNull('sell_rate')->orWhere('sell_rate', 0);
                })
                ->orderBy('id', 'desc')
                ->first();

            if ($product) {
                $products->push($product);
            }
        }

        return $this->productMap($products->take(30));
    }

    private function productMap($products)
    {
        $currentDateTime = strtotime(Carbon::now());

        $datas = $products->map(function ($data, $currentDateTime) {
            if ($data->has_discount)
                $data->hasDiscount = (strtotime($data->discount_start_at) <= $currentDateTime && strtotime($data->discount_end_at) < $currentDateTime);
            else
                $data->hasDiscount = false;

            return $data;
        });

        return $datas;
    }
    public function getProductDetails($slug)
    {
        return $this->model
            ->with([
                'productRatting',
                'descriptions',
                'features',
                'specifications',
                'includes',
                'accessories',
                'productImage' => function ($query) {
                    $query->active();
                }
            ])
            ->where('status', 'Active')
            ->where('slug', $slug)
            ->firstOrFail();
    }

    public function getProductImages($productId)
    {
        return ProductImage::where('product_id', $productId)
            ->where('status', 'Active')
            ->whereNull('deleted_at')
            ->get();
    }
    public function relatedProductsByProdyct($productInfo)
    {
        return $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('category_id', $productInfo->category_id)
            ->get()
            ->take(6);
    }

    public function productsByBrand($brandInfo)
    {
        return $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('brand_id', $brandInfo->id ?? null)
            ->paginate(36);
    }

    public function productsByCategory($categoryInfo)
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active');

        if ($categoryInfo->type == 'Main')
            $query->where('category_id', $categoryInfo->id);

        if ($categoryInfo->type == 'Sub')
            $query->where('sub_category_id', $categoryInfo->id);

        if ($categoryInfo->type == 'Child')
            $query->where('child_category_id', $categoryInfo->id);

        return $query->paginate(36);
    }


    public function searchProduct($searchText)
    {
        $query = $this->model->with(['rating'])->where('status', 'Active');

        $query->where(function ($subQuery) use ($searchText) {
            $subQuery->where('product_name', 'like', '%' . $searchText . '%')
                ->orWhere('meta_title', 'like', '%' . $searchText . '%')
                ->orWhere('meta_key', 'like', '%' . $searchText . '%')
                ->orWhere('meta_description', 'like', '%' . $searchText . '%');
        });

        $dataList = $query->paginate(36);

        return $dataList;
    }
    public function popularProducts()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->orderBy('total_view', 'desc');

        $dataList = $query->paginate(36);

        return $dataList;
    }

    public function recentSoldItems()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->inRandomorder();

        $dataList = $query->paginate(36);

        return $dataList;
    }

    public function specialProducts()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('is_special', 1)
            ->inRandomOrder();

        $dataList = $query->paginate(36);

        return $dataList;
    }
    public function offersProducts()
    {
        $query = $this->model->with(['rating'])
            ->where('status', 'Active')
            ->where('has_discount', 1)
            ->inRandomOrder();

        $dataList = $query->paginate(36);

        return $dataList;
    }
}

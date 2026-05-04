<?php

namespace App\Repositories;

use App\Interfaces\CategoryInterface;
use App\Models\Category;

class CategoryRepository implements CategoryInterface
{
    protected $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    public function list()
    {
        return $this->model->whereNull('deleted_at');
    }

    public function all()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(array $data, $id)
    {
        $dataInfo = $this->model->findOrFail($id);

        $dataInfo->update($data);

        return $dataInfo;
    }

    public function delete($id)
    {
        $dataInfo = $this->model->find($id);

        if (!empty($dataInfo)) {

            $dataInfo->deleted_at = date('Y-m-d H:i:s');

            $dataInfo->status = 'Deleted';

            return ($dataInfo->save());
        }
        return false;
    }

    public function changeStatus($request)
    {
        $dataInfo = $this->model->findOrFail($request->id);

        $dataInfo->update($request->all());

        return $dataInfo;
    }

    public function mainCategory()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->whereNull('parent_id')
            ->orderBy('sorting', 'asc')
            ->get();
    }


    public function mainActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function mainCategories()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Main')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function subActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc');
    }
    public function subCategories()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get()
        ;
    }

    public function childActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Child')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function childCategories()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Child')
            ->where('status', 'Active')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function testActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Test')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc');
    }
    public function testCategories()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('type', 'Test')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }

    public function allActiveList()
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function getChildCategories($parentId)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('parent_id', $parentId)
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function findBySlug($slug)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();
    }
    public function findBySlugWithChilds($slug)
    {
        return $this->model
            ->with(['childs' => function ($q) {
                $q->whereNull('deleted_at')
                    ->where('status', 'Active');
            }, 'parent' => function ($q) {
                $q->whereNull('deleted_at')
                    ->where('status', 'Active');
            }])
            ->whereNull('deleted_at')
            ->where('slug', $slug)
            ->where('status', 'Active')
            ->firstOrFail();
    }


    public function getSubCategoriesByParentId($parentId)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('parent_id', $parentId)
            ->where('type', 'Sub')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
    public function getTestCategoriesByParentId($parentId)
    {
        return $this->model
            ->whereNull('deleted_at')
            ->where('parent_id', $parentId)
            ->where('type', 'Test')
            ->where('status', 'Active')
            ->orderBy('sorting', 'asc')
            ->get();
    }
}

<?php

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function getCategoryById($id = 0)
    {
        return Category::select('id', 'parent_id', 'name', 'slug')
            ->where(['status' => 2, 'id' => $id])
            ->orderbyDesc('name')
            ->first();
    }

    public function getCategoryBySlug($slug = null)
    {
        return Category::select('id', 'parent_id', 'name', 'slug')
            ->where(['status' => 2, 'slug' => $slug])
            ->orderbyDesc('created_at')
            ->first();
    }

    public function getCategoryParent()
    {
        return Category::select('id', 'image', 'parent_id', 'name', 'slug')
            ->where(['status' => 2, 'parent_id' => 0])
            ->orderbyDesc('created_at')
            ->get();
    }
}
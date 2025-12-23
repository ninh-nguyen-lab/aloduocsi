<?php

namespace App\Services;

use App\Models\Blog;

class BlogService
{
    const LIMIT = 10;
    protected $categoryService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
    }

    public function get($page = null, $limit = 5, $offset = 10)
    {
        $categories = Blog::select('id', 'image', 'headline', 'description', 'slug', 'c_id', 'status', 'created_at')
            ->orderbyDesc('created_at')
            ->where(['status' => 2])
            ->when($page != null, function ($query) use ($page, $offset) {
                $query->offset($page * $offset);
            })->paginate($limit);

        return $categories;
    }

    public function getDetailById($id)
    {
        return Blog::where(['id' => $id, 'status' => 2])->with('category')->first();
    }

    public function getBlogByCategory($list_id, $limit = 8)
    {
        return Blog::select('id', 'image', 'headline', 'description', 'slug', 'c_id', 'status', 'created_at')
            ->whereIn('c_id', $list_id)
            ->where(['status' => 2])
            ->orderbyDesc('created_at')
            ->paginate($limit);
    }

    public function getFeaturedBlog()
    {
        return Blog::select('id', 'image', 'headline', 'description', 'slug', 'c_id', 'status', 'created_at')
            ->where(['outstanding' => 2, 'status' => 2])->orderbyDesc('created_at')->get();
    }
}
<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    protected $categoryService;
    protected $blogService;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->blogService = new BlogService();
    }

    public function index(Request $request)
    {
        $categories = $this->categoryService->getCategoryParent();
        $blogSlide = $this->blogService->get(0, 2);
        $featuredBlog = $this->blogService->getFeaturedBlog();
        $blogs = $this->blogService->get(1, 9, 2);

        return view('pages.blog', [
            'categories' => $categories,
            'blogSlide' => $blogSlide,
            'blogs' => $blogs,
            'featuredBlog' => $featuredBlog
        ]);
    }

    public function blogDetail(Request $request, $id = null, $slug = '')
    {
        $blog = $this->blogService->getDetailById($id);
        $category = $blog->category;
        $relateBlog = $this->blogService->getBlogByCategory([$blog->c_id], 3);
        $featuredBlog = $this->blogService->getFeaturedBlog();

        return view('pages.blog-detail', [
            'category' => $category,
            'title' => $blog->name,
            'blog' => $blog,
            'relateBlog' => $relateBlog,
            'featuredBlog' => $featuredBlog
        ]);
    }

    public function blogList(Request $request, $parent_slug = null, $slug = null)
    {
        if(!$slug) {
            $slug = $parent_slug;
        }
        $category = $this->categoryService->getCategoryBySlug($slug);
        $list_id = $this->getListCategoryId($category);
        $categories = $this->categoryService->getCategoryParent();
        $blogs = $this->blogService->getBlogByCategory($list_id, 9);

        return view('pages.blog-list', [
            'categories' => $categories,
            'category' => $category,
            'blogs' => $blogs
        ]);
    }

    public function getListCategoryId($category)
    {
        $list_id = null;
        if($category->children->count() > 0) {
            $category_children = $category->children->toArray();
            $list_id = array_column($category_children, 'id');
            array_push($list_id, $category->id);
        } else {
            $list_id[] = $category['id'];
        }
        
        return $list_id;
    }
}

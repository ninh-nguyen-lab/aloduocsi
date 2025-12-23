<?php

namespace App\Http\Controllers;

use App\Services\MenuService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;
    protected $menuService;

    public function __construct()
    {
        $this->productService = new ProductService();
        $this->menuService = new MenuService();
    }

    public function index(Request $request, $category_parent = '', $id = null, $slug = '')
    {
        $product = $this->productService->showDetailById($id);
        $menu = $this->menuService->getMenuBySlug($product->m_slug);
        $productRelate = $this->productService->getProductByCategory($request, [$product->m_id], 10);

        return view('pages.product-detail', [
            'menu' => $menu,
            'head' => ['title' => $product->name, 'description' => $product->description],
            'product' => $product,
            'productRelate' => $productRelate
        ]);
    }
}

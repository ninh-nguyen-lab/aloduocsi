<?php

namespace App\Http\Controllers;

use App\Services\MenuService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected $productService;
    protected $menuService;

    public function __construct()
    {
        $this->productService = new ProductService();
        $this->menuService = new MenuService();
    }

    public function index(Request $request, $slug_parent = '', $slug = '')
    {
        $menu = $this->menuService->getMenuBySlug($slug);
        $list_id = $this->getListMenuId($menu, 'category');

        $hot_products = $this->productService->getProductByCategory($request, $list_id);
        $products = $this->productService->getProductByCategory($request, $list_id, 8);

        $total = $this->productService->getCountAllByCategory($request, $list_id);

        return view('pages.category', [
            'menu' => $menu,
            'hot_products'  => $hot_products,
            'products' => $products,
            'total' => $total - 8
        ]);
    }

    public function categoryMain(Request $request, $slug = '')
    {
        $menu = $this->menuService->getMenuBySlug($slug);
        $list_id = $this->getListMenuId($menu);

        $hot_products = $this->productService->getProductByCategory($request, $list_id);
        $products = $this->productService->getProductByCategory($request, $list_id, 8);

        $total = $this->productService->getCountAllByCategory($request, $list_id);

        return view('pages.category-list', [
            'menu' => $menu,
            'hot_products'  => $hot_products,
            'products' => $products,
            'total' => $total - 8
        ]);
    }

    public function loadProduct(Request $request)
    {
        $slug = $request->input('menu_slug');
        $menu = $this->menuService->getMenuBySlug($slug);
        $list_id = $this->getListMenuId($menu);

        $page = (int)$request->input('page', 0);
        $result = $this->productService->getProductByCategory($request, $list_id, 8, $page);
        $total = $this->productService->getCountAllByCategory($request, $list_id);

        if (count($result) > 0) {
            $html = view('widgets.product-list', ['menu' => $menu, 'products' => $result])->render();

            return response()->json(['html' => $html, 'total' => $total - ($page * 8) - 8]);
        }

        return response()->json(['html' => '']);
    }

    public function getListMenuId($menu, $child = null)
    {
        $list_id = null;

        if($menu->children->count() > 0) {
            $menu_children = $menu->children->toArray();
            $list_id = array_column($menu_children, 'id');
            if(isset($child)) {
                array_push($list_id, $menu->id);
            } else {
                foreach($menu->children as $item) {
                    $item_children = $item->children->toArray();
                    $list_id_item = array_column($item_children, 'id');
                    $list_id = array_merge($list_id, $list_id_item);
                }
            }
        } else {
            $list_id[] = $menu['id'];
        }
        
        return $list_id;
    }
}

<?php

namespace App\Services;

use App\Models\Medicine;
use App\Models\Product;
use App\Models\Substance;

class ProductService
{
    const LIMIT = 8;

    // used in Category controller
    public function getCountAllByCategory($request = null, $list_id)
    {
        parse_str($request->getQueryString(), $params);
        if(empty($params)) {
            $params = $request->input('params');
        }
        return Product::where(['status' => 2])->whereIn('m_id', $list_id)
            ->when($params != null, function ($query) use ($params) {
                $min_price = 0;
                $max_price = 1000000000;
                foreach($params as $key => $param) {
                    if ($key == "from") {
                        $min_price = $param;
                    } elseif ($key == "to") {
                        $max_price = $param;
                    } else {
                        $query->orderBy($key, $param);
                    }
                }
                $query->whereBetween('price', [$min_price, $max_price]);
            })->count();
    }

    public function getAll()
    {
        return Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug', 'm_id', 'pk_id')
            ->where(['status' => 2])
            ->orderbyDesc('created_at')->get();
    }

    public function getProductByCategory($request = null, $list_id, $limit = 8, $page = null)
    {
        parse_str($request->getQueryString(), $params);
        if(empty($params)) {
            $params = $request->input('params');
        }

        return Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug', 'm_id', 'pk_id')
        ->whereIn('m_id', $list_id)
        ->where(['status' => 2])
        ->when($params != null, function ($query) use ($params) {
            $min_price = 0;
            $max_price = 1000000000;
            foreach($params as $key => $param) {
                if ($key == "from") {
                    $min_price = $param;
                } elseif ($key == "to") {
                    $max_price = $param;
                } else {
                    $query->orderBy($key, $param);
                }
            }
            $query->whereBetween('price', [$min_price, $max_price]);
        })
        ->when($page != null, function ($query) use ($page) {
            $query->offset($page * self::LIMIT);
        })
        ->orderbyDesc('created_at')
        ->limit($limit)
        ->get();
    }

    // used in Main controller
    public function getProduct($menus, $limit)
    {
        $products = Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug', 'm_id', 'pk_id')
            ->where(['status' => 2])
            ->whereIn('m_id', $menus)
            ->orderbyDesc('created_at')
            ->limit($limit)->get();

        return $products;
    }

    public function getSubstance($limit)
    {
        $products = Substance::select('id', 'name', 'headline', 'slug')
            ->where(['status' => 2])
            ->orderbyDesc('created_at')
            ->limit($limit)->get();

        return $products;
    }

    public function getMedicine($limit)
    {
        $products = Medicine::select('id', 'name', 'sub_title', 'slug')
            ->where(['status' => 2])
            ->orderbyDesc('created_at')
            ->limit($limit)->get();

        return $products;
    }

    public function getProductByParentId($parent_id = 0, $limit = 5)
    {
        $menuService = new MenuService();
        $menus = $menuService->getMenuChild($parent_id);
        $menus = array_column($menus->all(), 'id');

        return self::getProduct($menus, $limit);
    }

    public function getDrugByParentId($parent_id = 0, $limit = 3)
    {
        if($parent_id == 41) {
            $menuService = new MenuService();
            $menus = $menuService->getMenuDrugChild($parent_id);
            $menus = array_column($menus->all(), 'id');
    
            return self::getProduct($menus, $limit);
        } elseif($parent_id == 42) {
            return self::getSubstance($limit);
        } elseif($parent_id == 43) {
            return self::getMedicine($limit);
        }
        return null;
    }

    // used in Product controller
    public function showDetailById($id)
    {
        return Product::where(['id' => $id, 'status' => 2])->with('menu')->first();
    }

    public function more($id, $menu_id = 0)
    {
        return Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug')
            ->where(['status' => 2, 'm_id' => $menu_id])
            ->where('id', '!=', $id)
            ->orderByDesc('id')
            ->limit(8)
            ->get();
    }
}
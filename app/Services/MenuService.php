<?php

namespace App\Services;

use App\Models\Menu;

class MenuService
{
    public function getMenuById($id)
    {
        return Menu::select('id', 'parent_id', 'name', 'image', 'slug')
            ->where(['id' => $id, 'status' => 2])->with('parent')->with('children')->first();
    }

    public function getMenuBySlug($slug)
    {
        return Menu::select('id', 'parent_id', 'name', 'image', 'slug')
            ->where(['slug' => $slug, 'status' => 2])->with('parent')->with('children')->first();
    }

    public function getMenuByParentId($parent_id = 0)
    {
        return Menu::select('id', 'parent_id', 'name', 'image', 'slug')
        ->where(['status' => 2, 'parent_id' => $parent_id])
        // ->orderbyDesc('created_at')
        ->get();
    }

    public function getMenuChild($parent_id = 0)
    {
        $menus = self::getMenuByParentId($parent_id);

        return $menus;
    }

    public function getMenuDrugChild($parent_id = 0)
    {
        $drug_menus = self::getMenuByParentId($parent_id);

        foreach($drug_menus as $key => $menu) {
            $menus = self::getMenuByParentId($menu["id"]);
            $drug_menus = $drug_menus->merge($menus);
        }

        return $drug_menus;
    }
}
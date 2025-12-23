<?php

namespace App\Helpers;

use App\Services\ProductService;

class Helper
{
    public static function dropdownMenu($menus, $parent_id = 0, $char = '', $id = 0)
    {
        $html = '';
        foreach ($menus as $key => $menu) {
            if ($menu->parent_id == $parent_id) {
                $selected = ($menu->id == $id) ? "selected" : "";
                $html .= '<option '. $selected .' value="' . $menu->id . '">' . $char . $menu->name . '</option>';

                unset($menus[$key]);

                if (self::isChild($menus, $menu->id)) {
                    $html .= self::dropdownMenu($menus, $menu->id, $char . ' |--- ', $id);
                }
            }
        }

        return $html;
    }

    public static function menu($menus, $model, $parent_id = 0, $char = '')
    {
        $html = '';

        foreach ($menus as $key => $menu) {
            if ($menu->parent_id == $parent_id) {
                $html .= '
                    <tr>
                        <td>'. $char . $menu->name .'</td>
                        <td><img onerror="this.src=\'/backend/images/no-image-available.png\';" src="'. $menu->image .'" alt="'. $menu->name .'" height="100px"></td>
                        <td style="width:100px;" class="text-center">
                            '. self::active($menu->outstanding, $menu->id, "outstanding") .'
                        </td>
                        <td style="width:105px;" class="text-center">
                            <a class="btn btn-primary btn-xs" href="/admin/editing/'. $model .'/'. $menu->id .'">
                                <i class="fa fa-edit"></i> Sửa
                            </a>
                        </td>
                        <td style="width:105px;" class="text-center">
                            <form method="POST" action="'.route("deleting.destroy", ["model" => $model, "id" => $menu->id]) .'">
                                <input type="hidden" name="_token" value="'. csrf_token() .'">
                                <input name="_method" type="hidden" value="DELETE">
                                <button type="submit" class="btn btn-xs btn-danger btn-flat show_confirm" data-toggle="tooltip" title="Delete">
                                <i class="fa fa-trash"></i> Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                ';
                unset($menus[$key]);

                $html .= self::menu($menus, $model, $menu->id, $char . ' |-- ');
            }
        }

        return $html;
    }

    public static function active($active = 1, $id = null, $status_field = "") : string
    {
        //<td style="width:100px;" class="text-center">'. self::active($menu->status, $menu->id) .'</td> // show in listing

        $status = ($active == 2) ? 'checked' : '';
        return '<input data-id="'. $id .'" data-field="'. $status_field .'" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="InActive" '.$status.'>';
    }

    public static function menus($menus, $parent_id = 0) : string
    {
        $html = '';

        foreach ($menus as $key => $menu) {
            if ($menu->parent_id == $parent_id) {
                $html .= '
                    <li class="lc__header-nav--item nav-hover">
                    <a href="/' . $menu->slug . '" 
                        class="p-y-10 link-icon f-w-500 txt-gray-800 fs-p-14 fs-p-lg-12">
                        ' . mb_strtoupper($menu->name, 'UTF-8') . ' <i class="fa fa-angle-down" aria-hidden="true"></i>
                    </a>
                    <div class="lc__dropdown-menu" style="z-index: 1059;">
                    <div class="row no-gutters">';

                    unset($menus[$key]);

                $html .= self::subMenu($menus, $menu->id, $menu->slug);

                $html .='</div>
                </div>
                </li>';
                $html .= self::menus($menus, $menu->id);

            }
        }

        return $html;
    }

    public static function subMenu($menus, $parent_id, $href_menu) {
        $sub_menus = [];
        $html1 = '
        <div class="col-3">
            <div class="sub-nav-left p-b-16">';
            foreach ($menus as $key => $menu) {
                if ($menu->parent_id == $parent_id) {
                    array_push($sub_menus, $menu);
                    $active = ($key == 0) ? "active" : "";
                    $main_menu = ($href_menu != "thuoc") ? '/' . $href_menu : "";
                    $html1 .='
                        <div class="sub-nav-item p-y-8 p-l-16 js-hover-tab  ' . $active . ' "
                            id="' . $menu->slug . '">
                            <a href="' . $main_menu . '/' . $menu->slug . '"
                                class="u-flex align-items-center">
                                <div class="sub-nav-picture m-r-8">
                                    <picture>
                                        <img alt="' . $menu->name . '" srcset="" class="loaded"
                                            src="' . $menu->image . '">
                                    </picture>
                                </div>
                                <div class="sub-nav-name fs-p-14">' . $menu->name . '</div>
                            </a>
                        </div>';
                                
                    unset($menus[$key]);
                }
            }
        $html1 .='</div>
        </div>
        <div class="col-9">';
        foreach ($sub_menus as $key => $sub_menu) {
            $html1 .='
            <div class="sub-nav-right" tab-index="' . $sub_menu->slug . '" style="">
                <div class="sub-nav-cate p-t-16 p-b-4 p-x-16">
                    <div class="row row-cols-4 flex-wrap sub-nav-cate--wrap">';
                    foreach ($menus as $key => $menu_item) {
                        if($menu_item->parent_id == $sub_menu->id) {
                            $html1 .='
                                <div class="col sub-nav-cate--item p-x-8">
                                    <a href="/' . $href_menu . '/' . $menu_item->slug . '"
                                        class="u-flex align-items-center bg-white txt-gray-800 circle p-y-4 p-l-4 p-r-16 box-full">
                                        <div class="sub-nav-cate--picture m-r-8">
                                            <picture>
                                                <img alt="' . $menu_item->name . '" srcset="" class="loaded"
                                                    src="' . $menu_item->image . '">
                                            </picture>
                                        </div>
                                        <div class="sub-nav-cate--name">
                                        ' . $menu_item->name . '
                                        </div>
                                    </a>
                                </div>
                            ';
                            // unset($menus[$key]);  
                        }
                    }
                    $html1 .='
                    </div>
                </div>';
            if($href_menu == 'thuoc') {
                $html1 .='
                <div class="sub-nav-drug box-t-2 p-x-16 p-t-12">
                    <div class="sub-nav-title">
                        <div class="u-flex justify-between align-items-center">
                            <div class="u-flex align-items-center fs-p-16 txt-gray-800 f-w-500">
                                <i class="'. (!empty($sub_menu->icon) ? $sub_menu->icon : "fa fa-fire") .' icon-circle-primary m-r-8"></i>
                                '. $sub_menu->name .' Thông Dụng
                            </div>
                            <a href="/' . $sub_menu->slug . '"
                                class="link p-t-2">Xem tất cả</a>
                        </div>
                    </div>
                    ' . self::drugList($sub_menu->id, $sub_menu->slug) . '
                </div>';
            } else {
                $html1 .='
                <div class="sub-nav-product box-t-2 p-x-16 p-t-12 p-b-16">
                    <div class="sub-nav-title m-b-12">
                        <div class="u-flex justify-between align-items-center">
                            <div class="u-flex align-items-center fs-p-16 txt-gray-800 f-w-500">
                                <i class="fa fa-fire icon-circle-primary bg-danger m-r-8"></i>
                                Bán chạy nhất
                            </div>
                            <a href="/' . $href_menu . '/' . $sub_menu->slug . '"
                                class="link p-t-2">Xem tất cả</a>
                        </div>
                    </div>
                    <div class="sub-nav-product--list">
                        <div class="row row-cols-5">
                        ' . self::productList($sub_menu->id, $href_menu) . '
                        </div>
                    </div>
                </div>';
            }
            $html1 .='</div>';     
        }
        $html1 .='</div>';
        
        return $html1;
    }

    public static function drugList($parent_id, $href_menu)
    {
        $productService = new ProductService();
        $drugs = $productService->getDrugByParentId($parent_id, 12);
        $html = '';
        if(!empty($drugs)) {
            foreach($drugs->chunk(3) as $object_key => $object_chunk) {
            $html .= '
            <div class="sub-nav-drug--list box-b-2">
                <div class="row no-gutters row-cols-3">';
                foreach ($object_chunk as $drug) {
                    $html .= '
                    <div class="col p-x-8">
                        <div class="sub-nav-drug--item">';
                            if($href_menu != "tra-cuu-thuoc") {
                                $html .= '
                                    <a href="/'. $href_menu .'/' . $drug["slug"] . '"
                                        class="fs-p-16 txt-primary">
                                        ' . $drug["name"] . '
                                    </a>';
                            } else {
                                $html .= '<a href="/'. $href_menu .'/' . $drug["id"] . '-' . $drug["slug"] . '.html"
                                    class="fs-p-16 txt-primary">
                                    ' . $drug["name"] . '
                                </a>';
                            }
                        $html .= '</div>
                    </div>';
                }
            $html .= '</div>
            </div>';
            }
        }
        return $html;
    }

    public static function productList($parent_id, $href_menu)
    {
        $productService = new ProductService();
        $products = $productService->getProductByParentId($parent_id);
        $html ='';
        if(!empty($products->all())) {
            foreach($products as $product) {
            $html .= '<div class="col p-x-8">
                <div class="sub-nav-product--item">
                    <a href="/'. $href_menu .'/' . $product->id . '-' . $product->slug . '.html">
                        <div class="sub-nav-product--picture m-b-12">
                            <picture>
                                <img alt="' . $product->name . '"
                                    class="loaded"
                                    src="' . $product->avatar . '">
                            </picture>
                        </div>
                        <div class="sub-nav-product--info">
                            <div
                                class="sub-nav-product--name fs-p-16 truncate2 txt-gray-700">
                                ' . $product->name . '
                            </div>
                            '. self::price($product->price, $product->price_sale, $product->pack->name) .'
                        </div>
                    </a>
                </div>
            </div>';
            }
        }
        return $html;
    }

    public static function isChild($menus, $id) : bool
    {
        foreach ($menus as $menu) {
            if ($menu->parent_id == $id) {
                return true;
            }
        }
        return false;
    }

    public static function price($price = 0, $priceSale = null, $pack = "")
    {
        $html = '';
        if ($priceSale != null && $priceSale != 0) {
            $html .= '<div class="product-price"><span
                    class="fs-p-18 txt-primary-700 f-w-500 fs-p-md-14" data-price="'. $price .'">'
                    . number_format($priceSale) .'đ</span> / '. $pack .'</div>
                    <strike class="fs-p-16 txt-gray fs-p-md-13 price_item__strike__00020412">'. number_format($price) .'đ</strike>
                    ';
        } elseif ($price != null && $price != 0) {
            $html .= '<div class="product-price"><span class="fs-p-18 txt-primary-700 f-w-500 fs-p-md-14" data-price="'. $price .'">'
                . number_format($price) .'đ</span> / '. $pack .'
                </div>';
        } else {
            $html .= '';
        }
        
        return $html;
    }
}
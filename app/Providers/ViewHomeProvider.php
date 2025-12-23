<?php

namespace App\Providers;

use App\Services\CartService;
use App\Services\DocumentService;
use App\Services\MenuService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewHomeProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('*', function ($view) {
            $menuService = new MenuService();
            $cartService = new CartService();
            $documentService = new DocumentService();

            $menus = DB::table('menus')->where('status', 2)->get();
            $main_menus = $menuService->getMenuByParentId();
            $menus_tpcn = $menuService->getMenuByParentId(1);
            $view->with(['menus' => $menus, 'main_menus' => $main_menus, 'documents' => $documentService->get(),
            'menus_tpcn' => $menus_tpcn, 'cart_products' => $cartService->getProduct(),
            'carts' => Session::get('carts')]);
        });
    }
}

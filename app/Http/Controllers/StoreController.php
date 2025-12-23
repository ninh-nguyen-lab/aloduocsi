<?php

namespace App\Http\Controllers;

use App\Services\StoreService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    protected $storeService;

    public function __construct()
    {
        $this->storeService = new StoreService();
    }

    public function index(Request $request)
    {
        $stores = $this->storeService->get();

        return view('pages.store', [
            'stores' => $stores
        ]);
    }

    public function storeDetail(Request $request, $slug = '')
    {
        $stores = $this->storeService->get();
        $store = $this->storeService->getStoreBySlug($slug);

        return view('pages.store-detail', [
            'stores'    => $stores,
            'store_detail'     => $store
        ]);
    }
}

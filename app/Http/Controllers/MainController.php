<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Slider;
use App\Services\BlogService;
use App\Services\LocationService;
use App\Services\MenuService;
use Illuminate\Http\Request;

class MainController extends Controller
{
    const LIMIT = 10;
    protected $blogService;
    protected $menuService;
    protected $locationService;

    public function __construct()
    {
        $this->blogService = new BlogService();
        $this->menuService = new MenuService();
        $this->locationService = new LocationService();
    }

    public function index()
    {
        $sliders = Slider::where('status', 2)->orderByDesc('created_at')->get();
        $collection = Banner::all();
        $banners = $collection->keyBy('banner_key');
        $menu_outstanding = Menu::select('id', 'name', 'image', 'parent_id', 'slug')
            ->where(['status' => 2, 'outstanding' => 2])->with('parent')->skip(0)->take(12)->orderByDesc('created_at')->get();

        $best_selling = Product::select()->orderbyDesc('id')->limit(self::LIMIT)->get();
        $product_by_resistance = Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug', 'm_id', 'pk_id')
            ->orderbyDesc('created_at')->where(['status' => 2, 'resistance' => 2])->get();
        $product_by_object = Product::select()->orderbyDesc('created_at')->where('s_id', 1)->limit(self::LIMIT)->get();
        $product_by_object_old = Product::select()->orderbyDesc('created_at')->where('s_id', 2)->limit(self::LIMIT)->get();
        $product_by_object_women = Product::select()->orderbyDesc('created_at')->where('s_id', 7)->limit(self::LIMIT)->get();
        
        $news = $this->blogService->get(null, 5);

        return view('index', [
            'sliders'   => $sliders,
            'banners'   => $banners,
            'menu_outstanding'   => $menu_outstanding,
            'best_selling' => $best_selling,
            'product_by_resistance' => $product_by_resistance,
            'product_by_object' => $product_by_object,
            'product_by_object_old' => $product_by_object_old,
            'product_by_object_women' => $product_by_object_women,
            'news' => $news
        ]);
    }

    public function prescription()
    {
        $data['countries'] = $this->locationService->getProvince();

        return view('pages.prescription', [
            'title' => 'Đơn thuốc',
            'data'  => $data
        ]);
    }

    public function getState(Request $request)
    {
        $data['states'] = $this->locationService->getDistrictByProvince($request->country_id);
                
        return response()->json($data);
    }

    public function getCity(Request $request)
    {
        $data['cities'] = $this->locationService->getWardByProvince($request->state_id);

        return response()->json($data);
    }
}

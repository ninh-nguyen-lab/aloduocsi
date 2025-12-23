<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaymentRequest;
use App\Models\District;
use App\Models\PaymentMethod;
use App\Models\Province;
use App\Models\Ward;
use App\Services\CartService;
use App\Services\LocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    protected $cartService;
    protected $locationService;

    public function __construct()
    {
        $this->cartService = new CartService();
        $this->locationService = new LocationService();
    }

    public function index(Request $request)
    {
        $this->cartService->create($request);

        return redirect()->back();
    }
    
    public function show()
    {
        return view('pages.cart', [
            'title' => 'Giỏ Hàng',
            'products' => $this->cartService->getProduct(),
            'carts' => Session::get('carts')
        ]);
    }

    public function payment()
    {
        $data['countries'] = $this->locationService->getProvince();
        $data['payment_methods'] = PaymentMethod::where(['status' => 2])->get();

        return view('pages.payment', [
            'title' => 'Thanh toán',
            'products' => $this->cartService->getProduct(),
            'carts' => Session::get('carts'),
            'data'  => $data
        ]);
    }

    public function addCart(PaymentRequest $request)
    {
        $this->cartService->addCart($request);

        return redirect('/gio-hang');
    }
    
    public function remove($id = 0)
    {
        $this->cartService->remove($id);

        return redirect()->back();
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

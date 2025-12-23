<?php

namespace App\Services;

use App\Jobs\SendMail;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $locationService;

    public function __construct()
    {
        $this->locationService = new LocationService();
    }

    public function create($request)
    {
        $qty = (int)$request->input('qty');
        $product_id = (int)$request->input('product_id');
        $name = $request->input('name');
        if ($qty <= 0 || $product_id <= 0) {
            Session::flash('error', 'Số lượng hoặc sản phẩm không chính xác');
            return false;
        }

        if (is_null(Session::get('carts'))) {
            Session::put('carts', [
                $product_id => $qty,
                "name" => $name
            ]);

            return true;
        }
        $carts = Session::get('carts');

        $exists = Arr::exists($carts, $product_id);
        if ($exists) {
            $carts[$product_id] = $carts[$product_id] + $qty;
            $carts["name"] = $name;
            Session::put('carts', $carts);
            return true;
        }

        $carts[$product_id] = $qty;
        $carts["name"] = $name;
        Session::put('carts', $carts);

        return true;
    }

    public function getProduct()
    {
        $carts = Session::get('carts');
        if (is_null($carts)) return [];

        $productId = array_keys($carts);

        return Product::select('id', 'name', 'price', 'price_sale', 'avatar', 'slug', 'm_id', 'pk_id')
            ->where('status', 2)
            ->whereIn('id', $productId)
            ->get();
    }

    public function addCart($request)
    {
        try {
            DB::beginTransaction();
            $carts = Session::get('carts');
            if (is_null($carts)) return false;
            $province_code = $request->input('province_code');
            $district_code = $request->input('district_code');
            $ward_code = $request->input('ward_code');
            $province = $this->locationService->getProvinceByCode($province_code);
            $district = $this->locationService->getDistrictByCode($district_code);
            $ward = $this->locationService->getWardByCode($ward_code);

            $address = ", " . $ward->full_name . ", " . $district->full_name . ", " . $province->full_name; 
            $customer = Customer::create([
                'name' => $request->input('name'),
                'phone' => $request->input('phone'),
                'address' => $request->input('address') . $address,
                'email' => $request->input('email')
            ]);

            $order = Order::create([
                'note' => $request->input('note'),
                'total' => (int)$request->input('total'),
                'c_id' => $customer->id,
                'p_id' => $request->input('payment'),
                'province_code' => $province_code,
                'district_code' => $district_code,
                'ward_code' => $ward_code,
            ]);

            $this->infoProductCart($carts, $order->id);

            DB::commit();
            Session::flash('success', 'Đặt Hàng Thành Công');

            #Queue
            if(!empty($request->input('email'))) {
                SendMail::dispatch($request->input())->delay(now()->addSeconds(2));
            }

            Session::forget('carts');
        } catch (\Exception $err) {
            DB::rollBack();
            Session::flash('error', 'Đặt Hàng Thất Bại, Vui lòng thử lại !!!');
            return false;
        }
        return true;
    }

    public function remove($id)
    {
        $carts = Session::get('carts');
        unset($carts[$id]);

        Session::put('carts', $carts);
        return true;
    }

    protected function infoProductCart($carts, $order_id)
    {
        $productId = array_keys($carts);

        $products = Product::select('id', 'name', 'price', 'price_sale')
            ->where('status', 2)
            ->whereIn('id', $productId)
            ->get();

        $data = [];

        foreach ($products as $product) {
            $order_detail = new OrderDetail();
            $order_detail->o_id = $order_id;
            $order_detail->p_id = $product->id;
            $order_detail->qty = $carts[$product->id];
            $order_detail->price = $product->price_sale != 0 ? $product->price_sale : $product->price;
            $order_detail->save();
        }
        
        // return OrderDetail::insert($data);
    }
}
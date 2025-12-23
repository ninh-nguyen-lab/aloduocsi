<?php

namespace App\Services;

use App\Models\District;
use App\Models\Province;
use App\Models\Ward;

class LocationService
{
    public function getProvince()
    {
        return Province::orderby("full_name")->get(["full_name", "code"]);
    }

    public function getProvinceByCode($code)
    {
        return Province::select('full_name', 'code')
            ->where(['code' => $code])
            ->first();
    }

    public function getDistrictByProvince($province_code)
    {
        return District::where("province_code", $province_code)
            ->orderby("full_name")->get(["full_name", "code"]);
    }

    public function getDistrictByCode($code)
    {
        return District::select('full_name', 'code')
            ->where(['code' => $code])
            ->first();
    }

    public function getWardByProvince($district_code)
    {
        return Ward::where("district_code", $district_code)
            ->orderby("full_name")->get(["full_name", "code"]);
    }

    public function getWardByCode($code)
    {
        return Ward::select('full_name', 'code')
            ->where(['code' => $code])
            ->first();
    }
}
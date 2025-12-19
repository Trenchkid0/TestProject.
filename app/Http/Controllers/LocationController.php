<?php

namespace App\Http\Controllers;
use App\Models\Province;
use App\Models\City;
use App\Models\District;
use App\Models\Subdistrict;

class LocationController extends Controller
{
    public function provinces()
    {
        return Province::select('id', 'name')->get();
    }

    public function cities($provinceId)
    {
        return City::where('province_id', $provinceId)
            ->select('id', 'name')
            ->get();
    }

    public function districts($cityId)
    {
        return District::where('city_id', $cityId)
            ->select('id', 'name')
            ->get();
    }

    public function subdistricts($districtId)
    {
        return Subdistrict::where('district_id', $districtId)
            ->select('id', 'name')
            ->get();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Municipality;
use App\Models\Province;

class LocationController extends Controller
{
    public function index()
    {
        $provinces = Province::all();
        return view('location.create', compact('provinces'));
    }

    public function getDistricts($province_id)
    {
        return District::where('province_id', $province_id)->get();
    }

    public function getMunicipalities($district_id)
    {
        return Municipality::where('district_id', $district_id)->get();
    }
}


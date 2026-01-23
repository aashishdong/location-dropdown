<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Form;
use App\Models\Municipality;
use App\Models\Province;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $provinces = Province::all();
        $forms = Form::with(['province', 'district', 'municipality'])->get();
        return view('location.index', compact('forms', 'provinces'));
    }

   public function getDistricts($province_id)
{
    return response()->json(
        District::where('province_id', $province_id)->get()
    );
}

public function getMunicipalities($district_id)
{
    return response()->json(
        Municipality::where('district_id', $district_id)->get()
    );
}
public function create()
{
    $provinces = Province::all();
    return view('location.create', compact('provinces'));
}
public function store(Request $request)
{
    Form::create($request->validate([
        'province_id' => 'required',
        'district_id' => 'required',
        'municipality_id' => 'required',
    ]));

    return redirect()->route('location.index');
}



}


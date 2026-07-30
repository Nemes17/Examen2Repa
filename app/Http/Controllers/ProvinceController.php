<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Province;

class ProvinceController extends Controller
{
    //
    public function index(){
        $provinces = Province::all();
        return view('province.index', compact('provinces'));
    }

    public function create(){
        return view('province.create');
    }

    public function store(Request $request){
        Province::create($request->all());
        return redirect()->route('province.index');
    }

    public function show(Province $province){
        return view('province.show', compact('province'));
    }

    public function edit(Province $province){
        return view('province.edit', compact('province'));
    }

    public function update(Request $request, Province $province){
        $province->update($request->all());
        return redirect()->route('province.index');
    }

    public function destroy(Province $province){
        $province->delete();
        return redirect()->route('province.index');
    }
}

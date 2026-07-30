<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warehouse;
use App\Models\Province;

class WarehousesController extends Controller
{
    //
    public function index(){
        $warehouses = Warehouse::all();
        return view('warehouse.index', compact('warehouses'));
    }

    public function create(){
        $provinces = Province::all();
        return view('warehouse.create', compact('provinces'));
    }

    public function store(Request $request){
        Warehouse::create($request->all());
        return redirect()->route('warehouse.index');
    }

    public function show(Warehouse $warehouse){
        return view('warehouse.show', compact('warehouse'));
    }

    public function edit(Warehouse $warehouse){
        $provinces = Province::all();
        return view('warehouse.edit', compact('warehouse', 'provinces'));
    }

    public function update(Request $request, Warehouse $warehouse){
        $warehouse->update($request->all());
        return redirect()->route('warehouse.index');
    }

    public function destroy(Warehouse $warehouse){
        $warehouse->delete();
        return redirect()->route('warehouse.index');
    }
}

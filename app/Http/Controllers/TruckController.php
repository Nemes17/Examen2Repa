<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truck;
use App\Models\Truker;

class TruckController extends Controller
{
    //
     public function index(){
        $trucks = Truck::all();
        return view('truck.index', compact('trucks'));
    }
    //Metodo mostrar el formulario
    public function create(){
        $trukers = Truker::all();
        return view('truck.create', compact('trukers'));
    }
    //Metodo de guardar los datos
    public function store(Request $request){
        Truck::create($request->all());
        return redirect()->route('truck.index');
    }
    //Metodo de ver detalles
    public function show(Truck $truck){
        return view('truck.show', compact('truck'));
    }
    // mostrar formulario de edición
    public function edit(Truck $truck){
        $trukers = Truker::all();
        return view('truck.edit', compact('truck', 'trukers'));
    }
    //Metodo de actualizar datos
    public function update(Request $request, Truck $truck){
        $truck->update($request->all());
        return redirect()->route('truck.index');
    }
    //Metodo de eliminar
    public function destroy(Truck $truck){
        $truck->delete();
        return redirect()->route('truck.index');
    }
    public function completo(){
    $trucks = Truck::all();
    return view('truck.completo', compact('trucks'));
}
}

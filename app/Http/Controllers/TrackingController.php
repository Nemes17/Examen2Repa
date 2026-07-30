<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tracking;
use App\Models\Pakage;

class TrackingController extends Controller
{
    //
    public function index(){
        $trackings = Tracking::all();
        return view('tracking.index', compact('trackings'));
    }

    public function create(){
        $pakages = Pakage::all();
        return view('tracking.create', compact('pakages'));
    }

    public function store(Request $request){
        Tracking::create($request->all());
        return redirect()->route('tracking.index');
    }

    public function show(Tracking $tracking){
        return view('tracking.show', compact('tracking'));
    }

    public function edit(Tracking $tracking){
        $pakages = Pakage::all();
        return view('tracking.edit', compact('tracking', 'pakages'));
    }

    public function update(Request $request, Tracking $tracking){
        $tracking->update($request->all());
        return redirect()->route('tracking.index');
    }

    public function destroy(Tracking $tracking){
        $tracking->delete();
        return redirect()->route('tracking.index');
    }
}

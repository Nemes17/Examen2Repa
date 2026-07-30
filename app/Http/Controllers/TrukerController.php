<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Truker;

class TrukerController extends Controller
{
    //
    public function index(){
        $trukers = Truker::all();
        return view('truker.index', compact('trukers'));
    }

    public function create(){
        return view('truker.create');
    }

    public function store(Request $request){
        Truker::create($request->all());
        return redirect()->route('truker.index');
    }

    public function show(Truker $truker){
        return view('truker.show', compact('truker'));
    }

    public function edit(Truker $truker){
        return view('truker.edit', compact('truker'));
    }

    public function update(Request $request, Truker $truker){
        $truker->update($request->all());
        return redirect()->route('truker.index');
    }

    public function destroy(Truker $truker){
        $truker->delete();
        return redirect()->route('truker.index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pakage;
use App\Models\Truker;
use App\Models\Province;
use App\Models\Client;

class PakageController extends Controller
{
    //
     public function index(){
        $pakages = Pakage::all();
        return view('pakage.index', compact('pakages'));
    }

    public function create(){
        $trukers     = Truker::all();
        $provinces    = Province::all();
        $clients = Client::all();
        return view('pakage.create', compact('trukers', 'provinces', 'clients'));
    }

    public function store(Request $request){
        Pakage::create($request->all());
        return redirect()->route('pakage.index');
    }

    public function show(Pakage $pakage){
        return view('pakage.show', compact('pakage'));
    }

    public function edit(Pakage $pakage){
        $trukers     = Truker::all();
        $provinces    = Province::all();
        $clients = Client::all();
        return view('pakage.edit', compact('pakage', 'trukers', 'provinces', 'clients'));
    }

    public function update(Request $request, Pakage $pakage){
        $pakage->update($request->all());
        return redirect()->route('pakage.index');
    }

    public function destroy(Pakage $pakage){
        $pakage->delete();
        return redirect()->route('pakage.index');
    }
    public function porTruker(Truker $truker){
    $pakages = $truker->pakages;
    return view('pakage.porTruker', compact('truker', 'pakages'));
}
public function porClient(Client $client){
    $pakages = $client->pakages;
    return view('pakage.porClient', compact('client', 'pakages'));
}
}

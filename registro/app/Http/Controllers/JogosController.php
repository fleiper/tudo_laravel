<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JogosController extends Controller
{
 
    public function index()
    {
        return view("jogos.index");
    }

  
    public function create()
    {
        return view('jogos.create');
    }

    public function store(Request $request){
        dd($request);
        //   Jogo::create($request->all());
            return redirect()->route('jogos-index');
    }
      
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

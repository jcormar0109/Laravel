<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticuloRequest;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $edades = [2, 21, 75, 19];
        return view('articulos.index', compact('edades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articulos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticuloRequest $request)
    {
        $datos = $request->validated();

        dd($datos);

        //almacenar($datos);

        return redirect()
            ->route('articulos.index')
            ->with('success', 'El articulo se ha creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return "Mostramos el articulos: $id";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return "Editamos el articulos: $id";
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

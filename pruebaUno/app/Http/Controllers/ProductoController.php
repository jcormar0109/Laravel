<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateProductoRequest;
use App\Http\Requests\DeleteProductoRequest;
use App\Http\Requests\EditProductoRequest;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('productos.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(CreateProductoRequest $request)
    {

        $datos = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'precio' => 'required|numeric|min:1',
        ]);

        return redirect()
            -> route('index')
            -> with('success',"El producto ha sido creado exitosamente");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        switch ($id){
            case 'Manzana':
                $precio = 20;
                break;
            case 'Pera':
                $precio = 10;
                break;
            case 'Platano':
                $precio = 15;
                break;
         default:
            $precio = 0;}

        return view('productos.edit', compact('id', 'precio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EditProductoRequest $request, string $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|min:3|max:50',
            'precio' => 'required|numeric|min:1',
        ]);

        return redirect()
            -> route('index', compact('id'))
            -> with('success',"El producto {$id} ha sido modificado");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteProductoRequest $request, string $id)
    {
        $request->validate([]);
        return redirect()
            -> route('index', compact('id'))
            -> with('success',"El producto {$id} ha sido eliminado");
    }
}

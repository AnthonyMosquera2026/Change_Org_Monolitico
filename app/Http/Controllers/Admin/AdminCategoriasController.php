<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminCategoriasController extends Controller
{
    public function index()
    {
        $categorias = Categoria::paginate(9);
        return view('admin.categorias.index', compact('categorias'));
    }

    public function edit($id)
    {
        try {
            $categoria = Categoria::findOrFail($id);
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('admin.categorias.index')->with('error', 'No se ha podido abrir el formulario. Inténtalo más tarde.');
        }

        return view('admin.categorias.edit-add', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $datos = $request->validate(['nombre' => 'required|string|max:255']);

        $categoria = Categoria::findOrFail($id);
        $categoria->nombre = $datos['nombre'];
        $categoria->save();

        return redirect()->route('admin.categorias.index')->with('success', 'Categoría editada correctamente.');
    }

    public function delete($id)
    {
        $categoria = Categoria::findOrFail($id);
        if ($categoria->peticiones()->count() == 0) {
            $categoria->delete();
        } else {
            return back()->with('error', 'No puedes borrar una categoría con peticiones.');
        }
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría eliminada correctamente.');
    }

    public function create(Request $request)
    {
        try {
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('admin.categorias.index')->with('error', 'No se ha podido abrir el formulario. Inténtalo más tarde.');
        }

        return view('admin.categorias.edit-add', compact('categorias'));
    }
    public function store(Request $request)
    {
        $datos = $request->validate(['nombre' => 'required|string|max:255']);
        $categoria = new Categoria();
        $categoria->nombre = $datos['nombre'];
        $categoria->save();
        return redirect()->route('admin.categorias.index')->with('success', 'Categoría creada correctamente.');
    }
}

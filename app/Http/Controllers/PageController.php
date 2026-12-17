<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Peticione;

class PageController extends Controller
{
    public function home()
    {
        try {
            $categorias  = Categoria::orderBy('nombre')->get();
            $destacadas = Peticione::with('files')
                ->whereHas('files')
                ->orderByDesc('firmantes')->orderByDesc('id')
                ->take(5)->get();
            $recientes   = Peticione::with('categoria', 'files')
                ->latest()->orderByDesc('id')
                ->take(3)->get();
            $totalFirmas = (int) Peticione::sum('firmantes');
        } catch (\Exception $e) {
            report($e);
            session()->now('error', 'No se han podido cargar las peticiones. Inténtalo más tarde.');

            $categorias  = collect();
            $destacadas  = collect();
            $recientes   = collect();
            $totalFirmas = 0;
        }

        return view('pages.home', compact('categorias', 'destacadas', 'recientes', 'totalFirmas'));
    }
}

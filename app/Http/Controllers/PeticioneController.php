<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Pagination\LengthAwarePaginator;

class PeticioneController extends Controller
{
    // ---------- Utilidades ----------
// Listado con búsqueda, orden, filtro por categoría y paginación
    private function listado(Request $request, $base, ?string $titulo = null)
    {
        $q           = trim((string) $request->query('q', ''));
        $orden       = $request->query('orden') === 'recientes' ? 'recientes' : 'populares';
        $categoriaId = $request->integer('categoria') ?: null;

        try {
            $totalPeticiones = (clone $base)->count();
            $totalFirmas     = (clone $base)->sum('firmantes');

            $query = (clone $base)->with('categoria', 'files');

            if ($q !== '') {
                $query->where('titulo', 'like', '%' . addcslashes($q, '%_\\') . '%');
            }
            if ($categoriaId) {
                $query->where('categoria_id', $categoriaId);
            }

            if ($orden === 'recientes') {
                $query->latest()->orderByDesc('id');
            } else {
                $query->orderByDesc('firmantes')->latest()->orderByDesc('id');
            }

            $peticiones = $query->paginate(9)->withQueryString();
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $e) {
            report($e);
            session()->now('error', 'No se han podido cargar las peticiones. Inténtalo más tarde.');

            $peticiones      = new LengthAwarePaginator([], 0, 9);
            $categorias      = collect();
            $totalPeticiones = 0;
            $totalFirmas     = 0;
        }

        return view('peticiones.index', compact(
            'peticiones', 'categorias', 'totalPeticiones', 'totalFirmas',
            'orden', 'categoriaId', 'q', 'titulo'
        ));
    }
    private function reglas(): array
    {
        return [
            'titulo'       => 'required|string|min:10|max:150',
            'descripcion'  => 'required|string|min:50|max:5000',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'imagen'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    private function mensajes(): array
    {
        return [
            'titulo.required'       => 'El título es obligatorio.',
            'titulo.min'            => 'El título debe tener al menos 10 caracteres.',
            'titulo.max'            => 'El título no puede superar los 150 caracteres.',
            'descripcion.required'  => 'Cuenta tu causa.',
            'descripcion.min'       => 'Cuenta tu causa con al menos 50 caracteres.',
            'descripcion.max'       => 'La causa no puede superar los 5000 caracteres.',
            'destinatario.required' => 'Indica a quién te diriges.',
            'categoria_id.required' => 'Elige una categoría.',
            'categoria_id.exists'   => 'La categoría elegida no existe.',
            'imagen.image'          => 'El archivo debe ser una imagen.',
            'imagen.mimes'          => 'Solo se permiten imágenes JPG, PNG o WebP.',
            'imagen.max'            => 'La imagen no puede superar los 2 MB.',
        ];
    }

    // Petición inexistente: aviso y vuelta al listado
    private function noEncontrada()
    {
        return redirect()->route('peticiones.index')
            ->with('error', 'La petición que buscas no existe.');
    }

    // Fallo técnico: se registra en el log y el usuario ve un mensaje genérico
    private function falloTecnico(\Throwable $e, string $mensaje, bool $conInput = false)
    {
        report($e);
        $respuesta = back()->with('error', $mensaje);

        return $conInput ? $respuesta->withInput() : $respuesta;
    }

    // Guarda la imagen y elimina las anteriores (archivo y registro)
    private function guardarImagen(Peticione $peticione, UploadedFile $archivo): void
    {
        foreach ($peticione->files as $antiguo) {
            Storage::disk('public')->delete($antiguo->ruta);
            $antiguo->delete();
        }

        $peticione->files()->create([
            'nombre' => $archivo->getClientOriginalName(),
            'ruta'   => $archivo->store('peticiones', 'public'),
        ]);
    }

    // ---------- Vistas públicas ----------

    public function index(Request $request)
    {
        return $this->listado($request, Peticione::query());
    }

    public function show($id)
    {
        try {
            $peticione = Peticione::with('categoria', 'user', 'files')->findOrFail($id);

            $yaFirmada = Auth::check()
                && $peticione->firmas()->where('users.id', Auth::id())->exists();
        } catch (ModelNotFoundException $e) {
            return $this->noEncontrada();
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('peticiones.index')
                ->with('error', 'No se ha podido cargar la petición.');
        }

        return view('peticiones.show', compact('peticione', 'yaFirmada'));
    }

    // ---------- Crear ----------

    public function create(Request $request)
    {
        try {
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('peticiones.index')
                ->with('error', 'No se ha podido abrir el formulario. Inténtalo más tarde.');
        }

        return view('peticiones.edit-add', compact('categorias'));
    }

    public function store(Request $request)
    {
        // Errores funcionales: fuera del try (vuelve al formulario con los errores)
        $datos = $request->validate($this->reglas(), $this->mensajes());

        try {
            $peticione = DB::transaction(function () use ($datos, $request) {
                $peticione = new Peticione();
                $peticione->titulo       = $datos['titulo'];
                $peticione->descripcion  = $datos['descripcion'];
                $peticione->destinatario = $datos['destinatario'];
                $peticione->categoria_id = $datos['categoria_id'];
                $peticione->user_id      = Auth::id();
                $peticione->firmantes    = 0;
                $peticione->estado       = 'pendiente';
                $peticione->save();

                if ($request->hasFile('imagen')) {
                    $this->guardarImagen($peticione, $request->file('imagen'));
                }

                return $peticione;
            });
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'Error creando la petición. Inténtalo de nuevo.', true);
        }

        return redirect()
            ->route('peticiones.show', $peticione->id)
            ->with('success', 'Tu petición se ha creado correctamente.');
    }

    // ---------- Editar ----------

    public function edit($id)
    {
        try {
            $peticione  = Peticione::with('files')->findOrFail($id);
            $categorias = Categoria::orderBy('nombre')->get();
        } catch (ModelNotFoundException $e) {
            return $this->noEncontrada();
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'No se ha podido abrir la edición.');
        }

        abort_if($peticione->user_id !== Auth::id(), 403);

        return view('peticiones.edit-add', compact('peticione', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        try {
            $peticione = Peticione::with('files')->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return $this->noEncontrada();
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'No se ha podido cargar la petición.');
        }

        abort_if($peticione->user_id !== Auth::id(), 403);

        $datos = $request->validate($this->reglas(), $this->mensajes());

        try {
            DB::transaction(function () use ($peticione, $datos, $request) {
                $peticione->titulo       = $datos['titulo'];
                $peticione->descripcion  = $datos['descripcion'];
                $peticione->destinatario = $datos['destinatario'];
                $peticione->categoria_id = $datos['categoria_id'];
                $peticione->save();

                if ($request->hasFile('imagen')) {
                    $this->guardarImagen($peticione, $request->file('imagen'));
                }
            });
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'Error actualizando la petición. Inténtalo de nuevo.', true);
        }

        return redirect()
            ->route('peticiones.show', $peticione->id)
            ->with('success', 'Tu petición se ha actualizado correctamente.');
    }

    // ---------- Borrar ----------

    public function delete($id)
    {
        try {
            $peticione = Peticione::with('files')->findOrFail($id);
        } catch (ModelNotFoundException $e) {
            return $this->noEncontrada();
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'No se ha podido cargar la petición.');
        }

        abort_if($peticione->user_id !== Auth::id(), 403);

        if ($peticione->firmantes > 0) {
            return back()->with('error', 'No se puede borrar una petición que ya tiene firmas.');
        }

        try {
            foreach ($peticione->files as $file) {
                Storage::disk('public')->delete($file->ruta);
            }
            $peticione->delete(); // los registros de files se borran por cascada
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'Error eliminando la petición. Inténtalo de nuevo.');
        }

        return redirect()
            ->route('peticiones.mine')
            ->with('success', 'Petición eliminada.');
    }

    // ---------- Firmar ----------

    public function firmar(Request $request, $id)
    {
        try {
            $peticion = Peticione::findOrFail($id);
            $user = Auth::user();

            if ($peticion->firmas()->where('users.id', $user->id)->exists()) {
                return back()->with('error', 'Ya has firmado esta petición.');
            }

            // Si falla una de las dos operaciones, no se guarda ninguna
            DB::transaction(function () use ($peticion, $user) {
                $peticion->firmas()->attach($user->id);
                $peticion->increment('firmantes');
            });
        } catch (ModelNotFoundException $e) {
            return $this->noEncontrada();
        } catch (\Exception $e) {
            return $this->falloTecnico($e, 'No se ha podido registrar tu firma. Inténtalo de nuevo.');
        }

        return back()->with('success', '¡Gracias por firmar esta petición!');
    }

    // ---------- Listados del usuario ----------

    public function listMine(Request $request)
    {
        return $this->listado($request, Peticione::where('user_id', Auth::id()), 'Mis peticiones');
    }

    public function peticionesFirmadas()
    {
        try {
            $peticiones = Auth::user()
                ->firmas()
                ->with('categoria', 'files')
                ->orderByPivot('created_at', 'desc')
                ->paginate(9)
                ->withQueryString();
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('home')
                ->with('error', 'No se han podido cargar tus firmas.');
        }

        return view('peticiones.firmadas', compact('peticiones'));
    }

    // ---------- Métodos JSON (sin ruta asignada) ----------

    public function verCategoria($id)
    {
        $peticione = Peticione::findOrFail($id);
        $categoria = $peticione->categoria()->get();
        return response()->json(['message' => 'Categoria encontrada', 'data' => $peticione, $categoria], 200);
    }

    public function verFirmantes($id)
    {
        $peticione = Peticione::findOrFail($id);
        $user = $peticione->firmas()->get();
        return response()->json(['message' => 'Firmantes encontrados', 'data' => $peticione->firmantes, $user], 200);
    }

    public function updateEstado(Request $request, $id)
    {
        $peticione = Peticione::findOrFail($id);
        $validator = Validator::make(request()->all(), [
            'estado' => 'required|in:aceptada,pendiente',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        $peticione->estado = $request->input('estado');
        $peticione->save();
        return response()->json(['message' => 'Peticion actualizada', 'data' => $peticione], 200);
    }
}

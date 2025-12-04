<?php

namespace App\Http\Controllers;

use App\Models\Barco;
use Illuminate\Http\Request;

class BarcoController extends Controller
{
    /**
     * Mostrar listado + filtrado
     */
    public function index(Request $request)
    {
        $query = Barco::query();

        if ($request->filled('nombre')) {
            $query->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('tipo')) {
            $tiposValidos = ['Pesquero', 'Carga', 'Pasajeros'];

            if (in_array($request->tipo, $tiposValidos)) {
                $query->where('tipo', $request->tipo);
            }
        }

        if ($request->filled('año')) {
            $query->where('año_fabricacion', $request->año);
        }

        if ($request->filled('capacidad')) {
            $query->where('capacidad', $request->capacidad);
        }

        $barcos = $query->get();

        return view('barcos.index', compact('barcos'));
    }

    /**
     * Formulario de creación
     */
    public function create()
    {
        $tipos = ['Pesquero', 'Carga', 'Pasajeros'];
        return view('barcos.create', compact('tipos'));
    }

    /**
     * Guardar barco nuevo
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required','regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/'],
            'tipo' => 'required|in:Pesquero,Carga,Pasajeros',
            'capacidad' => 'required|integer|min:5|max:500',
            'año_fabricacion' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        Barco::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'capacidad' => $request->capacidad,
            'año_fabricacion' => $request->año_fabricacion,
        ]);

        return redirect()->route('barcos.index')
            ->with('success', 'Barco creado correctamente.');
    }

    /**
     * Formulario de edición
     */
    public function edit($id)
    {
        $barco = Barco::findOrFail($id);
        $tipos = ['Pesquero', 'Carga', 'Pasajeros'];

        return view('barcos.edit', compact('barco', 'tipos'));
    }

    /**
     * Actualizar barco
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => ['required','regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/','max:15'],
            'tipo' => 'required|in:Pesquero,Carga,Pasajeros',
            'capacidad' => 'required|integer|min:5|max:500',
            'año_fabricacion' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $barco = Barco::findOrFail($id);

        $barco->update([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'capacidad' => $request->capacidad,
            'año_fabricacion' => $request->año_fabricacion,
        ]);

        return redirect()->route('barcos.index')
            ->with('success', 'Barco actualizado correctamente.');
    }

    /**
     * Eliminar barco
     */
    public function destroy($id)
    {
        $barco = Barco::findOrFail($id);
        $barco->delete();

        return redirect()->route('barcos.index')
            ->with('success', 'Barco eliminado.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SecurityTestController extends Controller
{
    public function index()
    {
        // Obtenemos el último comentario simulado de la sesión (si existe)
        $comentario = Session::get('comentario_guardado', '');
        return view('security-test', compact('comentario'));
    }

    public function store(Request $request)
    {
        // 1. Demostración de validación y sanitización (Paso 6 del manual)
        $validated = $request->validate([
            'comentario' => 'required|string|max:5000',
        ]);

        // Guardamos el comentario tal cual lo mandó el usuario (simulando base de datos)
        // OJO: No usamos strip_tags aquí todavía para poder demostrar el ataque XSS primero
        Session::put('comentario_guardado', $validated['comentario']);

        return redirect('/security-test')->with('success', '¡Comentario guardado!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Aplicar includes/relaciones
        if ($request->has('include')) {
            $query->with($request->input('include'));
        }

        // Aplicar filtros
        if ($request->has('filter')) {
            $query->filter($request->input('filter'));
        }

        // Aplicar ordenamiento
        if ($request->has('sort')) {
            $query->sort($request->input('sort'));
        }

        // Ejecutar consulta: obtener todos o paginar
        if ($request->has('paginate')) {
            $users = $query->paginate($request->input('paginate', 15));
        } else {
            $users = $query->get();
        }

        return response()->json($users);
    }

}

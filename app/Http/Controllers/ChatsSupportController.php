<?php

namespace App\Http\Controllers;

use App\Models\ChatsSupport;
use Illuminate\Http\Request;

class ChatsSupportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ChatsSupport::query();

        // Aplicar includes/relaciones
        if ($request->has('include')) {
            $query->include($request->input('include'));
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
            $chatsSupports = $query->paginate($request->input('paginate', 15));
        } else {
            $chatsSupports = $query->get();
        }

        return response()->json($chatsSupports);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
            'date_message' => 'required|date',
            'attended' => 'boolean',
        ]);

        $chatsSupport = ChatsSupport::create($request->all());

        return response()->json($chatsSupport, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(ChatsSupport $chatsSupport)
    {
        $includes = request()->query('include');

        if ($includes) {
            $chatsSupport = $chatsSupport->include($includes);
        }

        return response()->json($chatsSupport);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChatsSupport $chatsSupport)
    {
        $request->validate([
            'user_id' => 'sometimes|exists:users,id',
            'message' => 'sometimes|string|max:1000',
            'date_message' => 'sometimes|date',
            'attended' => 'sometimes|boolean',
        ]);

        $chatsSupport->update($request->all());

        return response()->json($chatsSupport);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChatsSupport $chatsSupport)
    {
        $chatsSupport->delete();

        return response()->json(['message' => 'Chat support deleted successfully']);
    }
}

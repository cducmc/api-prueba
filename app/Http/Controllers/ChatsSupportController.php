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
            $chatsSupport = $query->paginate($request->input('paginate', 15));
        } else {
            $chatsSupport = $query->get();
        }

        return response()->json($chatsSupport);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(ChatsSupport $chatsSupport)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChatsSupport $chatsSupport)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChatsSupport $chatsSupport)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChatsSupport $chatsSupport)
    {
        //
    }
}

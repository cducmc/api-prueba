<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $query = Publication::query();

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
            $publications = $query->paginate($request->input('paginate', 15));
        } else {
            $publications = $query->get();
        }

        return response()->json($publications);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:0',
            'visibility' => 'boolean',
            'seller_id' => 'required|exists:sellers,id',
            'category_id' => 'required|exists:categories,id',
        ]);

        $publication = Publication::create($validated);

        return response()->json([
            'message' => 'Publication created successfully',
            'publication' => $publication
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Publication $publication)
    {
        $query = Publication::where('id', $publication->id);

        // Aplicar includes/relaciones
        if ($request->has('include')) {
            $query->include($request->input('include'));
        }

        $publication = $query->first();

        return response()->json($publication);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publication $publication)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'sometimes|required|integer|min:0',
            'visibility' => 'boolean',
            'seller_id' => 'sometimes|required|exists:sellers,id',
            'category_id' => 'sometimes|required|exists:categories,id',
        ]);

        $publication->update($validated);

        return response()->json([
            'message' => 'Publication updated successfully',
            'publication' => $publication
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        $publication->delete();

        return response()->json([
            'message' => 'Publication deleted successfully'
        ]);
    }
}

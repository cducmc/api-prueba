<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $query = Seller::query();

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
            $sellers = $query->paginate($request->input('paginate', 15));
        } else {
            $sellers = $query->get();
        }

        return response()->json($sellers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $seller = Seller::create($validated);

        return response()->json([
            'message' => 'Seller created successfully',
            'seller' => $seller
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Seller $seller)
    {
        $query = Seller::where('id', $seller->id);

        // Aplicar includes/relaciones
        if ($request->has('include')) {
            $query->include($request->input('include'));
        }

        $seller = $query->first();

        return response()->json($seller);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Seller $seller)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|exists:users,id',
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $seller->update($validated);

        return response()->json([
            'message' => 'Seller updated successfully',
            'seller' => $seller
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Seller $seller)
    {
        $seller->delete();

        return response()->json([
            'message' => 'Seller deleted successfully'
        ]);
    }
}

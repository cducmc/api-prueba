<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $query = Complaint::query();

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
            $complaints = $query->paginate($request->input('paginate', 15));
        } else {
            $complaints = $query->get();
        }

        return response()->json($complaints);
    }
   

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'additional_description' => 'required|string|max:1000',
            'state' => 'required|in:pending,processing,resolved,dismissed',
            'user_id' => 'required|exists:users,id',
            'publication_id' => 'required|exists:publications,id',
        ]);

        $complaint = Complaint::create($request->all());

        return response()->json($complaint, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Complaint $complaint)
    {
        $includes = request()->query('include');

        if ($includes) {
            $complaint = $complaint->include($includes);
        }

        return response()->json($complaint);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Complaint $complaint)
    {
        $request->validate([
            'additional_description' => 'sometimes|string|max:1000',
            'state' => 'sometimes|in:pending,processing,resolved,dismissed',
            'user_id' => 'sometimes|exists:users,id',
            'publication_id' => 'sometimes|exists:publications,id',
        ]);

        $complaint->update($request->all());

        return response()->json($complaint);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return response()->json(['message' => 'Complaint deleted successfully']);
    }
}

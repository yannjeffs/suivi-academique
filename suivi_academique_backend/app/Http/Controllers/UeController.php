<?php

namespace App\Http\Controllers;

use App\Models\ue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Throwable;

class UeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ues = ue::all();
        return response()->json($ues, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_ue' => 'string|unique:ue,code_ue',
                'label_ue' => 'required|min:5|string',
                'desc_ue' => 'nullable|string'
            ]);
            $res = ue::create($request->all());
            return response()->json([
                "message" => "UE crée avec succes",
                'data' => $res
                ],201);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $ue)
    {
        try {
            $ues = ue::findOrFail($ue);

            return response()->json([
                'message' => 'Ue récupérée avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Ue non trouvée' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur d\'affichage' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $ue)
    {
        try {
            $ues = ue::findOrFail($ue);
            $validateData = $request->validate([
                'code_ue' => 'string|unique:ue,code_ue',
                'label_ue' => 'required|min:5|string',
                'desc_ue' => 'nullable|string'
            ]);

            $ues->update($validateData);
            return response()->json([
                'message' => 'Ue mise à jour avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Ue non existente' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur de mise à jour' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ue $ue)
    {
        try {
            $ue = ue::findOrFail($ue);
            $ue->delete();
            return response()->json([
                'message' => 'UE supprimée avec succès'
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}

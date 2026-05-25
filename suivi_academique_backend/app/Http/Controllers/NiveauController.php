<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Throwable;

class NiveauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $niveaux = Niveau::all();
        return response()->json($niveaux, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_niveau' => 'string|unique:niveau,code_niveau',
                'label_niveau' => 'required|min:5|string',
                'desc_niveau' => 'nullable|string',
                'code_filiere' => 'required|exists:filiere,code_filiere'
            ]);
            $res = niveau::create($request->all());
            return response()->json(
                ["message" => "Niveau crée avec succes"]
                ,
                201
            );
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $niveau)
    {
        try {
            $niveaux = Niveau::findOrFail($niveau);

            return response()->json([
                'message' => 'Niveau affiché' . $niveaux
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Niveau non existant ' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $code_niveau)
    {
        try {
            $niveaux = Niveau::findOrFail($code_niveau);
            $validateData = $request->validate([
                'code_niveau' => 'string|unique:niveau,code_niveau',
                'label_niveau' => 'required|min:5|string',
                'desc_niveau' => 'nullable|string',
                'code_filiere' => 'required|exists:filiere,code_filiere'
            ]);

            $niveaux->update($validateData);
            return response()->json([
                'message' => 'Niveau mis à jour avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Niveau non existant ' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour du niveau ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $code_niveau)
    {
        try {
            $niveau = Niveau::findOrFail($code_niveau);
            $niveau->delete();
            return response()->json([
                "message" => "Niveau supprimé avec succès"
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}

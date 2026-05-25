<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Throwable;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $filieres =Filiere::with('niveaux')->get();
        return response()->json($filieres, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_filiere'  => 'required|min:2|string|unique:filiere,code_filiere',
                'label_filiere' => 'required|min:5|string',
                'desc_filiere' => 'nullable|string'
                ]);
            $res = Filiere::create($validatedData);
            return response()->json(
                ["message" => $res]
                 , 201);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $filiere = Filiere::findOrFail($id);

            return response()->json([
                'message' => 'Filière récupérée'
            ], 200);
        } catch(ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Filière non existente' . $mnfe->getMessage()
            ], 404);
        } catch(Throwable $th) {
            return response()->json([
                'message' => 'Erreur' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $filiere = Filiere::findOrFail($id);

            $validateData = $request->validate([
                'code_filiere'  => 'required|min:2|string',
                'label_filiere' => 'required|min:5|string',
                'desc_filiere' => 'nullable|string'
            ]);

            $filiere->update($validateData);

            return response()->json([
                'message' => 'Filière mise à jour avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Salle non existente ' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur lors de la mise à jour ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $code_filiere)
    {
        try {
            $filiere = Filiere::findOrFail($code_filiere);
            $filiere->delete();
            return response()->json(
                ["message"=> "Suppression réussie"],
                200
            );
        } catch (Throwable $th) {
            return response()->json(["message" =>"Filiere non trouvée" . $th->getMessage()], 404);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\programmation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class ProgrammationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programmations = programmation::all();
        return response()->json($programmations, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_ec' => 'required|exists:ec,code_ec',
                'num_salle' => 'required|exists:salle,num_salle',
                'code_pers' => 'required|exists:personnel,code_pers',
                'date' => 'required|date',
                'date_debut' => 'required|date',
                'date_fin' => 'required|date|after_or_equal:date_debut',
                'nbre_heure' => 'required|integer',
                'statut' => [
                    'required',
                    'string',
                    Rule::in(['EN COURS', 'EN ATTENTE', 'ACHEVER'])
                ]
            ]);
            $res = programmation::create($validatedData);
            return response()->json(
                ["message" => $res]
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
    public function show(programmation $programmation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, programmation $programmation)
    {
        try {
            $validateData = $request->validate([
                'code_ec' => 'exists:ec,code_ec',
                'num_salle' => 'exists:salle,num_salle',
                'code_pers' => 'exists:personnel,code_pers',
                'date' => 'date',
                'date_debut' => 'date',
                'date_fin' => 'date|after_or_equal:date_debut',
                'nbre_heure' => 'integer',
                'statut' => [
                    'string',
                    Rule::in(['EN COURS', 'EN ATTENTE', 'ACHEVER'])
                ]
            ]);

            $programmation->update($validateData);
            return response()->json([
                'message' => 'Programmation mise à jour avec succès'
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur de mise à jour' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(programmation $programmation)
    {
        try {
            $programmation->delete();
            return response()->json([
                'message' => 'Programmation supprimée avec succès'
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur de suppression' . $th->getMessage()
            ], 500);
        }
    }
}

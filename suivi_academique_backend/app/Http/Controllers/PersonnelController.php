<?php

namespace App\Http\Controllers;

use App\Models\personnel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Throwable;

class PersonnelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $personnels = Personnel::all();
        return response()->json($personnels, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validateData = $request->validate([
                "code_pers" => "required|min:3|string|unique:personnel,code_pers",
                "nom_pers" => "required|min:2|string",
                "prenom_pers" => "required|min:2|string",
                "sexe_pers" => [
                    "required",
                    Rule::in(["M", "F"])
                ],
                "phone_pers" => "required|min:8|string",
                "login_pers" => "required|email",
                "pwd_pers" => "required|min:5|string",
                "type_pers" => [
                    "required",
                    "min:5",
                    Rule::in(["ENSEIGNANT", "RESPONSABLE ACADEMIQUE", "RESPONSABLE DISCIPLINE"])
                ]
            ]);

            // Hacher le mot de passe avant de créer le personnel
            $validateData['pwd_pers'] = bcrypt($validateData['pwd_pers']);


            $res = Personnel::create($validateData);
            $token = $res->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'data' => $res,
                'access_token' => $token,
                'token_type' => 'Bearer',
                'message' => 'Personnel créé avec succès'
            ], 201);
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
            $personnel = Personnel::findOrFail($id);

            return response()->json([
                'message' => 'Personnel récupéré avec succès',
                'data' => $personnel
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Personnel non trouvé'
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            // Trouver le personnel à mettre à jour
            $personnel = Personnel::findOrFail($id);

            // Validation des données
            $validateData = $request->validate([
                "code_pers" => [
                    "sometimes",
                    "min:3",
                    "string",
                ],
                "nom_pers" => "sometimes|min:2|string",
                "prenom_pers" => "sometimes|min:2|string",
                "sexe_pers" => [
                    "sometimes",
                    Rule::in(["M", "F"])
                ],
                "phone_pers" => "sometimes|min:8|string",
                "login_pers" => [
                    "sometimes",
                    "email",
                ],
                "pwd_pers" => "sometimes|min:5|string",
                "type_pers" => [
                    "sometimes",
                    "min:5",
                    Rule::in(["ENSEIGNANT", "RESPONSABLE ACADEMIQUE", "RESPONSABLE DISCIPLINE"])
                ]
            ]);

            $validateData['pwd_pers'] = Hash::make($request->pwd_pers);
            // Mise à jour du personnel
            $personnel->update($validateData);

            // Retourner la réponse avec les données mises à jour
            return response()->json([
                'message' => 'Personnel mis à jour avec succès',
                'data' => $personnel
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Personnel non trouvé'
            ], 404);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);

        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $personnel = Personnel::findOrFail($id);
            $personnel->delete(); // Suppression douce

            return response()->json([
                'message' => 'Personnel supprimé avec succès'
            ], 200);

        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Personnel non trouvé : ' . $mnfe->getMessage()
            ], 404);

        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur lors de la suppression : ' . $th->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ec;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Throwable;

class EcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ecs = ec::all();
        return response()->json($ecs, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $validatedData = $request->validate([
                'code_ec' => 'string|unique:ec,code_ec',
                'label_ec' => 'required|min:5|string',
                'desc_ec' => 'nullable|string',
                'nbh_ec' => 'required|integer',
                'nbc_ec' => 'required|integer',
                'code_ue' => 'required|exists:ue,code_ue'
            ]);
            $res = ec::create($validatedData);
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
    public function show(string $ec)
    {
        try {
            $ecs = ec::findOrFail($ec);

            return response()->json([
                'message' => 'Ec affiché ' . $ecs
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Ec non existant ' . $mnfe->getMessage()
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
    public function update(Request $request, string $ec)
    {
        try {
            $ecs = ec::findOrFail($ec);
            $validateData = $request->validate([
                'code_ec' => 'required|string',
                'label_ec' => 'required|min:5|string',
                'desc_ec' => 'nullable|string',
                'nbh_ec' => 'required|integer',
                'nbc_ec' => 'required|integer',
                'code_ue' => 'required|exists:ue,code_ue'
            ]);

            $ecs->update($validateData);
            return response()->json([
                'message' => 'Ec mis à jour avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Ec non existant ' . $mnfe->getMessage()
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
    public function destroy(ec $ec)
    {
        //
        try {
            $ec = ec::firstOrFail($ec);
            $ec->delete();
            return response()->json([
                'message' => 'EC supprimé avec succès'
            ], 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\salle;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::all();
        return response()->json($salles, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validateData = $request->validate([
                "num_salle" => "required|min:2|string|unique:salle,num_salle",
                "contenance" => "required|min:2|integer",
                "statut" => [
                    "required",
                    "min:2",
                    Rule::in(['DISPONIBLE', "NON DISPONIBLE"])
                ]
            ]);
            $res = Salle::create($validateData);
            return response()->json([
                'message' => $res,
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
            $salle = salle::findOrFail($id);

            return response()->json([
                'message' => 'Salle récupérée avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Salle non existente' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Problème serveur' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $salle = salle::findOrFail($id);
            $validateData = $request->validate([
                "num_salle" => "required|min:2|string",
                "contenance" => "required|min:2|integer",
                "statut" => [
                    "required",
                    Rule::in(['DISPONIBLE', "NON DISPONIBLE"])
                ]
            ]);

            $salle->update($validateData);

            return response()->json([
                'message' => 'Salle mise à jour avec succès'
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
    public function destroy(string $id)
    {
        try {
            $personnel = salle::findOrFail($id);
            $personnel->delete();

            return response()->json([
                'message' => 'Salle supprimée avec succès'
            ], 200);
        } catch (ModelNotFoundException $mnfe) {
            return response()->json([
                'message' => 'Salle non trouvée' . $mnfe->getMessage()
            ], 404);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur lors de la suppression' . $th->getMessage()
            ], 500);
        }
    }

    public function getAvailableSalles()
    {
        try {
            $salles = Salle::where('statut', 'DISPONIBLE')->get();
            return response()->json($salles, 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur ' . $th->getMessage()
            ], 500);
        }
    }

    public function getUnavailableSalles()
    {
        try {
            $salles = Salle::where('statut', 'NON DISPONIBLE')->get();
            return response()->json($salles, 200);
        } catch (Throwable $th) {
            return response()->json([
                'message' => 'Erreur ' . $th->getMessage()
            ], 500);
        }
    }

    public function downloadPdf()
    {
        $salles = Salle::all();
        // Generate PDF using a library like Dompdf
        $pdf = Pdf::loadView('pdf.salles', ['salles' => $salles]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->download('salles_' .date('Y-m-d_H-i-s'). '.pdf');
    }

    public function viewPdf()
    {
        $salles = Salle::all();
        $pdf = Pdf::loadView('pdf.salles', ['salles' => $salles]);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->stream('salles.pdf');
    }
}

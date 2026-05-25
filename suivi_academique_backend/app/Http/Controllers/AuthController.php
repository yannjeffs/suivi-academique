<?php

namespace App\Http\Controllers;

use App\Mail\LoginNotification;
use App\Models\Personnel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class AuthController extends Controller
{
    public function register(Request $request)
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
                "pwd_pers" => "required|min:5|string|confirmed",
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

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "login_pers" => "required|email",
            "pwd_pers" => "required|min:5|string",
        ]);

        $personnel = Personnel::where('login_pers', $credentials['login_pers'])->first();
        if (!$personnel || !Hash::check($credentials['pwd_pers'], $personnel->pwd_pers))
            return response()->json(['message' => 'Invalid login or password'], 401);

        $old_token = DB::table('personal_access_tokens')->where('tokenable_id', $personnel->plainTextToken);
        if($old_token->count() > 0)
            DB::table('personal_access_tokens')->delete($old_token->get('id'));
        $expiration = Carbon::now()->addDays(1);
        $token = $personnel->createToken('user_token', ['*'], $expiration)->plainTextToken;

        $loginTime = now()->format('d/m/Y à H:i:s');
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();
        try {
            Mail::to($personnel->login_pers)->send(new LoginNotification($personnel, $loginTime, $ipAddress, $userAgent));
        } catch (\Exception $e) {
            Log::error('Erreur envoi email de connexion: ' . $e->getMessage());
            // On continue même si l'email échoue
        }
        return response()->json([
            'personnel' => $personnel,
            'access_token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function logout(Request $request) {
        $request->personnel()->currentAccessToken()->delete();
        return response()->json([
            'message '=> 'Logged out successfully'
        ], 200);
    }
}

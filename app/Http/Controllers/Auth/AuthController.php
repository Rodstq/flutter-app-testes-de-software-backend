<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log; 
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login(Request $request)
    {   

        try{

            // 2. Log para depuração (opcional, mas útil)
            // Isso aparecerá no arquivo storage/logs/laravel.log
            Log::info('Tentativa de login para o email: ' . $request->email);
    
            $request->validate([
                'email' => 'required',
                'password' => 'required',
            ]);
    
            $user = User::where('email', $request->email)->first();
    
            // dd(Hash::make($request->password));
    
            if (! $user || ! Hash::check($request->password, $user->password)) {
                throw ValidationException::withMessages([
                    'email' => ['As credenciais fornecidas estão incorretas.'],
                ]);
            }
    
            $token = $user->createToken('auth_token')->plainTextToken;
    
            return response()->json([
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ]);
        } catch (ValidationException $e){
            Log::error('Erro no login: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'As credenciais fornecidas estão incorretas.',
                // Em produção, não envie $e->getMessage() para o front por segurança
                'debug_error' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);            
        } catch (\Exception $e){
            Log::error('Erro no login: ' . $e->getMessage());
            
            return response()->json([
                'message' => 'Ocorreu um erro interno no servidor.',
                // Em produção, não envie $e->getMessage() para o front por segurança
                'debug_error' => env('APP_DEBUG') ? $e->getMessage() : null
            ], 500);            
        }
    }
}



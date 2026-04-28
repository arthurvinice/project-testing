<?php

namespace App\Http\Middleware;

use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Throwable;

class EnsureTokenIsValid
{
    public function handle(Request $request, Closure $next): mixed
    {
        // 1. Extrai o token do header Authorization: Bearer <token>
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Token não fornecido.'], 401);
        }

        try {
            // 2. Decodifica e valida o token (expiration é verificada automaticamente)
            $decoded = JWT::decode(
                $token,
                new Key(config('app.key'), 'HS256')
            );

            // 3. Injeta o ID do usuário na requisição para uso nos controllers
            $request->merge(['auth_user_id' => $decoded->sub]);

        } catch (Throwable) {
            return response()->json(['message' => 'Token inválido ou expirado.'], 401);
        }

        // 4. Passa para o próximo middleware ou controller
        return $next($request);
    }
}
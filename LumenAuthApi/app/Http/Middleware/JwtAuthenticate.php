<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Response;
use Tymon\JwtAuth\Facades\JwtAuth;
use Tymon\JwtAuth\Exceptions\JwtException;

class JwtAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        try {
            // Obtener el token del header Authorization: Bearer <token>
            if (!$token = JwtAuth::getToken()) {
                return response()->json(
                    ['error' => 'Token not provided', 'code' => Response::HTTP_UNAUTHORIZED],
                    Response::HTTP_UNAUTHORIZED
                );
            }

            // Validar el token
            if (!JwtAuth::parseToken()->authenticate()) {
                return response()->json(
                    ['error' => 'User not found', 'code' => Response::HTTP_UNAUTHORIZED],
                    Response::HTTP_UNAUTHORIZED
                );
            }
        } catch (JwtException $e) {
            return response()->json(
                ['error' => 'Invalid token', 'code' => Response::HTTP_UNAUTHORIZED],
                Response::HTTP_UNAUTHORIZED
            );
        } catch (\Exception $e) {
            return response()->json(
                ['error' => 'Unauthorized', 'code' => Response::HTTP_UNAUTHORIZED],
                Response::HTTP_UNAUTHORIZED
            );
        }

        return $next($request);
    }
}
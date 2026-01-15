<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponser;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    use ApiResponser;

    public $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        return $this->authService->register($request->all());
    }

    public function login(Request $request)
    {
        return $this->authService->login($request->all());
    }

    public function me(Request $request)
    {
        $token = $this->getTokenFromRequest($request);
        return $this->authService->getMe($token);
    }

    public function refresh(Request $request)
    {
        $token = $this->getTokenFromRequest($request);
        return $this->authService->refresh($token);
    }

    public function logout(Request $request)
    {
        $token = $this->getTokenFromRequest($request);
        return $this->authService->logout($token);
    }

    private function getTokenFromRequest(Request $request)
    {
        $token = $request->bearerToken();
        if (!$token) {
            return $this->errorResponse('Token not provided', Response::HTTP_UNAUTHORIZED);
        }
        return $token;
    }
}
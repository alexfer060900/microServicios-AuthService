<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class AuthService
{
    use ConsumesExternalService;

    public $baseUri;
    public $secret;

    public function __construct()
    {
        $this->baseUri = env('AUTH_SERVICE_BASE_URL');
        $this->secret = env('AUTH_SERVICE_SECRET');
        
        if (empty($this->baseUri)) {
            throw new \RuntimeException('AUTH_SERVICE_BASE_URL is not configured in .env file');
        }
    }

    public function register($data)
    {
        return $this->performRequest('POST', '/auth/register', $data);
    }

    public function login($data)
    {
        return $this->performRequest('POST', '/auth/login', $data);
    }

    public function getMe($token)
    {
        $headers = ['Authorization' => "Bearer $token"];
        return $this->performRequest('GET', '/auth/me', [], $headers);
    }

    public function refresh($token)
    {
        $headers = ['Authorization' => "Bearer $token"];
        return $this->performRequest('POST', '/auth/refresh', [], $headers);
    }

    public function logout($token)
    {
        $headers = ['Authorization' => "Bearer $token"];
        return $this->performRequest('POST', '/auth/logout', [], $headers);
    }
}
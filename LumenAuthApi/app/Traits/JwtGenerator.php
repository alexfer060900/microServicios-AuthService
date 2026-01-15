<?php

namespace App\Traits;

use Tymon\JwtAuth\Facades\JwtAuth;

trait JwtGenerator
{
    /**
     * Generate a JWT token for a user
     *
     * @param \App\User $user
     * @return string
     */
    public function generateToken($user)
    {
        try {
            if (!$token = JwtAuth::fromUser($user)) {
                return null;
            }
            return $token;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get authenticated user from token
     *
     * @return \App\User|null
     */
    public function getAuthenticatedUser()
    {
        try {
            if (!$user = JwtAuth::parseToken()->authenticate()) {
                return null;
            }
            return $user;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Refresh a JWT token
     *
     * @return string|null
     */
    public function refreshToken()
    {
        try {
            if (!$token = JwtAuth::parseToken()->refresh()) {
                return null;
            }
            return $token;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Invalidate a token
     *
     * @return bool
     */
    public function invalidateToken()
    {
        try {
            JwtAuth::parseToken()->invalidate();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
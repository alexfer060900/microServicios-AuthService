<?php

namespace App\Services;

use App\Traits\ConsumesExternalService;

class UserService
{
    use ConsumesExternalService;

    /**
     * The base uri to be used to consume the users service
     * @var string
     */
    public $baseUri;

    /**
     * The secret to be used to consume the users service
     * @var string
     */
    public $secret;

    public function __construct()
    {
        $this->baseUri = env('USERS_SERVICE_BASE_URL');
        $this->secret = env('USERS_SERVICE_SECRET');
    }

    /**
     * Get a user from the users service
     * @param int $user
     * @return array
     */
    public function obtainUser($user)
    {
        return $this->performRequest('GET', "/users/{$user}");
    }

    /**
     * Get user by email from the users service
     * @param string $email
     * @return array
     */
    public function obtainUserByEmail($email)
    {
        return $this->performRequest('GET', "/users/email/{$email}");
    }
}
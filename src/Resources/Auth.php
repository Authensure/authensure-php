<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Auth extends BaseResource
{
    public function login(string $email, string $password): array
    {
        return $this->http->post('/auth/login', [
            'email' => $email,
            'password' => $password,
        ]);
    }

    public function register(string $email, string $password, string $name): array
    {
        return $this->http->post('/auth/register', [
            'email' => $email,
            'password' => $password,
            'name' => $name,
        ]);
    }

    public function refreshToken(string $refreshToken): array
    {
        return $this->http->post('/auth/refresh', [
            'refreshToken' => $refreshToken,
        ]);
    }

    public function logout(): array
    {
        return $this->http->post('/auth/logout');
    }

    public function forgotPassword(string $email): array
    {
        return $this->http->post('/auth/forgot-password', [
            'email' => $email,
        ]);
    }

    public function resetPassword(string $token, string $password): array
    {
        return $this->http->post('/auth/reset-password', [
            'token' => $token,
            'password' => $password,
        ]);
    }

    public function verifyEmail(string $token): array
    {
        return $this->http->post('/auth/verify-email', [
            'token' => $token,
        ]);
    }

    public function resendVerification(string $email): array
    {
        return $this->http->post('/auth/resend-verification', [
            'email' => $email,
        ]);
    }
}

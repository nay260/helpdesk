<?php

namespace App\Services;

use App\Repositories\PdoUserRepository;

class AuthService
{
    private PdoUserRepository $userRepository;

    public function __construct(PdoUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function login(string $email, string $password): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if ($user === null) {
            return false;
        }

        if (!password_verify($password, $user["password"])) {
            return false;
        }

        session_start();

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_role"] = $user["role"];

        return true;
    }

    public function logout(): void
    {
        session_start();

        session_unset();

        session_destroy();
    }
}

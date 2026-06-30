<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\ChatwootIdentityService;

class UserController
{
    public function store(): void
    {
        $input = json_decode(file_get_contents('php://input'), true);

        if (empty($input['name']) || empty($input['role_id']) || empty($input['rumah_sakit_id'])) {
            http_response_code(422);
            echo json_encode(['error' => 'Nama, role_id, dan rumah_sakit_id wajib diisi']);
            return;
        }

        $user = User::create($input);
        $identifierHash = ChatwootIdentityService::generateHash($user['identifier']);

        echo json_encode([
            'identifier' => $user['identifier'],
            'identifier_hash' => $identifierHash,
            'role_name' => User::findRoleName((int) $input['role_id']),
            'rumah_sakit_name' => User::findRumahSakitName((int) $input['rumah_sakit_id']),
        ]);
    }

    public function roles(): void
    {
        echo json_encode(User::allRoles());
    }

    public function rumahSakit(): void
    {
        echo json_encode(User::allRumahSakit());
    }
}

<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;

class AccessController extends BaseApiController
{
    public function userArea(): ResponseInterface
    {
        $user = $this->currentUser();

        return $this->success([
            'message' => 'User area access granted.',
            'user'    => [
                'id'     => $user?->id,
                'groups' => $user?->getGroups() ?? [],
            ],
        ]);
    }

    public function adminArea(): ResponseInterface
    {
        $user = $this->currentUser();

        return $this->success([
            'message' => 'Admin area access granted.',
            'user'    => [
                'id'     => $user?->id,
                'groups' => $user?->getGroups() ?? [],
            ],
        ]);
    }

    public function superAdminArea(): ResponseInterface
    {
        $user = $this->currentUser();

        return $this->success([
            'message' => 'Superadmin area access granted.',
            'user'    => [
                'id'     => $user?->id,
                'groups' => $user?->getGroups() ?? [],
            ],
        ]);
    }
}


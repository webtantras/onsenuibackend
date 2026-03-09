<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;

class RoleController extends BaseApiController
{
    public function assignRole(): ResponseInterface
    {
        $data = $this->requestData();

        $rules = [
            'user_id' => 'required|integer',
            'group'   => 'required|string',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->fail('Validation failed.', ResponseInterface::HTTP_UNPROCESSABLE_ENTITY, $this->validator->getErrors());
        }

        $group = strtolower(trim((string) $data['group']));
        $valid = array_keys(setting('AuthGroups.groups'));
        if (! in_array($group, $valid, true)) {
            return $this->fail('Unknown group.', ResponseInterface::HTTP_UNPROCESSABLE_ENTITY);
        }

        $users = $this->userProvider();
        $user  = $users->findById((int) $data['user_id']);
        if ($user === null) {
            return $this->fail('User not found.', ResponseInterface::HTTP_NOT_FOUND);
        }

        $user->syncGroups($group);

        return $this->success([
            'message' => 'Role updated successfully.',
            'user'    => [
                'id'     => $user->id,
                'email'  => $user->email,
                'groups' => $user->getGroups() ?? [],
            ],
        ]);
    }

    protected function userProvider(): UserModel
    {
        $provider = model(setting('Auth.userProvider'));
        assert($provider instanceof UserModel);

        return $provider;
    }
}


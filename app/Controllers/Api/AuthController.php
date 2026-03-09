<?php

namespace App\Controllers\Api;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Exceptions\ValidationException;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Validation\ValidationRules;

class AuthController extends BaseApiController
{
    public function register(): ResponseInterface
    {
        if (! setting('Auth.allowRegistration')) {
            return $this->fail('Registration is disabled.', ResponseInterface::HTTP_FORBIDDEN);
        }

        $data  = $this->requestData();
        $rules = (new ValidationRules())->getRegistrationRules();

        if (! $this->validateData($data, $rules, [], config('Auth')->DBGroup)) {
            return $this->fail('Validation failed.', ResponseInterface::HTTP_UNPROCESSABLE_ENTITY, $this->validator->getErrors());
        }

        $users = $this->userProvider();
        $user  = $users->createNewUser($data);

        if ($user->username === null) {
            $user->username = null;
        }

        try {
            $users->save($user);
        } catch (ValidationException) {
            return $this->fail('Validation failed.', ResponseInterface::HTTP_UNPROCESSABLE_ENTITY, $users->errors());
        }

        $user = $users->findById($users->getInsertID());
        $users->addToDefaultGroup($user);
        $user->activate();

        $tokenName = $data['token_name'] ?? 'web-client';
        $token     = $user->generateAccessToken($tokenName, ['*']);

        return $this->success([
            'message' => 'Registered successfully.',
            'token'   => $token->raw_token,
            'user'    => $this->userPayload($user),
        ], ResponseInterface::HTTP_CREATED);
    }

    public function login(): ResponseInterface
    {
        $data = $this->requestData();

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->fail('Validation failed.', ResponseInterface::HTTP_UNPROCESSABLE_ENTITY, $this->validator->getErrors());
        }

        $result = auth('session')->attempt([
            'email'    => (string) $data['email'],
            'password' => (string) $data['password'],
        ]);

        if (! $result->isOK()) {
            return $this->fail($result->reason(), ResponseInterface::HTTP_UNAUTHORIZED);
        }

        $user = auth('session')->user();
        if ($user === null) {
            return $this->fail('Unable to resolve authenticated user.', ResponseInterface::HTTP_UNAUTHORIZED);
        }

        $tokenName = $data['token_name'] ?? 'web-client';
        $token     = $user->generateAccessToken($tokenName, ['*']);

        // This API is stateless for detached frontends.
        auth('session')->logout();

        return $this->success([
            'message' => 'Login successful.',
            'token'   => $token->raw_token,
            'user'    => $this->userPayload($user),
        ]);
    }

    public function me(): ResponseInterface
    {
        $user = $this->currentUser();
        if ($user === null) {
            return $this->fail('Unauthenticated.', ResponseInterface::HTTP_UNAUTHORIZED);
        }

        return $this->success([
            'user' => $this->userPayload($user),
        ]);
    }

    public function logout(): ResponseInterface
    {
        $user = $this->currentUser();
        if ($user === null) {
            return $this->fail('Unauthenticated.', ResponseInterface::HTTP_UNAUTHORIZED);
        }

        $authHeader = $this->request->getHeaderLine('Authorization');
        if (! str_starts_with($authHeader, 'Bearer ')) {
            return $this->fail('Missing Bearer token.', ResponseInterface::HTTP_BAD_REQUEST);
        }

        $rawToken = trim(substr($authHeader, 7));
        if ($rawToken === '') {
            return $this->fail('Invalid Bearer token.', ResponseInterface::HTTP_BAD_REQUEST);
        }

        $user->revokeAccessToken($rawToken);

        return $this->success([
            'message' => 'Logged out successfully.',
        ]);
    }

    protected function userProvider(): UserModel
    {
        $provider = model(setting('Auth.userProvider'));
        assert($provider instanceof UserModel);

        return $provider;
    }

    protected function userPayload(object $user): array
    {
        return [
            'id'          => $user->id,
            'email'       => $user->email,
            'username'    => $user->username,
            'groups'      => $user->getGroups() ?? [],
            'permissions' => $user->getPermissions() ?? [],
        ];
    }
}


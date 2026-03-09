<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Entities\User;

abstract class BaseApiController extends BaseController
{
    protected function requestData(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && $json !== []) {
            return $json;
        }

        return $this->request->getPost();
    }

    protected function currentUser(): ?User
    {
        $user = auth()->user();
        if ($user instanceof User) {
            return $user;
        }

        $user = auth('tokens')->user();

        return $user instanceof User ? $user : null;
    }

    protected function success(array $data, int $status = ResponseInterface::HTTP_OK): ResponseInterface
    {
        return $this->response->setStatusCode($status)->setJSON($data);
    }

    protected function fail(string $message, int $status = ResponseInterface::HTTP_BAD_REQUEST, array $errors = []): ResponseInterface
    {
        $payload = ['message' => $message];
        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        return $this->response->setStatusCode($status)->setJSON($payload);
    }
}

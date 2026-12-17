<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiIzin implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = auth()->user();

        foreach ($arguments ?? [] as $izin) {
            if ($user && $user->can($izin)) {
                return null; // lolos
            }
        }

        return service('response')
            ->setStatusCode(403)
            ->setJSON(['status' => 403, 'pesan' => 'Anda tidak memiliki izin.']);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
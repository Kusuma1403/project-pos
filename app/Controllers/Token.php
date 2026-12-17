<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Token extends BaseController
{
    public function index()
    {
        //
    }

    public function create()
    {
        $token = auth()->user()->generateAccessToken('api-' . date('YmdHis'));

        return redirect()->to('profil')->with('token', $token->raw_token);
    }
}

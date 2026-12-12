<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Profil extends BaseController
{
    public function index()
    {
        return view('profil/index', [
            'title' => 'Profil Pengguna',
            'user' => auth()->user(),
        ]);
    }
}

<?php

namespace App\Controllers;

use App\Models\MRegistrasi;
use CodeIgniter\RESTful\ResourceController;

class RegistrasiController extends ResourceController
{
    protected $format = 'json';

    public function registrasi()
    {
        $password = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);

        $data = [
            'nama'     => $this->request->getVar('nama'),
            'email'    => $this->request->getVar('email'),
            'password' => $password,
        ];

        $model = new MRegistrasi();
        $model->save($data);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Registrasi berhasil',
            'data'    => [
                'nama'  => $data['nama'],
                'email' => $data['email'],
                // password jangan dikirim balik, demi keamanan
            ]
        ]);
    }
}

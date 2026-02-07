<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NamaController extends Controller
{
    public function tampilkanNama()
    {
        $data = [
            'nama'     => 'Achmad Ramadhani',
            'jurusan'  => 'Teknologi Informasi',
            'prodi'    => 'Teknik Informatika',
            'golongan' => 'F',
            'nim'      => 'E41242354' 
        ];

        return view('welcome', $data);
    }
}
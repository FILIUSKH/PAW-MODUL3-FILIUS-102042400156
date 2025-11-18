<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use stdClass;

class MahasiswaController extends Controller
{
    public function index()
    {
        // ==================2==================
        // - Buat object mahasiswa dengan data dummy (nama, nim, email, jurusan, fakultas, foto)
        
        $mahasiswa = new stdClass();
        $mahasiswa->nama = "Filius Kristo Harefa";
        $mahasiswa->nim = "102042400156";
        $mahasiswa->email = "Filiushareva@gmail.com";
        $mahasiswa->jurusan = "Sistem Informasi";
        $mahasiswa->fakultas = "Fakultas Rekayasa Industri";
        $mahasiswa->foto = "https://i.imghippo.com/files/phOh6415Th.jpg"; // URL foto placeholder

        // - Kirim object tersebut ke view 'profil'
        
        return view('profil', ['mahasiswa' => $mahasiswa]);
    }
}
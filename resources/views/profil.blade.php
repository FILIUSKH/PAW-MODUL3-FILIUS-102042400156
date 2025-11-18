@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">Data Profil Mahasiswa</h3>
                </div>
                <div class="card-body">
                    
                    <!-- ==================4================== -->
                    <!-- Tampilkan foto dari object mahasiswa -->
                    <div class="mb-4 text-center"> 
                        <img src="{{ $mahasiswa->foto }}" alt="Foto Profil" class="img-thumbnail rounded-circle" width="150
                        ">
                    </div>
                    <!-- ==================5================== -->
                    <!-- Tampilkan data mahasiswa dalam bentuk tabel -->
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th width="30%">Nama</th>
                                <td>{{ $mahasiswa->nama }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>{{ $mahasiswa->nim }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $mahasiswa->email }}</td>
                            </tr>
                            <tr>
                                <th>Jurusan</th>
                                <td>{{ $mahasiswa->jurusan }}</td>
                            </tr>
                            <tr>
                                <th>Fakultas</th>
                                <td>{{ $mahasiswa->fakultas }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="text-center mt-4">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
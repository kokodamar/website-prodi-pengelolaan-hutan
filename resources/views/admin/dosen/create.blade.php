@extends('layouts.dashboard')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Tambah Dosen</h4>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('admin.dosen.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label"><h5>Nama</h5></label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>

                    <div class="mb-3">
                        <label for="nip" class="form-label"><h5>NIP</h5></label>
                        <input type="text" class="form-control" id="nip" name="nip" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label"><h5>Email</h5></label>
                        <input type="email" class="form-control" id="email" name="email" >
                    </div>
                    <div class="mb-3">
                        <label for="bidang" class="form-label"><h5>Bidang</h5></label>
                        <input type="text" class="form-control" id="bidang" name="bidang" >
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><h5>Foto<h/5></label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                    </div>

                    <!-- Jenjang Pendidikan -->
                    <h5>Riwayat Pendidikan</h5>
                    <div id="pendidikan-container">
                        <div class="mb-3">
                            <input type="text" name="pendidikan_jenjang[]" class="form-control mb-1" placeholder="Jenjang Pendidikan (S1, S2, S3)">
                            <input type="text" name="pendidikan_institusi[]" class="form-control mb-1" placeholder="Nama Universitas">
                            <input type="text" name="pendidikan_gelar_akademik[]" class="form-control mb-1" placeholder="Gelar Akademik">
                            <input type="number" name="pendidikan_tahun[]" class="form-control" placeholder="Tahun Lulus">
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addEducation()">+ Tambah Riwayat Pendidikan</button>

                    <hr>
                    <h5>Publikasi</h5>
                    <div id="publikasi-container">
                        <div class="mb-3">
                            <input type="text" name="publikasi_judul[]" class="form-control mb-1" placeholder="Judul Publikasi">
                            <input type="url" name="publikasi_link[]" class="form-control" placeholder="Link Publikasi">
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addPublication()">+ Tambah Publikasi</button>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="{{ route('admin.dosen.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection


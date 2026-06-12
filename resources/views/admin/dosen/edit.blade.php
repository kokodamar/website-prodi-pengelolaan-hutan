@extends('layouts.dashboard')
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Edit Dosen</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.dosen.update', $dosen->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama" class="form-label"><h5>Nama</h5></label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ $dosen->nama }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nip" class="form-label"><h5>NIP</h5></label>
                        <input type="text" class="form-control" id="nip" name="nip" value="{{ $dosen->nip }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label"><h5>Email</h5></label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ $dosen->email }}">
                    </div>
                    <div class="mb-3">
                        <label for="bidang" class="form-label"><h5>Bidang</h5></label>
                        <input type="text" class="form-control" id="bidang" name="bidang" value="{{ $dosen->bidang }}">
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label"><h5>Foto</h5></label>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                        @if($dosen->foto)
                            <img src="{{ Storage::url($dosen->foto) }}" width="150" class="mt-2">
                        @endif
                    </div>
                    <h5>Pendidikan</h5>
                    <div id="pendidikan-container">
                        @foreach($dosen->riwayatPendidikan as $i => $pendidikan)
                            <div class="mb-3">
                                <input type="text" name="pendidikan_jenjang[]" class="form-control mb-1" placeholder="Jenjang Pendidikan (S1, S2, S3)" value="{{ $pendidikan->jenjang }}" >
                                <input type="text" name="pendidikan_institusi[]" class="form-control mb-1" placeholder="Nama Universitas" value="{{ $pendidikan->institusi }}" >
                                <input type="text" name="pendidikan_gelar_akademik[]" class="form-control mb-1" placeholder="Gelar Akademik" value="{{ $pendidikan->gelar_akademik }}" >
                                <input type="number" name="pendidikan_tahun[]" class="form-control" placeholder="Tahun Lulus" value="{{ $pendidikan->tahun_lulus }}" >
                            </div>
                        @endforeach
                        <h5>+ Tambah Riwayat Pendidikan</h5>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addEducation()">+ Tambah Riwayat Pendidikan</button>
                    <hr>
                    <h5>Publikasi</h5>
                    <div id="publikasi-container">
                        @foreach($dosen->publikasi as $i => $pub)
                            <div class="mb-3">
                                <label for="publikasi_judul_{{ $i }}" class="form-label">Judul Publikasi {{ $i+1 }}</label>
                                <input type="text" class="form-control mb-1" id="publikasi_judul_{{ $i }}" name="publikasi_judul[]" value="{{ $pub->judul }}">
                                <label for="publikasi_link_{{ $i }}" class="form-label">Link Publikasi {{ $i+1 }}</label>
                                <input type="url" class="form-control" id="publikasi_link_{{ $i }}" name="publikasi_link[]" value="{{ $pub->link }}">
                            </div>
                        @endforeach
                        <div class="mb-3">
                            <label for="new_publikasi_judul" class="form-label">Judul Publikasi Baru</label>
                            <input type="text" class="form-control mb-1" id="new_publikasi_judul" name="publikasi_judul[]">
                            <label for="new_publikasi_link" class="form-label">Link Publikasi Baru</label>
                            <input type="url" class="form-control" id="new_publikasi_link" name="publikasi_link[]">
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mb-3" onclick="addPublication()">+ Tambah Publikasi</button>
                    
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.dosen.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

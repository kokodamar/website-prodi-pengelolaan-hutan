@extends('layouts.landing.index')

@section('content')

<div class="container mt-4">
    <!-- Profil Dosen -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    @if($dosen->foto)
                        <a href="#" data-bs-toggle="modal" data-bs-target="#fotoDosenModal">
                            <img src="{{ Storage::url($dosen->foto) }}" alt="Foto Dosen" class="img-fluid rounded shadow-sm foto-dosen">
                        </a>
                    @else
                        <img src="https://via.placeholder.com/200" alt="Foto Dosen" class="img-fluid rounded shadow-sm foto-dosen">
                    @endif
                </div>
                <div class="col-md-8">
                    <h2 class="card-title">{{ $dosen->nama }}</h2>
                    <hr>
                    <p class="mb-1"><strong><i class="bi bi-person-badge"></i> NIP:</strong> {{ $dosen->nip }}</p>
                    @if($dosen->email)
                        <p class="mb-1"><strong><i class="bi bi-envelope"></i> Email:</strong> <a href="mailto:{{ $dosen->email }}" class="text-decoration-none">{{ $dosen->email }}</a></p>
                    @endif
                    @if($dosen->bidang)
                        <p class="mb-0"><strong><i class="bi bi-briefcase"></i> Bidang:</strong> {{ $dosen->bidang }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk foto dosen -->
    <div class="modal fade" id="fotoDosenModal" tabindex="-1" aria-labelledby="fotoDosenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fotoDosenModalLabel">Foto Dosen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($dosen->foto)
                        <img src="{{ Storage::url($dosen->foto) }}" alt="Foto Dosen" class="img-fluid rounded shadow-sm foto-dosen-modal">
                    @else
                        <img src="https://via.placeholder.com/800x600" alt="Foto Dosen" class="img-fluid rounded shadow-sm foto-dosen-modal">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pendidikan -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title mb-0"><i class="bi bi-mortarboard"></i> Riwayat Pendidikan</h4>
        </div>
        <div class="card-body">
            @if($dosen->riwayatPendidikan->isEmpty())
                <p class="card-text">Riwayat pendidikan tidak tersedia.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($dosen->riwayatPendidikan as $pendidikan)
                        <li class="list-group-item">
                            <strong>{{ $pendidikan->tahun_lulus }}</strong> - {{ $pendidikan->jenjang }} - {{ $pendidikan->gelar_akademik }} - {{ $pendidikan->institusi }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Publikasi -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title mb-0"><i class="bi bi-file-earmark-text"></i> Publikasi</h4>
        </div>
        <div class="card-body">
            @if($dosen->publikasi->isEmpty())
                <p class="card-text">Publikasi tidak tersedia.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($dosen->publikasi as $publikasi)
                        <li class="list-group-item">
                            <a href="{{ $publikasi->link }}" target="_blank" class="text-decoration-none">
                                {{ $publikasi->judul }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection


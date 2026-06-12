@extends('layouts.landing.index')

@section('content')

<div class="container mt-4">
    <!-- Profil Alumni -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    @if($alumni->foto)
                        <a href="#" data-bs-toggle="modal" data-bs-target="#fotoAlumniModal">
                            <img src="{{ Storage::url($alumni->foto) }}" alt="Foto Alumni" class="img-fluid rounded shadow-sm foto-alumni">
                        </a>
                    @else
                        <img src="https://via.placeholder.com/200" alt="Foto Alumni" class="img-fluid rounded shadow-sm foto-alumni">
                    @endif
                </div>
                <div class="col-md-8">
                    <h2 class="card-title">{{ $alumni->nama }}</h2>
                    <hr>
                    <p class="mb-1"><strong><i class="bi bi-calendar"></i> Tahun Lulus:</strong> {{ $alumni->tahun_lulus }}</p>
                    @if($alumni->pekerjaan)
                        <p class="mb-1"><strong><i class="bi bi-briefcase"></i> Pekerjaan:</strong> {{ $alumni->pekerjaan }}</p>
                    @endif
                    @if($alumni->alamat)
                        <p class="mb-1"><strong><i class="bi bi-geo-alt"></i> Alamat:</strong> {{ $alumni->alamat }}</p>
                    @endif
                    @if($alumni->kontak)
                        <p class="mb-1"><strong><i class="bi bi-telephone"></i> Kontak:</strong> {{ $alumni->kontak }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk foto alumni -->
    <div class="modal fade" id="fotoAlumniModal" tabindex="-1" aria-labelledby="fotoAlumniModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="fotoAlumniModalLabel">Foto Alumni</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @if($alumni->foto)
                        <img src="{{ Storage::url($alumni->foto) }}" alt="Foto Alumni" class="img-fluid rounded shadow-sm foto-alumni-modal">
                    @else
                        <img src="https://via.placeholder.com/800x600" alt="Foto Alumni" class="img-fluid rounded shadow-sm foto-alumni-modal">
                    @endif
                </div>
            </div>
        </div>
    </div>


</div>
@endsection

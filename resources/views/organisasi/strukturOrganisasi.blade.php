@extends('layouts.landing.index')

@section('content')
<link href="{{ asset('assets/img/LogoPHH.png') }}" rel="icon">

<div class="container mx-auto p-4 md:p-6 lg:p-12 organisasi-container">
    <h1 class="organisasi-title">Struktur Organisasi Program Studi Pengolahan Hutan</h1>

    @if ($struktur->isNotEmpty())
        <div class="grid organisasi-grid">
            @foreach ($struktur->sortBy('created_at') as $item)
                <div class="card organisasi-card">
                    @if ($item->foto ?? false)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->jabatan }}" class="organisasi-img">
                    @else
                        <img src="{{ asset('assets/img/default.png') }}" alt="Default Image" class="organisasi-img">
                    @endif
                    <h2 class="organisasi-subtitle">{{ $item->jabatan }}</h2>
                    <p class="organisasi-name"><strong>{{ $item->nama }}</strong></p>
                    <p class="organisasi-nip">NIP: <strong>{{ $item->nip }}</strong></p>
                    <p class="organisasi-description">{{ $item->deskripsi }}</p>
                </div>
            @endforeach
        </div>
    @else
        <div class="grid organisasi-grid">
            <div class="card organisasi-card">
                <p class="text-center">Struktur organisasi belum tersedia. Silakan cek kembali nanti.</p>
            </div>
        </div>
    @endif
</div>
@endsection


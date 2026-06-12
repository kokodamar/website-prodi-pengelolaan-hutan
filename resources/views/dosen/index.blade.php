@extends('layouts.landing.index')

@section('content')
    <section id="team" class="team section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Daftar Dosen</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($dosens as $dosen)
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                        <div class="member">
                            <div class="member-img">
                                <img src="{{ $dosen->foto ? Storage::url($dosen->foto) : asset('images/default-avatar.png') }}" class="img-fluid" alt="">
                            </div>
                            <div class="member-info">
                                <h4>{{ $dosen->nama }}</h4>
                                <p>NIP: {{ $dosen->nip }}</p>
                                <a href="{{ route('dosen.detail', $dosen->id) }}">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection


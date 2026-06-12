@extends('layouts.landing.index')

@section('content')
    <section id="alumni" class="alumni section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2>Daftar Alumni</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($alumnis as $alumni)
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                        <div class="member alumni-member">
                            <div class="member-img">
                                <img src="{{ $alumni->foto ? Storage::url($alumni->foto) : asset('images/default-avatar.png') }}" class="img-fluid" alt="">
                            </div>
                            <div class="member-info">
                                <h4>{{ $alumni->nama }}</h4>
                                <p>Tahun Lulus: {{ $alumni->tahun_lulus }}</p>
                                @if($alumni->pekerjaan)
                                    <p>Pekerjaan: {{ $alumni->pekerjaan }}</p>
                                @endif
                                <a href="{{ route('alumni.show', $alumni->id) }}">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection

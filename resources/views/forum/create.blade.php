@extends('layouts.landing.index')

@section('title', 'Ajukan Pertanyaan')

@section('content')
<section id="forum-create" class="forum-create section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title">
                    <h2>Ajukan Pertanyaan</h2>
                    <p>Bagikan pertanyaan Anda tentang Program Studi Pengelolaan Hutan</p>
                </div>

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('forum.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="question" class="form-label">Pertanyaan</label>
                                <textarea class="form-control @error('question') is-invalid @enderror"
                                          id="question" name="question" rows="5"
                                          placeholder="Tuliskan pertanyaan Anda di sini..." required>{{ old('question') }}</textarea>
                                @error('question')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Kirim Pertanyaan</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('forum.index') }}" class="btn btn-secondary">Kembali ke Forum</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.landing.index')

@section('title', 'Forum Pertanyaan')

@section('content')
<section id="forum" class="forum section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h2>Forum Pertanyaan</h2>
                    <p>Tempat untuk bertanya dan berbagi pengetahuan tentang Program Studi Pengelolaan Hutan</p>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-lg-12 text-center">
                <a href="{{ route('forum.create') }}" class="btn btn-primary btn-lg px-4 py-3">
                    <i class="bi bi-plus-circle me-2"></i>Ajukan Pertanyaan
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            @forelse($questions as $question)
                <div class="col-lg-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('forum.show', $question) }}" class="text-decoration-none">
                                    {{ Str::limit($question->question, 100) }}
                                </a>
                            </h5>
                            <p class="card-text text-muted">
                                Oleh: {{ $question->name }} | {{ $question->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-lg-12">
                    <div class="text-center">
                        <p>Belum ada pertanyaan yang disetujui.</p>
                    </div>
                </div>
            @endforelse
        </div>

        {{ $questions->links() }}
    </div>
</section>
@endsection

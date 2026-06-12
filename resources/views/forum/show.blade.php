@extends('layouts.landing.index')

@section('title', 'Detail Pertanyaan')

@section('content')
<section id="forum-show" class="forum-show section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title">{{ $question->question }}</h2>
                        <p class="card-text text-muted">
                            Ditanyakan oleh: {{ $question->name }} | {{ $question->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                </div>

                @if($question->answer)
                    <div class="card mt-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-reply"></i> Jawaban Admin</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $question->answer }}</p>
                            <p class="card-text text-muted">
                            Dijawab oleh: {{ $question->answered_by }} | {{ $question->answered_at ? \Carbon\Carbon::parse($question->answered_at)->format('d M Y H:i') : 'N/A' }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="card mt-4">
                        <div class="card-body text-center">
                            <p class="text-muted">Pertanyaan ini belum dijawab oleh admin.</p>
                        </div>
                    </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('forum.index') }}" class="btn btn-secondary">Kembali ke Forum</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

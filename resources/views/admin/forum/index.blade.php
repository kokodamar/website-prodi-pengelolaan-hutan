@extends('layouts.dashboard')

@section('title', 'Kelola Forum Pertanyaan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Kelola Forum Pertanyaan</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pertanyaan</th>
                                <th>Pengguna</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($questions as $question)
                            <tr>
                                    <td>{{ $question->id }}</td>
                                    <td>
                                        <div>{{ Str::limit($question->question, 50) }}</div>
                                        @if($question->status == 'approved')
                                            <button type="button" class="btn btn-info btn-sm mt-1" data-bs-toggle="modal" data-bs-target="#answerModal{{ $question->id }}">
                                                <i class="fas fa-reply"></i> Jawab
                                            </button>
                                        @endif
                                    </td>
                                    <td>{{ $question->name }}</td>
                                    <td>
                                        @if($question->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($question->status == 'approved')
                                            <span class="badge badge-success">Disetujui</span>
                                        @else
                                            <span class="badge badge-danger">Ditolak</span>
                                        @endif
                                    </td>
                                    <td>{{ $question->created_at->format('d M Y') }}</td>
                                    <td>
                                        @if($question->status == 'pending')
                                            <form action="{{ route('admin.forum.approve', $question) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.forum.reject', $question) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-warning btn-sm">Tolak</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('admin.forum.destroy', $question) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pertanyaan ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal untuk jawab pertanyaan -->
                                <div class="modal fade" id="answerModal{{ $question->id }}" tabindex="-1" role="dialog" aria-labelledby="answerModalLabel{{ $question->id }}" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="answerModalLabel{{ $question->id }}">Jawab Pertanyaan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.forum.answer', $question) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="form-group">
                                                        <label for="answer">Jawaban:</label>
                                                        <textarea class="form-control" id="answer" name="answer" rows="5" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada pertanyaan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $questions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

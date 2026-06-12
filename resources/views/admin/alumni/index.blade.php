@extends('layouts.dashboard')
@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('failed'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('failed') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h3>Alumni</h3>
                    <a href="{{ route('admin.alumni.create') }}" class="btn btn-primary">Tambah</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Foto</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tahun Lulus</th>
                                    <th scope="col">Pekerjaan</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Kontak</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($alumnis as $alumni)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if($alumni->foto)
                                                <img src="{{ Storage::url($alumni->foto) }}" alt="Foto Alumni" width="50">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $alumni->nama }}</td>
                                        <td>{{ $alumni->tahun_lulus }}</td>
                                        <td>{{ $alumni->pekerjaan ?? '-' }}</td>
                                        <td>{{ $alumni->alamat ?? '-' }}</td>
                                        <td>{{ $alumni->kontak ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.alumni.edit', $alumni->id) }}" class="btn btn-warning">Ubah</a>
                                            <!-- DELETE ALUMNI BUTTON TRIGGER MODAL -->
                                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#alumni-delete-{{ $alumni->id }}">
                                                Hapus
                                            </button>
                                            <!-- DELETE ALUMNI MODAL -->
                                            <form action="{{ route('admin.alumni.delete', $alumni->id) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('delete')
                                                <div class="modal fade" id="alumni-delete-{{ $alumni->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Hapus Alumni</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Hapus Alumni {{ $alumni->nama }}?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

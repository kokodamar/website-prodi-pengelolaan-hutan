@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <h1 class="h3 mb-3">Dashboard</h1>
            <div class="card shadow-sm">
                <div class="card-header">
                    <h2 class="card-title" style="font-size: 28px; font-weight: 600;">Selamat Datang di Dashboard Admin Pengolahan Hutan</h2>
                    <p class="text-muted">Di halaman ini, Anda dapat mengelola status website serta memantau kegiatan terbaru dengan mudah dan efisien.</p>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white fw-bold">
                                    <i data-feather="sliders"></i> Alasan
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Kelola alasan dengan efektif dan terstruktur.</p>
                                    <a href="{{ route('admin.alasan.index') }}" class="btn btn-primary btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success h-100">
                                <div class="card-header bg-success text-white fw-bold">
                                    <i data-feather="rss"></i> Berita
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Pantau dan publikasikan berita terbaru secara profesional.</p>
                                    <a href="{{ route('admin.berita.index') }}" class="btn btn-success btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning h-100">
                                <div class="card-header bg-warning text-white fw-bold">
                                    <i data-feather="award"></i> Output Lulusan
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Periksa dan kelola data output lulusan secara akurat.</p>
                                    <a href="{{ route('admin.output-lulusan.index') }}" class="btn btn-warning btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-danger h-100">
                                <div class="card-header bg-danger text-white fw-bold">
                                    <i data-feather="users"></i> Dosen
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Kelola informasi dosen dengan mudah dan terpercaya.</p>
                                    <a href="{{ route('admin.dosen.index') }}" class="btn btn-danger btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info h-100">
                                <div class="card-header bg-info text-white fw-bold">
                                    <i data-feather="grid"></i> Struktur Organisasi
                                </div>
                                <div class="card-body">
                                    <p class="card-text">Kelola struktur organisasi secara efisien dan terorganisir.</p>
                                    <a href="{{ route('admin.organisasi.organisasi.index') }}" class="btn btn-info btn-sm">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


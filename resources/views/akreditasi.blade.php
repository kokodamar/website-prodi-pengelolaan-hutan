@extends('layouts.landing.index')

@section('content')
    <section class="akreditasi-section d-flex justify-content-center">
        <div class="container text-center">
            <div class="section-title">
                <h2>Akreditasi</h2>
                <img src="{{ asset('assets/img/foto-2.png') }}" class="akreditasi-img img-fluid" alt="Akreditasi Prodi">
                <p class="akreditasi-text">
                    <table class="table table-bordered akreditasi-table">
                        <thead>
                            <tr>
                                <th>Nama Program Studi</th>
                                <th>Akreditasi</th>
                                <th>SK BAN-PT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Program Studi Pengolahan Hutan (PH)</td>
                                <td>Baik Sekali</td>
                                <td>No. 4941/SK/BAN-PT/Ak.KP/D3/XI/2023</td>
                            </tr>
                        </tbody>
                    </table>
                </p>
            </div>
        </div>
    </section>
@endsection


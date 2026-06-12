@extends('layouts.landing.index')
@section('content')
<section id="lab" class="lab-section services section m-0 pt-4">
    <div class="container section-title pb-5" data-aos="fade-up">
        <h2 class="m-0 text-center">Fasilitas</h2>
    </div>
    <div class="container">
        <div class="row g-4 m-0 p-0 justify-content-center">
            <div class="col-lg-3 col-md-6 mx-auto my-5" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('fasilitas.silvikultur') }}">
                    <div class="service-item position-relative rounded-3 shadow-lg">
                        <img src="{{ asset('assets/img/lab2.jpg') }}" alt="Laboratorium silvikultur" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                        <div class="service-info bg-white rounded-3 p-3">
                            <h3 class="text-primary">Laboratorium silvikultur</h3>
                            <p class="text-secondary">Melakukan analisis sifat fisik dan mekanik kayu, termasuk analisis <strong>densitas</strong>, <strong>kekuatan tarik</strong>, <strong>kekuatan tekan</strong>, <strong>kekuatan geser</strong>, dan lain-lain.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mx-auto my-5" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('fasilitas.perencanaan') }}">
                    <div class="service-item position-relative rounded-3 shadow-lg">
                        <img src="{{ asset('assets/img/lab3.jpg') }}" alt="Laboratorium perencanaan" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                        <div class="service-info bg-white rounded-3 p-3">
                            <h3 class="text-primary">Laboratorium perencanaan</h3>
                            <p class="text-secondary">Melakukan analisis sifat fisik dan mekanik kayu, termasuk analisis <strong>densitas</strong>, <strong>kekuatan tarik</strong>, <strong>kekuatan tekan</strong>, <strong>kekuatan geser</strong>, dan lain-lain.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mx-auto my-5" data-aos="fade-up" data-aos-delay="300">
                <a href="{{ route('fasilitas.tanahdanair') }}">
                    <div class="service-item position-relative rounded-3 shadow-lg">
                        <img src="{{ asset('assets/img/lab1.jpg') }}" alt="Laboratorium tanah dan air" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                        <div class="service-info bg-white rounded-3 p-3">
                            <h3 class="text-primary">Laboratorium tanah dan air</h3>
                            <p class="text-secondary">Melakukan analisis sifat fisik dan mekanik kayu, termasuk analisis <strong>densitas</strong>, <strong>kekuatan tarik</strong>, <strong>kekuatan tekan</strong>, <strong>kekuatan geser</strong>, dan lain-lain.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6 mx-auto my-5" data-aos="fade-up" data-aos-delay="400">
                <a href="{{ route('fasilitas.Dendrologi') }}">
                    <div class="service-item position-relative rounded-3 shadow-lg">
                        <img src="{{ asset('assets/img/lab4.jpg') }}" alt="Laboratorium Dendrologi" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                        <div class="service-info bg-white rounded-3 p-3">
                            <h3 class="text-primary">Laboratorium Dendrologi</h3>
                            <p class="text-secondary">Melakukan analisis sifat fisik dan mekanik hasil hutan non kayu, termasuk analisis <strong>densitas</strong>, <strong>kekuatan tarik</strong>, <strong>kekuatan tekan</strong>, <strong>kekuatan geser</strong>, dan lain-lain.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="ccol-lg-3 col-md-3" data-aos="fade-up" data-aos-delay="500">
                <a href="{{ route('fasilitas.sosialdanekologi') }}">
                    <div class="service-item position-relative rounded-3 shadow-lg">
                        <img src="{{ asset('assets/img/lab4-2.jpg') }}" alt="Laboratorium Sosial dan Ekologi" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                        <div class="service-info bg-white rounded-3 p-3">
                            <h3 class="text-primary">Laboratorium Sosial dan Ekologi</h3>
                            <p class="text-secondary"> Melakukan kajian sosial masyarakat dan ekologi hutan, termasuk analisis interaksi manusia dengan lingkungan, keberlanjutan sumber daya alam, serta dampak aktivitas kehutanan.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="600">
                 <a href="{{ route('fasilitas.konservasi') }}">
                     <div class="service-item position-relative rounded-3 shadow-lg">
                         <img src="{{ asset('assets/img/lab2-1.jpg') }}" alt="Laboratorium konservasi" class="img-fluid w-100 h-auto rounded-3" style="max-height: 20rem; object-fit: cover;">
                         <div class="service-info bg-white rounded-3 p-3">
                             <h3 class="text-primary">Laboratorium konservasi</h3>
                             <p class="text-secondary">Melakukan kajian sosial masyarakat dan ekologi hutan, termasuk analisis interaksi manusia dengan lingkungan, keberlanjutan sumber daya alam, serta dampak aktivitas kehutanan.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

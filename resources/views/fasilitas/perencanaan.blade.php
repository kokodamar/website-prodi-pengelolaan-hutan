@extends('layouts.landing.index')

@section('content')
    <section id="lab" class="lab-section services section m-0 pt-4">
        <div class="container section-title pb-5" data-aos="fade-up">
            <h2 class="m-0">Laboratorium perencanaan</h2>
        </div>
        <div class="container">
            <div class="row g-4 m-0 p-0">
                <div class="col-lg-12 mx-auto" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item position-relative text-decoration-none">
                        <img src="{{ asset('assets/img/lab3.jpg') }}" alt="Laboratorium perencanaan" class="img-fluid w-100 h-100">
                    </div>
                </div>
                <div class="col-lg-12 mx-auto" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item position-relative text-decoration-none">
                        <img src="{{ asset('assets/img/lab3-1.jpg') }}" alt="Laboratorium perencanaan" class="img-fluid w-100 h-100">
                    </div>
                </div>
                
                <div class="col-lg-12 mx-auto mt-4" style="margin-bottom: 4rem;"></div>
                    <p class="mt-3"><strong>Laboratorium perencanaan</strong> melakukan analisis sifat fisik dan mekanik kayu, termasuk analisis <strong>densitas</strong>, <strong>kekuatan tarik</strong>, <strong>kekuatan tekan</strong>, <strong>kekuatan geser</strong>, dan lain-lain. Laboratorium ini juga melakukan analisis kualitas kayu berdasarkan standar <strong>SNI</strong> dan <strong>ASTM</strong>. Analisis yang dilakukan di laboratorium ini dapat membantu <strong>meningkatkan kualitas produk kayu</strong> dan <strong>meningkatkan keamanan dalam penggunaan produk kayu</strong>.</p>
            </div>
        </div>
    </section>
@endsection


@extends('layouts.landing.index')

@section('content')
<section id="hero" class="hero section">
    <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-item active">
        <img src="assets/img/foto-1.jpg" alt="">
        <div class="carousel-container"></div>
      </div><!-- End Carousel Item -->
      <div class="carousel-item">
        <img src="assets/img/foto-2.png" alt="">
        <div class="carousel-container"></div>
      </div><!-- End Carousel Item -->
      <div class="carousel-item">
        <img src="assets/img/slider-3.png" alt="">
        <div class="carousel-container"></div>
      </div><!-- End Carousel Item -->
      <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev" aria-label="Previous slide">
        <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
      </a>
      <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next" aria-label="Next slide">
        <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
      </a>

    </div>
    <div class="featured container">
      <div class="row gy-4">
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="100">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi bi-clock-history"></i></div>
            <h4><a href="{{ route('sejarah') }}" class="stretched-link">Sejarah</a></h4>
            <p>Pelajari lebih lanjut tentang Sejarah Program Studi Pengelolaan Hutan</p>
          </div>
        </div><!-- End Featured Item -->
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="200">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi bi-lightbulb"></i></div>
            <h4><a href="{{ route('visimisi') }}" class="stretched-link">Visi Misi</a></h4>
            <p>Pelajari lebih lanjut tentang visi dan misi Program Studi Pengelolaan Hutan</p>
          </div>
        </div><!-- End Featured Item -->
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="300">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi bi-diagram-3"></i></div>
            <h4><a href="{{ route('organisasi.strukturOrganisasi') }}" class="stretched-link">Struktur Organisasi</a></h4>
            <p>Pelajari lebih lanjut tentang struktur organisasi Program Studi Pengelolaan Hutan</p>
          </div>
        </div><!-- End Featured Item -->
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="400">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi-journal-richtext"></i></div>
            <h4><a href="{{ route('dosen') }}" class="stretched-link">Dosen</a></h4>
            <p>Pelajari lebih lanjut tentang dosen-dosen yang mengajar di Program Studi Pengelolaan Hutan</p>
          </div>
        </div><!-- End Featured Item -->
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="500">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi bi-building"></i></div>
            <h4><a href="{{ route('fasilitas.index') }}" class="stretched-link">Fasilitas</a></h4>
            <p>Pelajari lebih lanjut tentang fasilitas yang tersedia untuk mendukung kegiatan akademikmu</p>
          </div>
        </div><!-- End Featured Item -->
        <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="600">
          <div class="featured-item position-relative">
            <div class="icon"><i class="bi bi-file-earmark-text"></i></div>
            <h4><a href="{{ route('akreditasi') }}" class="stretched-link">Akreditasi</a></h4>
            <p>Pelajari lebih lanjut tentang pencapaian akreditasi Program Studi Pengelolaan Hutan</p>
          </div>
        </div><!-- End Featured Item -->
      </div>
    </div>
</section><!-- /Hero Section -->

<!-- About Section -->
<section id="about" class="section about">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4 gx-5">
      <!-- Output Lulusan Item -->
      <div class="col-12 col-lg-6 order-2 mb-5 mb-md-0" data-aos="fade-up" data-aos-delay="100">
        <div class="container section-title" data-aos="fade-up">
          <h2 class="m-0">Output Lulusan</h2>
        </div>
        @if ($outputLulusans->isNotEmpty())
        @foreach ($outputLulusans as $item)
          <a href="{{ route('output-lulusan-detail', $item->id) }}" class="position-relative text-decoration-none text-black services section">  
              <div class="service-item position-relative d-flex flex-row text-decoration-none gap-3 mb-3 h-auto">
                  <div class="row m-0 p-0">
                      <div class="col-12 col-md-2 mb-3 mb-md-0 m-0 p-0">
                          <div class="img-container">
                              <img src="{{ Storage::url($item->image) }}" alt="">
                          </div>
                      </div>
                      <div class="col-12 col-sm-9 d-flex align-items-center text-start m-0 p-0 ps-0 ps-md-3">
                          <h3 class="title lh-sm m-0 p-0">{{ $item->title }}</h3>
                      </div>
                  </div>
              </div>
          </a>
        @endforeach
        @else
          <div class="col-6 order-2 mx-auto hero m-0" data-aos="fade-up" data-aos-delay="100">
            <div class="featured-item position-relative text-decoration-none m-0 p-3">
                <p class="text-center mx-auto m-0 p-0">Belum ada Output Lulusan yang tersedia.</p>
            </div>
          </div>
        @endif
      </div>
      <!-- End Output Lulusan Item -->
      <div class="col-12 col-lg-6 order-1 content">
        <div class="container section-title" data-aos="fade-up">
        <h3>Alasan Mengapa Masuk Prodi Pengelolaan Hutan</h3>
        <div class="underline"></div>
        <ul>
          @foreach ($alasan as $item)
          <li></li>
          <li><i class="bi bi-patch-check-fill"></i><span>{{ $item->name }}</span></li>
          @endforeach
        </ul>
      </div>
    </div>
  </div>
</section><!-- /About Section -->

<!-- Berita Section -->
<section id="berita" class="berita-section services section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Berita Utama</h2>
  </div>
  <div class="container">
    <div class="row gy-4">
      @if ($beritas->isNotEmpty())
        @foreach ($beritas as $berita)
            <div class="col-lg-4 col-md-6 mx-auto" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('berita-detail', $berita->id) }}" class="position-relative text-decoration-none text-black">  
                    <div class="service-item position-relative text-decoration-none">
                        <div class="img-container mb-3">
                            <img src="{{ Storage::url($berita->image) }}" alt="">
                        </div>
                        <h5 class="title fw-bold lh-sm mb-2 m-0 p-0">{{ $berita->title }}</h5>
                        <p class="description m-0 p-0">
                          {!! \Illuminate\Support\Str::limit(strip_tags($berita->description, '<p><a><b><strong><i><u><em><br><ol><ul><li>'), 200) !!}
                        </p>
                    </div>
                </a>
            </div><!-- End Service Item -->
        @endforeach
      @else
        <div class="col-lg-4 col-md-6 mx-auto" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item position-relative text-decoration-none">
            <p class="text-center">Belum ada berita yang tersedia.</p>
          </div>
        </div>
      @endif
    </div>
  </div>
  <div class="d-flex justify-content-center w-100 mt-5">
    <a href="{{ route('berita-lainnya') }}" class="text-center">
      Berita Lainnya
      <i class="bi bi-arrow-right"></i>
    </a>
  </div>
</section><!-- /Berita Section -->

<!-- Maps Section -->
<section id="maps" class="section maps">
  <div class="container section-title" data-aos="fade-up">
    <h2>Lokasi</h2>
  </div><!-- End Section Title -->
  <div class="container p-0" data-aos="fade-up" data-aos-delay="100">
    <div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1794.4696452568987!2d117.12339920876155!3d-0.5359305367680465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df681cfdef307f5%3A0xfe4c807b54c3dcbb!2sProdi%20Pengelolaan%20Hutan%20Politeknik%20Pertanian%20Negeri%20Samarinda!5e0!3m2!1sid!2sid!4v1777214731862!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>
</section><!-- /Maps Section -->
<div id="hubungi-kami" class="container section-title" data-aos="fade-up">
  <h2>Hubungi Kami</h2>
  <div class="contact-form">
      @if(Session::has('message'))
          <div class="message">{{ Session::get('message') }}</div>
      @endif
      <form action="{{ route('contact.submit') }}" method="POST">
          @csrf
          <div class="mb-3">
              <label for="name" class="form-label">Nama:</label>
              <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-person"></i></span>
                  <input type="text" class="form-control" id="name" name="name" required>
              </div>
          </div>
          <div class="mb-3">
              <label for="email" class="form-label">Email:</label>
              <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                  <input type="email" class="form-control" id="email" name="email" required>
              </div>
          </div>
          <div class="mb-3">
              <label for="message" class="form-label">Pesan:</label>
              <div class="input-group">
                  <span class="input-group-text"><i class="bi bi-chat-dots"></i></span>
                  <textarea class="form-control" id="message" name="message" required placeholder="Tulis pesan Anda disini..."></textarea>
              </div>
          </div>
          <button type="submit" class="btn btn-primary">
              <i class="bi bi-send"></i> Send Message
          </button>
      </form>
  </div>
</div>

@endsection

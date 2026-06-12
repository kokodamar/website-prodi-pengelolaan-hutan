<header id="header" class="header sticky-top">
    <div class="topbar d-flex align-items-center dark-background">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope-paper d-flex align-items-center">
                    <a href="mailto:contact@example.com">prodiph@politanisamarinda.ac.id</a>
                </i>
            </div>
        </div>
    </div><!-- End Top Bar -->

    <div class="branding">
        <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="/" class="logo d-flex align-items-center">
            <img src="{{ asset('assets/img/Logo-1.png') }}" alt="Logo PHH" >
            <h1 class="sitename">Pengelolaan Hutan<br></h1>
            </a>
            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="/">Beranda</a></li>
                    
                    <li class="dropdown">
                        <a href="#"><span>Tentang Kami</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="{{ route('sejarah') }}">Sejarah</a></li>
                            <li><a href="{{ route('visimisi') }}">Visi & Misi</a></li>
                            <li><a href="{{ route('organisasi.strukturOrganisasi') }}">Struktur Organisasi</a></li>
                            <li><a href="{{ route('dosen') }}">Dosen</a></li>
                            <li><a href="{{ route('akreditasi') }}">Akreditasi</a></li>
                            <li class="dropdown">
                                <a href="{{ route('fasilitas.index') }}"><span>Fasilitas</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                                <ul>
                                    <li><a href="{{ route('fasilitas.tanahdanair') }}">Lab tanah dan air</a></li>
                                    <li><a href="{{ route('fasilitas.perencanaan') }}">Lab perencanaan</a></li>
                                    <li><a href="{{ route('fasilitas.silvikultur') }}">Lab silvikultur</a></li>
                                    <li><a href="{{ route('fasilitas.Dendrologi') }}">Lab Dendrologi</a></li>
                                    <li><a href="{{ route('fasilitas.sosialdanekologi') }}">Lab sosial dan ekologi</a></li>
                                    <li><a href="{{ route('fasilitas.konservasi') }}">Lab konservasi</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('login') }}">Admin</a></li>
                        </ul>
                    </li>
<!-- 
                    <li class="dropdown">
                        <a href="#"><span>Akademik</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="#">Kalender Akademik</a></li>
                            <li><a href="#">Kurikulum</a></li>
                            <li><a href="#">Jadwal Kuliah</a></li>
                            <li><a href="#">Informasi Beasiswa</a></li>
                            <li><a href="{{ route('output-lulusan.index') }}">Output Lulusan</a></li>
                        </ul>
                    </li> -->

                    <li><a href="{{ route('berita-lainnya') }}">Berita</a></li>
                    <li><a href="{{ route('alumni.index') }}">Alumni</a></li>
                    <li><a href="{{ route('forum.index') }}">Forum Pertanyaan</a></li>
                    <li><a href="{{ url('/#hubungi-kami') }}" style="color: var(--default-color);">Hubungi Kami</a></li>
                    <li>
                        <button id="darkModeToggle" class="btn btn-link text-decoration-none p-0" style="color: var(--default-color); border: none; background: none;">
                            <i id="darkModeIcon" class="bi bi-moon"></i>
                        </button>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>
        </div>
    </div>
</header>

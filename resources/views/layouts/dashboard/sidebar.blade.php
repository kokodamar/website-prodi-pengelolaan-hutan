<li class="sidebar-header">
    Pages
</li>

<li class="sidebar-item {{ request()->routeIs('admin.index') ? 'active' : '' }}">
    <a class="sidebar-link" href="{{ route('admin.index') }}">
        <i class="align-middle bi bi-sliders"></i> <span class="align-middle">Dashboard</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.alasan.index') }}">
        <i class="align-middle bi bi-graph-up"></i> <span class="align-middle">Alasan</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.berita.index') }}">
        <i class="align-middle bi bi-rss"></i> <span class="align-middle">Berita</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.output-lulusan.index') }}">
        <i class="align-middle bi bi-award"></i> <span class="align-middle">Output Lulusan</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.dosen.index') }}">
        <i class="align-middle bi bi-people"></i> <span class="align-middle">Dosen</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.organisasi.organisasi.index') }}">
        <i class="align-middle bi bi-diagram-3"></i> <span class="align-middle">Struktur Organisasi</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.alumni.index') }}">
        <i class="align-middle bi bi-people-fill"></i> <span class="align-middle">Alumni</span>
    </a>
</li>

<li class="sidebar-item">
    <a class="sidebar-link" href="{{ route('admin.forum.index') }}">
        <i class="align-middle bi bi-question-circle"></i> <span class="align-middle">Forum Pertanyaan</span>
    </a>
</li>


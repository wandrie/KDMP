<div class="col-md-2 sidebar p-0 d-none d-md-block">
    <div class="p-4 text-center border-bottom border-secondary">
        <h5 class="fw-bold text-white">KOPERASI<br>MERAH PUTIH</h5>
        <small class="text-white-50">Sistem Ketahanan Pangan</small>
    </div>
    <nav class="mt-3">
        <a href="{{ route('dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>
        <a href="{{ route('pangan.index') }}" class="{{ request()->is('pangan*') ? 'active' : '' }}">
            <i class="fas fa-box me-2"></i> Data Pangan
        </a>
        <a href="{{ route('distribusi.index') }}" class="{{ request()->is('distribusi*') ? 'active' : '' }}">
            <i class="fas fa-truck me-2"></i> Distribusi
        </a>
        <a href="{{ route('laporan.index') }}" class="{{ request()->is('laporan*') ? 'active' : '' }}">
            <i class="fas fa-file-alt me-2"></i> Laporan
        </a>

        <form action="{{ route('logout') }}" method="POST" id="logout-sidebar" class="d-none">
            @csrf
        </form>
        <a href="#" class="text-danger mt-5"
            onclick="event.preventDefault(); document.getElementById('logout-sidebar').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
    </nav>
</div>

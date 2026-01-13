<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="ps-5 flex-grow-1 text-center mt-4">Pengelolaan Pangan</h3>
    <div class="user-profile">
        <span class="me-2">Halo, <strong>{{ Auth::user()->name }}</strong></span>
        <a href="{{ route('profile.index') }}">
            <img src="{{ asset('img/kdmp.png') }}" class="rounded-circle" style="width: 40px;">
        </a>
        <span class="ms-2 dropdown">
            <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="fas fa-chevron-down"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('profile.index') }}">Profil</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST" id="logout-form-dropdown" class="d-none">
                        @csrf
                    </form>
                    <a class="dropdown-item text-danger" href="#"
                        onclick="event.preventDefault(); document.getElementById('logout-form-dropdown').submit();">
                        Logout
                    </a>
                </li>
            </ul>
        </span>
    </div>
</div>

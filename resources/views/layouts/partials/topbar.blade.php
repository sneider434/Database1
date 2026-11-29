<nav class="main-header navbar navbar-expand navbar-white navbar-light"
     style="background-color: #ffffff; border-bottom: 1px solid #e4e4e7; box-shadow: none; padding: 0.6rem 1.25rem;">

    {{-- Botón colapsar menú --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link d-flex align-items-center justify-content-center"
               data-widget="pushmenu" href="#" role="button"
               style="width: 36px; height: 36px; border-radius: 8px; color: #52525b; background-color: #f4f4f5;">
                <i class="fas fa-bars" style="font-size: 0.9rem;"></i>
            </a>
        </li>
    </ul>

    {{-- Perfil de usuario y botón de salida --}}
    <ul class="navbar-nav ml-auto align-items-center">
        @php
        $userPhotoPath = 'uploads/users/' . Auth::user()->photo;
        $hasPhoto = !empty(Auth::user()->photo) && file_exists(public_path($userPhotoPath));
        @endphp

        <li class="nav-item d-flex align-items-center mr-3"
            style="background-color: #fafafa; border: 1px solid #e4e4e7; border-radius: 999px; padding: 4px 14px 4px 6px;">
            <img src="{{ $hasPhoto ? asset($userPhotoPath) : asset('backend/dist/img/user2-160x160.jpg') }}"
                 alt="{{ Auth::user()->name }}"
                 style="width: 28px; height: 28px; object-fit: cover; border-radius: 50%; border: 1px solid #d4d4d8;">
            <span class="ml-2" style="font-size: 0.85rem; font-weight: 500; color: #18181b;">
                {{ Auth::user()->name }}
            </span>
        </li>

        <li class="nav-item">
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               title="Log Out" role="button"
               class="d-inline-flex align-items-center justify-content-center text-decoration-none"
               style="height: 36px; padding: 0 12px; border-radius: 8px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #52525b; font-size: 0.82rem; font-weight: 500; transition: all 0.15s ease;"
               onmouseover="this.style.backgroundColor='#18181b'; this.style.color='#ffffff'; this.style.borderColor='#18181b';"
               onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#52525b'; this.style.borderColor='#e4e4e7';">
                <i class="fas fa-sign-out-alt mr-1" style="font-size: 0.8rem;"></i>
                <span class="d-none d-sm-inline">Logout</span>
            </a>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
</nav>

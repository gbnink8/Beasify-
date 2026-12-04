<aside class="admin-sidebar">

    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        Beasify<span>.</span>
    </a>

    <p class="admin-brand-desc">Admin Workspace</p>

    <div class="admin-sidebar-menu">

        <p class="admin-menu-label">MENU UTAMA</p>

        <a href="{{ route('admin.dashboard') }}">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <rect x="3" y="3" width="7" height="7" rx="1"/>
                <rect x="14" y="3" width="7" height="7" rx="1"/>
                <rect x="3" y="14" width="7" height="7" rx="1"/>
                <rect x="14" y="14" width="7" height="7" rx="1"/>
            </svg>

            Dashboard
        </a>

        <a href="{{ route('admin.scholarships.create') }}"
           class="{{ request()->routeIs('admin.scholarships.create') ? 'active' : '' }}">

            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v8M8 12h8"/>
            </svg>

            Tambah beasiswa
        </a>

        @if (request()->routeIs('admin.scholarships.edit'))

            <a href="{{ route('admin.scholarships.edit', $scholarship->id) }}"
               class="active">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">
                    <path d="m15 5 4 4M4 20l5-1L21 7l-4-4L5 15l-1 5Z"/>
                </svg>

                Edit beasiswa
            </a>

        @endif

        <p class="admin-menu-label">LAINNYA</p>

        <a href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="12" r="9"/>
                <ellipse cx="12" cy="12" rx="4" ry="9"/>
                <path d="M3 12h18"/>
            </svg>

            Lihat website
        </a>

        <a href="{{ route('profile.edit') }}">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.7">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
            </svg>

            Profil saya
        </a>

    </div>

    <div class="admin-sidebar-bottom">

        <div class="admin-sidebar-user">

            <div class="admin-user-avatar">
                {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div>
                <strong>{{ Auth::user()->name }}</strong>
                <small>Administrator</small>
            </div>

        </div>

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit" class="admin-logout">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7">
                    <path d="M10 17l5-5-5-5M15 12H3"/>
                    <path d="M14 3h7v18h-7"/>
                </svg>

                Logout
            </button>

        </form>

    </div>

</aside>
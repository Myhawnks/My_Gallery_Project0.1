@php
$menus = [
    1 => [
        (object) [
            'title' => 'Beranda',
            'path' => 'dashboard',
            'icon' => 'fas fa-fw fa-tachometer-alt',
        ],
        (object) [
            'title' => 'Managemen Admin',
            'icon'  => 'fas fa-fw fa-users',
            'children' => [
                (object) [
                    'title' => 'Data Siswa',
                    'path'  => 'resident',
                    'icon'  => 'fas fa-fw fa-table',
                ],
                (object) [
                    'title' => 'Kelola Akun',
                    'path'  => 'account-list',
                    'icon'  => 'fas fa-fw fa-user',
                ],
                (object) [
                    'title' => 'Permintaan Akun',
                    'path'  => 'account-request',
                    'icon'  => 'fas fa-fw fa-user-plus',
                ],
            ],
        ],
        (object) [
            'title' => 'Aduan Siswa',
            'path' => 'complaint',
            'icon' => 'fas fa-fw fa-exclamation-circle',
        ],
        (object) [
            'title' => 'Berita & Kegiatan',
            'path' => 'news',
            'icon' => 'fas fa-fw fa-bullhorn',
        ],
        (object) [
            'title' => 'Postingan Bersama',
            'path' => 'gallery',
            'icon' => 'fab fa-fw fa-whatsapp',
        ],
        (object) [
            'title' => 'Kontak',
            'path' => 'kontak',
            'icon' => 'fas fa-fw fa-phone',
        ],
    ],
    2 => [
        (object) [
            'title' => 'Beranda',
            'path' => 'dashboard',
            'icon' => 'fas fa-fw fa-tachometer-alt',
        ],
        (object) [
            'title' => 'Berita & Kegiatan',
            'path' => 'news',
            'icon' => 'fas fa-fw fa-bullhorn',
        ],
        (object) [
            'title' => 'Postingan Bersama',
            'path' => 'gallery_user',
            'icon' => 'fab fa-fw fa-whatsapp',
        ],
        (object) [
            'title' => 'Aduan User',
            'path' => 'complaint',
            'icon' => 'fas fa-fw fa-exclamation-circle',
        ],
        (object) [
            'title' => 'Kontak',
            'path' => 'kontak',
            'icon' => 'fas fa-fw fa-phone',
        ],
    ],
];
@endphp

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
        <div class="sidebar-brand-icon rotate-n-15">
            {{-- <i class="fas fa-laugh-wink"></i> --}}
        </div>
        <img src="{{ asset('image/smkn 4.jpeg') }}" alt="#" style="max-width: 40px;">
        <div class="sidebar-brand-text mx-3">My Gallery</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    @auth
    @foreach ($menus[auth()->user()->role_id] as $menu)
        @if (isset($menu->children))
            <!-- Dropdown Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapse{{ Str::slug($menu->title) }}"
                    aria-expanded="false" aria-controls="collapse{{ Str::slug($menu->title) }}">
                    <i class="{{ $menu->icon }}"></i>
                    <span>{{ $menu->title }}</span>
                </a>
                <div id="collapse{{ Str::slug($menu->title) }}" class="collapse" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        @foreach ($menu->children as $child)
                            <a class="collapse-item {{ request()->is($child->path.'*') ? 'active' : '' }}"
                               href="/{{ $child->path }}">
                                <i class="{{ $child->icon }}"></i> {{ $child->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </li>
        @else
            <!-- Single Menu -->
            <li class="nav-item {{ request()->is($menu->path.'*') ? 'active' : '' }}">
                <a class="nav-link" href="/{{ $menu->path }}">
                    <i class="{{ $menu->icon }}"></i>
                    <span>{{ $menu->title }}</span>
                </a>
            </li>
        @endif
    @endforeach
    @endauth

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

</ul>

<!-- Custom CSS -->
<style>
/* Sidebar active menu */
.nav-item.active > .nav-link {
    background-color: #4e73df;
    font-weight: 600;
    color: #fff;
}
.nav-item.active > .nav-link i {
    color: #fff;
}

/* Dropdown hover & active */
.collapse-inner a.collapse-item {
    display: flex;
    align-items: center;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}
.collapse-inner a.collapse-item i {
    margin-right: 8px;
}
.collapse-inner a.collapse-item:hover {
    background-color: #e2e6ea;
    color: #4e73df;
    text-decoration: none;
}
.collapse-inner a.collapse-item.active {
    background-color: #2e59d9;
    color: #fff;
    font-weight: 500;
}

/* Sidebar spacing */
.nav-item {
    margin-bottom: 0.25rem;
}
.sidebar-divider {
    margin: 1rem 0;
}

/* Smooth collapse animation */
.collapse {
    transition: height 0.3s ease;
}

/* Optional: brand hover */
.sidebar-brand:hover {
    text-decoration: none;
    opacity: 0.9;
}

/* Membuat teks menu lebih besar */
.nav-item .nav-link span,
.collapse-inner a.collapse-item {
    font-size: 1.0rem; /* sesuaikan angkanya, misal 1.2rem atau 18px */
}

/* Bisa juga menambah jarak icon ke teks */
.nav-item .nav-link i,
.collapse-inner a.collapse-item i {
    margin-right: 10px;
}

</style>

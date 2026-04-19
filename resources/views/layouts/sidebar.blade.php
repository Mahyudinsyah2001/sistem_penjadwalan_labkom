<li class="nav-item mb-2">
    <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house me-2" style="font-size:1.3rem;"></i> Dashboard
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('data_asistens.index') }}" class="nav-link d-flex align-items-center {{ request()->is('asisten*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-tie me-2" style="font-size:1.3rem;"></i> Asisten
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('data_laboratorium.index') }}" class="nav-link d-flex align-items-center {{ request()->is('laboratorium*') ? 'active' : '' }}">
        <i class="fa-solid fa-flask me-2" style="font-size:1.3rem;"></i> Laboratorium
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('user.index') }}" class="nav-link d-flex align-items-center {{ request()->is('user*') ? 'active' : '' }}">
        <i class="fa-solid fa-users me-2" style="font-size:1.3rem;"></i> Data User
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('tahun_akademik.index') }}" class="nav-link d-flex align-items-center {{ request()->is('tahun-akademik*') ? 'active' : '' }}">
        <i class="fa-regular fa-calendar-alt me-2" style="font-size:1.3rem;"></i> Tahun akademik
    </a>
</li>
<li class="nav-item mb-2">
    <a href="{{ route('jadwal.index') }}" class="nav-link d-flex align-items-center {{ request()->is('jadwal*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days me-2" style="font-size:1.3rem;"></i> Jadwal
    </a>
</li>
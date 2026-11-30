<aside id="side">
    <div class="brand">
        <span class="brand-box">
            <img src="{{ asset('images/logo.png') }}" alt="Logo ServisGadget">
        </span>
        ServisGadget
    </div>

    @auth
        <div class="me">
            <div class="avatar">
                <img src="{{ asset('images/avatar-admin.jpg') }}" alt="Foto Profil">
            </div>
            <div>
                {{ auth()->user()->name }}
                <small>{{ ucfirst(auth()->user()->role) }}</small>
            </div>
        </div>

        <nav id="menu">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/dashboard.png') }}" alt="" class="nav-icon">
                Dashboard
            </a>

            <div class="grp">SERVIS</div>
            <a href="{{ route('service-orders.index') }}" class="{{ request()->routeIs('service-orders.index', 'service-orders.create', 'service-orders.show', 'service-orders.edit') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/transaksi.png') }}" alt="" class="nav-icon">
                Transaksi Servis
            </a>
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('service-types.index') }}" class="{{ request()->routeIs('service-types.*') ? 'on' : '' }}">
                    <img src="{{ asset('images/icons/layanan.png') }}" alt="" class="nav-icon">
                    Layanan
                </a>
            @endif

            <div class="grp">DATA MASTER</div>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/pelanggan.png') }}" alt="" class="nav-icon">
                Pelanggan
            </a>
            @if (auth()->user()->role === 'admin')
            <a href="{{ route('spareparts.index') }}" class="{{ request()->routeIs('spareparts.*') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/sparepart.png') }}" alt="" class="nav-icon">
                Sparepart
            </a>
            <a href="{{ route('technicians.index') }}" class="{{ request()->routeIs('technicians.*') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/teknisi.png') }}" alt="" class="nav-icon">
                Teknisi &amp; Staf
            </a>
            @endif

            <div class="grp">LAPORAN</div>
            <a href="{{ route('service-orders.report') }}" class="{{ request()->routeIs('service-orders.report') ? 'on' : '' }}">
                <img src="{{ asset('images/icons/laporan.png') }}" alt="" class="nav-icon">
                Laporan
            </a>
        </nav>
    @endauth
</aside>
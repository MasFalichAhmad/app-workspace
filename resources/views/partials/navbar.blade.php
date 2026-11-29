{{-- resources/views/partials/navbar.blade.php --}}
<nav>
    <div class="brand">ServisGadget</div>
    @auth
        <ul>
            <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('service-orders.index') }}" class="{{ request()->routeIs('service-orders.index', 'service-orders.create', 'service-orders.show', 'service-orders.edit') ? 'active' : '' }}">Transaksi Servis</a></li>
            <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">Pelanggan</a></li>
            @if (auth()->user()->role === 'admin')
                <li><a href="{{ route('service-types.index') }}" class="{{ request()->routeIs('service-types.*') ? 'active' : '' }}">Layanan</a></li>
                <li><a href="{{ route('spareparts.index') }}" class="{{ request()->routeIs('spareparts.*') ? 'active' : '' }}">Sparepart</a></li>
            @endif
            <li><a href="{{ route('service-orders.report') }}" class="{{ request()->routeIs('service-orders.report') ? 'active' : '' }}">Laporan</a></li>
        </ul>
        <div class="navbar-user">
            <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    @endauth
</nav>
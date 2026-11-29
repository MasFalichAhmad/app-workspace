<header class="top">
    <button class="burger" type="button" aria-label="Menu" onclick="document.body.classList.toggle('open')">
        <span></span>
        <span></span>
        <span></span>
    </button>
    <h3>Bengkel Surabaya</h3>
    <span class="sp"></span>
    @auth
        <span class="pill">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button class="out" type="submit">Logout</button>
        </form>
    @endauth
</header>
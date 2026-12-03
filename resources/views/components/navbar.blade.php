<nav class="navbar navbar-expand-lg border-bottom border-light border-opacity-25" style="background-color: #1e293b;" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('homepage') }}">
            <i class="bi bi-box"></i>
            <span>3D Spare Parts</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('homepage') ? 'active' : '' }}"
                        @if(request()->routeIs('homepage')) aria-current="page" @endif
                        href="{{ route('homepage') }}">Home</a>
                </li>

                @if (Route::has('aboutUs'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('aboutUs') ? 'active' : '' }}"
                            href="{{ route('aboutUs') }}">Chi siamo</a>
                    </li>
                @endif

                @if (Route::has('contacts'))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}"
                            href="{{ route('contacts') }}">Contatti</a>
                    </li>
                @endif

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('articles.*') ? 'active' : '' }}"
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Ricambi 3D
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item {{ request()->routeIs('articles.index') ? 'active' : '' }}"
                                href="{{ route('articles.index') }}">Tutti i ricambi</a>
                        </li>
                        @auth
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('articles.create') ? 'active' : '' }}"
                                    href="{{ route('articles.create') }}">Aggiungi ricambio</a>
                            </li>
                        @endauth
                    </ul>
                </li>

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('user.profile') ? 'active' : '' }}"
                            href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Ciao, {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            @if (Route::has('user.profile'))
                                <li>
                                    <a class="dropdown-item {{ request()->routeIs('user.profile') ? 'active' : '' }}"
                                        href="{{ route('user.profile') }}">Profilo personale</a>
                                </li>
                            @endif
                            <li>
                                <a class="dropdown-item" href="#"
                                    onclick="event.preventDefault(); document.getElementById('form-logout').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                        <form id="form-logout" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @else
                    @if (Route::has('login') || Route::has('register'))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ request()->routeIs('login', 'register') ? 'active' : '' }}"
                                href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Autenticazione
                            </a>
                            <ul class="dropdown-menu">
                                @if (Route::has('register'))
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('register') ? 'active' : '' }}"
                                            href="{{ route('register') }}">Registrati</a>
                                    </li>
                                @endif
                                @if (Route::has('login'))
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('login') ? 'active' : '' }}"
                                            href="{{ route('login') }}">Login</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>
        </div>
    </div>
</nav>
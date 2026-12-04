<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Livres')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('scripts')
</head>
<body>
    <header>
        <h1><a href="{{ route('livres.index') }}">Bookino</a></h1>
        <nav class="barre">
            <a href="{{ route('livres.index') }}">{{ __('interface.books_link') }}</a>
            <a href="{{ route('spa', ['path' => 'classement']) }}">{{ __('interface.classement') }}</a>
            <a href="{{ route('historique.index') }}">{{ __('interface.history') }}</a>
            @if (auth()->user()?->role === \App\Models\User::ROLE_MANAGER)
                <a href="{{ route('admin.index') }}">Administration</a>
            @endif
            <span class="compte">
                @auth
                    <a href="{{ route('account.show') }}">Mon compte</a>
                    |
                    <form class="deconnexion" method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit">Se déconnecter</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">{{ __('interface.login') }}</a>
                    |
                    <a href="{{ route('register') }}">{{ __('interface.register') }}</a>
                @endauth
            </span>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <form method="post" action="{{ route('locale.update') }}">
            @csrf
            <label for="locale">{{ __('interface.language') }}</label>
            <select id="locale" name="locale">
                <option value="fr" @selected(app()->getLocale() === 'fr')>Français</option>
                <option value="en" @selected(app()->getLocale() === 'en')>English</option>
            </select>
            <button type="submit">{{ __('interface.apply') }}</button>
        </form>
    </footer>
</body>
</html>

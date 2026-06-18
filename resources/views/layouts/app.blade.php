<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Gestion des stagiaires')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 text-slate-900">
        <div class="min-h-screen bg-slate-50">
            <header class="border-b border-slate-200 bg-white/80 backdrop-blur-sm">
                <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <a href="{{ route('home') }}" class="text-lg font-semibold text-slate-900">Gestion Stagiaires</a>

                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        @auth
                            <a href="{{ route('stagiaires.index') }}" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Stagiaires</a>
                            <a href="{{ route('dashboard') }}" class="rounded-md px-4 py-2 text-slate-700 hover:bg-slate-100">Tableau</a>
                            <a href="{{ route('profile.show') }}" class="rounded-md px-4 py-2 text-slate-700 hover:bg-slate-100">Profil</a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="rounded-md bg-red-600 px-4 py-2 text-white hover:bg-red-500">Déconnexion</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="rounded-md px-4 py-2 text-slate-700 hover:bg-slate-100">Connexion</a>
                            <a href="{{ route('register') }}" class="rounded-md bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Inscription</a>
                        @endauth
                    </div>
                </nav>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                        <p class="font-semibold">Il y a des erreurs dans le formulaire :</p>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>

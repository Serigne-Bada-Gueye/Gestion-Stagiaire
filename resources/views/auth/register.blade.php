@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="mx-auto max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
    <h1 class="mb-6 text-2xl font-semibold text-slate-900">Inscription</h1>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Nom</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="password_confirmation">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <button type="submit" class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white hover:bg-slate-700">S'inscrire</button>
    </form>
</div>
@endsection

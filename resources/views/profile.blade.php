@extends('layouts.app')

@section('title', 'Mon profil')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-slate-900">Mon profil</h1>
        <p class="text-sm text-slate-600">Modifie tes informations personnelles et ton mot de passe.</p>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" class="grid gap-6">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Nom</label>
            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="password">Nouveau mot de passe</label>
            <input id="password" name="password" type="password" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="password_confirmation">Confirmer le nouveau mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">Enregistrer</button>
    </form>
</div>
@endsection

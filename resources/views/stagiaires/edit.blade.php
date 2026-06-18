@extends('layouts.app')

@section('title', 'Modifier un stagiaire')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Modifier un stagiaire</h1>
            <p class="text-sm text-slate-600">Mettez à jour les informations du stagiaire.</p>
        </div>
        <a href="{{ route('stagiaires.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour</a>
    </div>

    <form method="POST" action="{{ route('stagiaires.update', $stagiaire) }}" class="grid gap-6">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="name">Nom</label>
                <input id="name" name="name" type="text" value="{{ old('name', $stagiaire->name) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="firstname">Prénom</label>
                <input id="firstname" name="firstname" type="text" value="{{ old('firstname', $stagiaire->firstname) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $stagiaire->email) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
            </div>
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700" for="phone">Téléphone</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $stagiaire->phone) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700" for="school">École</label>
            <input id="school" name="school" type="text" value="{{ old('school', $stagiaire->school) }}" required class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-slate-500 focus:ring-2 focus:ring-slate-200" />
        </div>

        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white hover:bg-slate-700">Mettre à jour</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Tableau de bord</h1>
            <p class="text-sm text-slate-600">Bienvenue dans votre espace de gestion des stagiaires.</p>
        </div>
        <a href="{{ route('stagiaires.index') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Voir les stagiaires</a>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-2 text-lg font-semibold text-slate-900">Stagiaires</h2>
            <p class="text-sm text-slate-600">Accédez à la liste des stagiaires et gérez leurs informations.</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-2 text-lg font-semibold text-slate-900">Création</h2>
            <p class="text-sm text-slate-600">Ajoutez un nouveau stagiaire en quelques clics.</p>
        </div>
    </div>
</div>
@endsection

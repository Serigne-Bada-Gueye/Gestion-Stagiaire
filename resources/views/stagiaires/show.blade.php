@extends('layouts.app')

@section('title', 'Détails du stagiaire')

@section('content')
<div class="mx-auto max-w-3xl rounded-3xl bg-white p-8 shadow-sm">
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Détails du stagiaire</h1>
            <p class="text-sm text-slate-600">Informations complètes sur {{ $stagiaire->firstname }} {{ $stagiaire->name }}.</p>
        </div>
        <a href="{{ route('stagiaires.index') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Retour</a>
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-3 text-base font-semibold text-slate-700">Nom complet</h2>
            <p class="text-slate-900">{{ $stagiaire->firstname }} {{ $stagiaire->name }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-3 text-base font-semibold text-slate-700">Email</h2>
            <p class="text-slate-900">{{ $stagiaire->email }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-3 text-base font-semibold text-slate-700">Téléphone</h2>
            <p class="text-slate-900">{{ $stagiaire->phone }}</p>
        </div>
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="mb-3 text-base font-semibold text-slate-700">École</h2>
            <p class="text-slate-900">{{ $stagiaire->school }}</p>
        </div>
    </div>
</div>
@endsection

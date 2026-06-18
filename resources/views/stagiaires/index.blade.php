@extends('layouts.app')

@section('title', 'Stagiaires')

@section('content')
<div class="flex flex-col gap-6">
    <div class="rounded-3xl bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('stagiaires.index') }}" class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-1 items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 shadow-sm">
                <svg class="h-5 w-5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                </svg>
                <input
                    type="search"
                    name="search"
                    value="{{ old('search', $search) }}"
                    placeholder="Rechercher par nom, prénom, email, téléphone ou école"
                    class="w-full bg-transparent text-sm text-slate-900 outline-none"
                />
            </div>
            <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Rechercher</button>
        </form>
    </div>
    <div class="flex flex-col gap-4 rounded-3xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-slate-900">Liste des stagiaires</h1>
            <p class="text-sm text-slate-600">Gérez vos stagiaires, ajoutez, modifiez ou supprimez des fiches.</p>
        </div>
        <a href="{{ route('stagiaires.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700">Nouveau stagiaire</a>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
            <thead class="bg-slate-100 text-slate-700">
                <tr>
                    <th class="px-6 py-4 font-semibold">Nom</th>
                    <th class="px-6 py-4 font-semibold">Prénom</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Téléphone</th>
                    <th class="px-6 py-4 font-semibold">École</th>
                    <th class="px-6 py-4 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 bg-white">
                @forelse ($stagiaires as $stagiaire)
                    <tr>
                        <td class="px-6 py-4">{{ $stagiaire->name }}</td>
                        <td class="px-6 py-4">{{ $stagiaire->firstname }}</td>
                        <td class="px-6 py-4">{{ $stagiaire->email }}</td>
                        <td class="px-6 py-4">{{ $stagiaire->phone }}</td>
                        <td class="px-6 py-4">{{ $stagiaire->school }}</td>
                        <td class="px-6 py-4 space-x-2">
                            <a href="{{ route('stagiaires.show', $stagiaire) }}" class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-200">Voir</a>
                            <a href="{{ route('stagiaires.edit', $stagiaire) }}" class="rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white hover:bg-slate-700">Modifier</a>
                            <form action="{{ route('stagiaires.destroy', $stagiaire) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-500" onclick="return confirm('Voulez-vous vraiment supprimer ce stagiaire ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-6 py-10 text-center text-sm text-slate-500" colspan="6">Aucun stagiaire trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm">
        {{ $stagiaires->links() }}
    </div>
</div>
@endsection

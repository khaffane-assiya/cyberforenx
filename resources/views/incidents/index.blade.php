<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Incidents CyberForenX') }}
            </h2>
            <a href="{{ route('incidents.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                + Nouvel Incident
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Formulaire Recherche & Filtres -->
                <form method="GET" action="{{ route('incidents.index') }}" class="mb-6 flex flex-wrap gap-3 items-center">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Rechercher par titre..."
                        class="border-gray-300 rounded-md shadow-sm text-sm px-3 py-2"
                    >

                    <select name="severity" class="border-gray-300 rounded-md shadow-sm text-sm px-3 py-2">
                        <option value="">Toutes les sévérités</option>
                        <option value="low" {{ request('severity') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('severity') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('severity') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="critical" {{ request('severity') === 'critical' ? 'selected' : '' }}>Critical</option>
                    </select>

                    <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm px-3 py-2">
                        <option value="">Tous les statuts</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>

                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                        Filtrer
                    </button>

                    <a href="{{ route('incidents.index') }}" class="text-sm text-gray-600 hover:underline px-2">
                        Réinitialiser
                    </a>
                </form>

                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Sévérité</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($incidents as $incident)
                            <tr>
                                <td class="px-4 py-3">{{ $incident->title }}</td>
                                <td class="px-4 py-3">{{ $incident->incident_type }}</td>
                                <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $incident->severity }}</td>
                                <td class="px-4 py-3">{{ str_replace('_', ' ', $incident->status) }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('incidents.show', $incident) }}" class="text-blue-600 hover:underline">Voir</a>
                                    <a href="{{ route('incidents.edit', $incident) }}" class="text-yellow-600 hover:underline">Modifier</a>
                                    <form action="{{ route('incidents.destroy', $incident) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline"
                                                onclick="return confirm('Supprimer cet incident ?')">
                                            Supprimer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-4 text-center text-gray-500">
                                    Aucun incident enregistré.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
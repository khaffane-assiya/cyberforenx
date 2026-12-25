<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $incident->title }}
            </h2>
            <a href="{{ route('incidents.index') }}" class="text-sm text-indigo-600 hover:underline">
                ← Retour à la liste
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <p><strong>Type :</strong> {{ $incident->incident_type }}</p>
                <p><strong>Sévérité :</strong> {{ strtoupper($incident->severity) }}</p>
                <p><strong>Statut :</strong> {{ str_replace('_', ' ', $incident->status) }}</p>
                <p><strong>Détecté le :</strong> {{ $incident->detected_at ? $incident->detected_at->format('d/m/Y H:i') : 'Non précisé' }}</p>
                <p><strong>Créé par :</strong> {{ $incident->user->name ?? '—' }}</p>
                <div>
                    <strong>Description :</strong>
                    <p class="mt-1 text-gray-700">{{ $incident->description }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
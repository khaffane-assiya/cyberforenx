<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Modifier Incident') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('incidents.update', $incident) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Titre</label>
                        <input type="text" name="title" value="{{ old('title', $incident->title) }}" required
                               class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type d'incident</label>
                        <select name="incident_type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            @foreach(['phishing', 'ransomware', 'malware', 'data_breach', 'other'] as $type)
                                <option value="{{ $type }}" @selected($incident->incident_type === $type)>
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Sévérité</label>
                            <select name="severity" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach(['low', 'medium', 'high', 'critical'] as $sev)
                                    <option value="{{ $sev }}" @selected($incident->severity === $sev)>
                                        {{ ucfirst($sev) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Statut</label>
                            <select name="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                @foreach(['open', 'in_progress', 'resolved', 'closed'] as $st)
                                    <option value="{{ $st }}" @selected($incident->status === $st)>
                                        {{ ucfirst(str_replace('_', ' ', $st)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" rows="4" required
                                  class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $incident->description) }}</textarea>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('incidents.index') }}" class="px-4 py-2 bg-gray-200 rounded-md">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Mettre à jour
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
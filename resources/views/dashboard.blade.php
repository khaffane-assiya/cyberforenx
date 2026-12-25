<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard — CyberForenX') }}
            </h2>
            <a href="{{ route('incidents.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                Voir les incidents
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total Incidents -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500">Total des incidents</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalIncidents }}</div>
                </div>

                <!-- Incidents Open -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="text-sm font-medium text-gray-500">Incidents Open</div>
                    <div class="mt-2 text-3xl font-bold text-yellow-600">{{ $openIncidents }}</div>
                </div>

                <!-- Incidents Critiques -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="text-sm font-medium text-gray-500">Incidents Critiques</div>
                    <div class="mt-2 text-3xl font-bold text-red-600">{{ $criticalIncidents }}</div>
                </div>

                <!-- Incidents Résolus -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="text-sm font-medium text-gray-500">Incidents Résolus</div>
                    <div class="mt-2 text-3xl font-bold text-green-600">{{ $resolvedIncidents }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
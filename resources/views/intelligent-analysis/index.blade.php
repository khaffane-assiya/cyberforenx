
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Intelligent Analysis
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-2xl font-bold mb-2">
                    Analyse intelligente
                </h3>

                <p class="text-gray-600 mb-6">
                    Intelligent detection of suspicious activities using
                    rule-based risk assessment.
                </p>

                <h3 class="text-xl font-bold mb-4">
                    Risk Summary
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">

                    <div class="bg-gray-100 p-4 rounded">
                        <p class="text-gray-600">Total Events</p>
                        <p class="text-2xl font-bold">
                            {{ $summary['total'] }}
                        </p>
                    </div>

                    <div class="bg-red-100 p-4 rounded">
                        <p class="text-red-700">Critical</p>
                        <p class="text-2xl font-bold text-red-700">
                            {{ $summary['critical'] }}
                        </p>
                    </div>

                    <div class="bg-orange-100 p-4 rounded">
                        <p class="text-orange-700">High Risk</p>
                        <p class="text-2xl font-bold text-orange-700">
                            {{ $summary['high'] }}
                        </p>
                    </div>

                    <div class="bg-yellow-100 p-4 rounded">
                        <p class="text-yellow-700">Medium Risk</p>
                        <p class="text-2xl font-bold text-yellow-700">
                            {{ $summary['medium'] }}
                        </p>
                    </div>

                    <div class="bg-green-100 p-4 rounded">
                        <p class="text-green-700">Low Risk</p>
                        <p class="text-2xl font-bold text-green-700">
                            {{ $summary['low'] }}
                        </p>
                    </div>

                </div>

                <h3 class="text-xl font-bold mb-4">
                    Suspicious Events
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">

                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 border text-left">Evidence</th>
                                <th class="px-4 py-3 border text-left">Incident</th>
                                <th class="px-4 py-3 border text-left">Line</th>
                                <th class="px-4 py-3 border text-left">Risk</th>
                                <th class="px-4 py-3 border text-left">Reason</th>
                                <th class="px-4 py-3 border text-left">Log Content</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($results as $result)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 border">
                                        {{ $result['evidence'] }}
                                    </td>

                                    <td class="px-4 py-3 border">
                                        {{ $result['incident'] }}
                                    </td>

                                    <td class="px-4 py-3 border">
                                        {{ $result['line_number'] }}
                                    </td>

                                    <td class="px-4 py-3 border">
                                        @if($result['level'] === 'critical')
                                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded font-semibold">
                                                CRITICAL
                                            </span>
                                        @elseif($result['level'] === 'high')
                                            <span class="bg-orange-100 text-orange-700 px-2 py-1 rounded font-semibold">
                                                HIGH
                                            </span>
                                        @else
                                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                                                MEDIUM
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3 border">
                                        {{ $result['reason'] }}
                                    </td>

                                    <td class="px-4 py-3 border font-mono text-sm">
                                        {{ $result['content'] }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                        No suspicious events detected.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <p class="text-sm text-gray-500 mt-4">
                    Note: Results are based on predefined detection rules
                    and require human verification.
                </p>

            </div>
        </div>
    </div>
</x-app-layout>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Log Analysis
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-2xl font-bold mb-2">
                    Analyse des logs
                </h3>

                <p class="text-gray-600 mb-6">
                    Analyze log files, search events and identify suspicious entries.
                </p>

                <!-- Select Log Evidence -->
                <form method="GET"
                      action="{{ route('logs.analysis') }}"
                      class="mb-6">

                    <label class="block font-semibold mb-2">
                        Select a log file
                    </label>

                    <select name="evidence_id"
                            class="w-full border-gray-300 rounded-md shadow-sm mb-4">

                        @forelse($evidences as $evidence)
                            <option value="{{ $evidence->id }}"
                                @selected($selectedEvidence && $selectedEvidence->id == $evidence->id)>
                                {{ $evidence->name }}
                            </option>
                        @empty
                            <option value="">
                                No log evidence available
                            </option>
                        @endforelse

                    </select>

                    <label class="block font-semibold mb-2">
                        Search in logs
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search for error, failed, warning..."
                        class="w-full border-gray-300 rounded-md shadow-sm mb-4"
                    >

                    <button type="submit"
                            class="bg-blue-600 text-white px-5 py-2 rounded">
                        Analyze Logs
                    </button>

                </form>

                @if($selectedEvidence)

                    <!-- Summary -->
                    <h3 class="text-xl font-bold mb-4">
                        Analysis Summary
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">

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

                        <div class="bg-yellow-100 p-4 rounded">
                            <p class="text-yellow-700">Warnings</p>
                            <p class="text-2xl font-bold text-yellow-700">
                                {{ $summary['warning'] }}
                            </p>
                        </div>

                        <div class="bg-blue-100 p-4 rounded">
                            <p class="text-blue-700">Info</p>
                            <p class="text-2xl font-bold text-blue-700">
                                {{ $summary['info'] }}
                            </p>
                        </div>

                    </div>

                    <!-- Log Events -->
                    <h3 class="text-xl font-bold mb-4">
                        Log Events
                    </h3>

                    <div class="overflow-x-auto">

                        <table class="min-w-full border border-gray-200">

                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 text-left border">
                                        Line
                                    </th>

                                    <th class="px-4 py-3 text-left border">
                                        Level
                                    </th>

                                    <th class="px-4 py-3 text-left border">
                                        Log Content
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($logs as $log)

                                    <tr class="hover:bg-gray-50">

                                        <td class="px-4 py-3 border">
                                            {{ $log['line_number'] }}
                                        </td>

                                        <td class="px-4 py-3 border">
                                            @if($log['level'] === 'critical')
                                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded font-semibold">
                                                    CRITICAL
                                                </span>
                                            @elseif($log['level'] === 'warning')
                                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-semibold">
                                                    WARNING
                                                </span>
                                            @else
                                                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded font-semibold">
                                                    INFO
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-3 border font-mono text-sm break-all">
                                            {{ $log['content'] }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3"
                                            class="px-4 py-6 text-center text-gray-500">
                                            No log events found.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                @else

                    <p class="bg-yellow-100 text-yellow-800 p-4 rounded">
                        No log evidence is available. Add an evidence with type "log" first.
                    </p>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>

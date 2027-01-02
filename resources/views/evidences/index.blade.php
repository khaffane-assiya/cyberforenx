<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evidence Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        All Evidences
                    </h3>

                    <a href="{{ route('evidences.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        + Add Evidence
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($evidences->isEmpty())
                    <p class="text-gray-500 text-center py-8">
                        No evidence found.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="p-3 border">Name</th>
                                    <th class="p-3 border">Type</th>
                                    <th class="p-3 border">Incident</th>
                                    <th class="p-3 border">Uploaded By</th>
                                    <th class="p-3 border">Date</th>
                                    <th class="p-3 border">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($evidences as $evidence)
                                    <tr>
                                        <td class="p-3 border">
                                            {{ $evidence->name }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $evidence->type }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $evidence->incident->title ?? 'N/A' }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $evidence->uploader->name ?? 'Unknown' }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $evidence->created_at->format('Y-m-d') }}
                                        </td>

                                        <td class="p-3 border">
                                            <a href="{{ route('evidences.show', $evidence) }}"
                                               class="text-blue-600 hover:underline">
                                                View
                                            </a>

                                            <a href="{{ route('evidences.edit', $evidence) }}"
                                               class="text-yellow-600 hover:underline ml-2">
                                                Edit
                                            </a>

                                            <form action="{{ route('evidences.destroy', $evidence) }}"
                                                  method="POST"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        onclick="return confirm('Are you sure?')"
                                                        class="text-red-600 hover:underline ml-2">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
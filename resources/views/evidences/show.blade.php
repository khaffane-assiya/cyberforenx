
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Evidence Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-2xl font-bold mb-6">
                    {{ $evidence->name }}
                </h3>

                <!-- Evidence Information -->
                <div class="space-y-4">

                    <div>
                        <strong>Type:</strong>
                        {{ $evidence->type }}
                    </div>

                    <div>
                        <strong>Related Incident:</strong>
                        {{ $evidence->incident->title ?? 'N/A' }}
                    </div>

                    <div>
                        <strong>Uploaded By:</strong>
                        {{ $evidence->uploader->name ?? 'Unknown' }}
                    </div>

                    <div>
                        <strong>Description:</strong>
                        <p class="text-gray-600 mt-1">
                            {{ $evidence->description ?? 'No description' }}
                        </p>
                    </div>

                    <div>
                        <strong>Uploaded At:</strong>
                        {{ $evidence->created_at->format('Y-m-d H:i') }}
                    </div>

                    <div>
                        <strong>Latest Stored File:</strong>
                        <span class="text-gray-600">
                            {{ basename($evidence->file_path) }}
                        </span>
                    </div>

                </div>

                <!-- Version History -->
                <div class="mt-10">

                    <h3 class="text-xl font-bold mb-4">
                        Evidence Version History
                    </h3>

                    <!-- Verification Result -->
                    @if(session('verification'))
                        <div class="mb-4 p-4 rounded
                            @if(session('verification.status') === 'valid')
                                bg-green-100 text-green-800
                            @elseif(session('verification.status') === 'mismatch')
                                bg-red-100 text-red-800
                            @else
                                bg-yellow-100 text-yellow-800
                            @endif
                        ">
                            <strong>
                                Version {{ session('verification.version') }}:
                            </strong>

                            {{ session('verification.message') }}
                        </div>
                    @endif

                    @if($evidence->versions->isEmpty())

                        <p class="text-gray-500">
                            No versions recorded for this evidence.
                        </p>

                    @else

                        <div class="overflow-x-auto">

                            <table class="min-w-full border border-gray-200">

                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 text-left border">
                                            Version
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            Original Filename
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            Uploaded By
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            Date
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            Size
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            SHA-256
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            File Status
                                        </th>

                                        <th class="px-4 py-3 text-left border">
                                            Integrity Check
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @foreach($evidence->versions as $version)

                                        <tr class="hover:bg-gray-50">

                                            <td class="px-4 py-3 border">
                                                {{ $version->version_number }}
                                            </td>

                                            <td class="px-4 py-3 border">
                                                {{ $version->original_name }}
                                            </td>

                                            <td class="px-4 py-3 border">
                                                {{ $version->uploader->name ?? 'Unknown' }}
                                            </td>

                                            <td class="px-4 py-3 border">
                                                {{ $version->created_at->format('Y-m-d H:i') }}
                                            </td>

                                            <td class="px-4 py-3 border">
                                                {{ number_format($version->file_size) }} bytes
                                            </td>

                                            <td class="px-4 py-3 border">
                                                <span class="text-xs break-all font-mono">
                                                    {{ $version->sha256 }}
                                                </span>
                                            </td>

                                            <td class="px-4 py-3 border">
                                                @if(\Illuminate\Support\Facades\Storage::disk('local')->exists($version->file_path))
                                                    <span class="text-green-600 font-semibold">
                                                        Available
                                                    </span>
                                                @else
                                                    <span class="text-red-600 font-semibold">
                                                        Missing
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3 border">
                                                <a href="{{ route('evidences.versions.verify', [$evidence, $version]) }}"
                                                   class="bg-blue-600 text-white px-3 py-2 rounded inline-block whitespace-nowrap">
                                                    Verify SHA-256
                                                </a>
                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @endif

                </div>

                <!-- Actions -->
                <div class="mt-8 flex gap-3">

                    <a href="{{ route('evidences.edit', $evidence) }}"
                       class="bg-yellow-500 text-white px-4 py-2 rounded">
                        Edit
                    </a>

                    <a href="{{ route('evidences.index') }}"
                       class="bg-gray-200 text-gray-700 px-4 py-2 rounded">
                        Back
                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

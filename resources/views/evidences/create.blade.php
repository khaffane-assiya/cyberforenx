<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add New Evidence
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('evidences.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Evidence Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="w-full border-gray-300 rounded-md" required>
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Evidence Type</label>
                        <select name="type" class="w-full border-gray-300 rounded-md" required>
                            <option value="">Select type</option>
                            <option value="log">Log File</option>
                            <option value="image">Image</option>
                            <option value="document">Document</option>
                            <option value="network">Network Capture</option>
                            <option value="other">Other</option>
                        </select>
                        @error('type')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Related Incident</label>
                        <select name="incident_id" class="w-full border-gray-300 rounded-md" required>
                            <option value="">Select incident</option>
                            @foreach($incidents as $incident)
                                <option value="{{ $incident->id }}"
                                    {{ old('incident_id') == $incident->id ? 'selected' : '' }}>
                                    {{ $incident->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('incident_id')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full border-gray-300 rounded-md">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Evidence File</label>
                        <input type="file" name="file" required>
                        <p class="text-gray-500 text-sm mt-1">
                            Maximum file size: 10 MB.
                        </p>
                        @error('file')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Upload Evidence
                        </button>

                        <a href="{{ route('evidences.index') }}"
                           class="text-gray-600 hover:underline">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
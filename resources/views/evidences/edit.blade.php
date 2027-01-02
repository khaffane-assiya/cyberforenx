<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Evidence
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('evidences.update', $evidence) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Evidence Name</label>
                        <input type="text" name="name"
                               value="{{ old('name', $evidence->name) }}"
                               class="w-full border-gray-300 rounded-md" required>
                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Evidence Type</label>
                        <select name="type" class="w-full border-gray-300 rounded-md" required>
                            @foreach(['log', 'image', 'document', 'network', 'other'] as $type)
                                <option value="{{ $type }}"
                                    {{ old('type', $evidence->type) === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Related Incident</label>
                        <select name="incident_id" class="w-full border-gray-300 rounded-md" required>
                            @foreach($incidents as $incident)
                                <option value="{{ $incident->id }}"
                                    {{ old('incident_id', $evidence->incident_id) == $incident->id ? 'selected' : '' }}>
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
                                  class="w-full border-gray-300 rounded-md">{{ old('description', $evidence->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block font-medium mb-2">Replace File (optional)</label>
                        <input type="file" name="file">
                        <p class="text-gray-500 text-sm mt-1">
                            Leave empty to keep the current file. Maximum size: 10 MB.
                        </p>
                        @error('file')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                            Save Changes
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
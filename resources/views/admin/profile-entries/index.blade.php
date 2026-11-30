<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage {{ $title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 rounded p-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">{{ isset($entry) ? 'Edit entry' : 'Add entry' }}</h3>
                <form method="POST" action="{{ isset($entry) ? route($routeName.'.update', $entry->id) : route($routeName.'.store') }}" class="space-y-4">
                    @csrf
                    @if (isset($entry))
                        @method('PUT')
                    @endif
                    @foreach ($fields as $name => $label)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="{{ $name }}">{{ $label }}</label>
                            @if ($name === 'description')
                                <textarea id="{{ $name }}" name="{{ $name }}" rows="4" required class="w-full border-gray-300 rounded-md shadow-sm">{{ old($name, $entry->$name ?? '') }}</textarea>
                            @else
                                <input id="{{ $name }}" name="{{ $name }}" type="{{ str_ends_with($name, '_date') ? 'date' : 'text' }}" value="{{ old($name, $entry->$name ?? '') }}" {{ in_array($name, ['start_date', 'end_date'], true) ? '' : 'required' }} class="w-full border-gray-300 rounded-md shadow-sm">
                            @endif
                            @error($name)
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                    <div class="flex gap-3">
                        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" type="submit">
                            {{ isset($entry) ? 'Save changes' : 'Add entry' }}
                        </button>
                        @if (isset($entry))
                            <a class="px-4 py-2 text-gray-700 hover:underline" href="{{ route($routeName.'.index') }}">Cancel</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Current entries</h3>
                @forelse ($entries as $item)
                    <div class="border-b py-4 flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h4 class="font-medium">{{ $item->getAttribute(array_key_first($fields)) }}</h4>
                            <p class="text-sm text-gray-600">{{ $item->getAttribute(array_keys($fields)[1]) }}</p>
                        </div>
                        <div class="flex gap-3">
                            <a class="text-blue-600 hover:underline" href="{{ route($routeName.'.edit', $item->id) }}">Edit</a>
                            <form method="POST" action="{{ route($routeName.'.destroy', $item->id) }}" onsubmit="return confirm('Delete this entry?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:underline" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">No entries have been added.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>

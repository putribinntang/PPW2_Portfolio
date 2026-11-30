<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($entry) ? 'Edit' : 'Add' }} {{ $title }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">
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
                                @php
                                    $currentValue = $entry->$name ?? '';
                                    if (isset($entry) && in_array($name, ['start_date', 'end_date'], true)) {
                                        $currentValue = $entry->$name?->format('Y-m-d') ?? '';
                                    }
                                    $value = old($name, $currentValue);
                                @endphp
                                <input
                                    id="{{ $name }}"
                                    name="{{ $name }}"
                                    type="{{ str_ends_with($name, '_date') ? 'date' : 'text' }}"
                                    value="{{ $value }}"
                                    {{ in_array($name, ['start_date', 'end_date'], true) ? '' : 'required' }}
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                >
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
                        <a class="px-4 py-2 text-gray-700 hover:underline" href="{{ route($routeName.'.index') }}">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

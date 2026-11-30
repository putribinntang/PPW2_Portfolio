
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Statistik Project dan Messages --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <x-stat-card
                    label="Total Projects"
                    :value="$totalProjects"
                    color="text-blue-600"
                />

                <x-stat-card
                    label="Published"
                    :value="$totalPublished"
                    color="text-green-600"
                />

                <x-stat-card
                    label="Draft"
                    :value="$totalDraft"
                    color="text-orange-600"
                />

                <x-stat-card
                    label="Total Messages"
                    :value="$totalMessages"
                    color="text-purple-600"
                />

                <x-stat-card
                    label="Unread Messages"
                    :value="$unreadMessages"
                    color="text-red-600"
                />

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <x-stat-card label="Pending Jobs" :value="$pendingJobs" color="text-yellow-600" />
                <x-stat-card label="Failed Jobs" :value="$failedJobs" color="text-red-600" />
            </div>

            <div class="bg-white shadow-sm rounded-lg mt-6 p-6">
                <h3 class="text-lg font-semibold mb-4">Profile data</h3>
                <div class="flex flex-wrap gap-4 mb-5">
                    <a class="text-blue-600 hover:underline" href="{{ route('admin.experiences.index') }}">Manage Experiences</a>
                    <a class="text-blue-600 hover:underline" href="{{ route('admin.educations.index') }}">Manage Educations</a>
                </div>

                <div class="space-y-2 mb-5">
                    <p>Experiences cache:
                        <span class="{{ $experienceCacheExists ? 'text-green-600' : 'text-gray-500' }}">
                            {{ $experienceCacheExists ? 'Active' : 'Empty' }}
                        </span>
                    </p>
                    <p>Educations cache:
                        <span class="{{ $educationCacheExists ? 'text-green-600' : 'text-gray-500' }}">
                            {{ $educationCacheExists ? 'Active' : 'Empty' }}
                        </span>
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('admin.cache.clear') }}">
                        @csrf
                        <button class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700" type="submit">
                            Clear profile caches
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.cache.refresh') }}">
                        @csrf
                        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700" type="submit">
                            Queue cache refresh
                        </button>
                    </form>
                </div>
            </div>

            {{-- Project Terbaru --}}
            <div class="bg-white shadow-sm rounded-lg mt-6 p-6">

                <h3 class="text-lg font-semibold mb-4">
                    Latest Projects
                </h3>

                @forelse ($latestProjects as $project)

                    <div class="border-b py-3">
                        <a href="{{ route('projects.show', $project->id) }}"
                           class="font-medium text-blue-600">
                            {{ $project->title }}
                        </a>

                        <p class="text-sm text-gray-500">
                            {{ ucfirst($project->status) }}
                        </p>
                    </div>

                @empty

                    <p class="text-gray-500">
                        No projects yet.
                    </p>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
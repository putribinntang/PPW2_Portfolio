<nav x-data="{ open: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-slate-950" aria-label="Putri Bintang home">
                    <svg class="h-7 w-7 text-slate-900" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="m12 2.5 2.55 6.05 6.55.55-4.98 4.28 1.52 6.37L12 16.35l-5.64 3.4 1.52-6.37L2.9 9.1l6.55-.55L12 2.5Z" />
                    </svg>
                    <span class="text-sm font-semibold tracking-tight">Putri Bintang</span>
                </a>

                <div class="hidden items-center gap-1 lg:flex">
                    @if (auth()->user()?->role === 'admin')
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.*', 'projects.*')">
                            Projects
                        </x-nav-link>
                        <x-nav-link :href="route('admin.educations.index')" :active="request()->routeIs('admin.educations.*')">
                            Education
                        </x-nav-link>
                        <x-nav-link :href="route('admin.experiences.index')" :active="request()->routeIs('admin.experiences.*')">
                            Experience
                        </x-nav-link>
                        <x-nav-link :href="route('admin.contacts.index')" :active="request()->routeIs('admin.contacts.*')">
                            Messages
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            Home
                        </x-nav-link>
                        <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                            About
                        </x-nav-link>
                        <x-nav-link :href="route('education')" :active="request()->routeIs('education')">
                            Education
                        </x-nav-link>
                        <x-nav-link :href="route('experience')" :active="request()->routeIs('experience')">
                            Experience
                        </x-nav-link>
                        <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                            Projects
                        </x-nav-link>
                        <x-nav-link :href="route('contact.index')" :active="request()->routeIs('contact.*')">
                            Contact
                        </x-nav-link>
                    @endif
                </div>
            </div>

            @if (auth()->user()?->role === 'admin')
                <div class="hidden items-center gap-4 lg:flex">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 transition hover:text-slate-950">
                        View Public Website
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-slate-950">
                            Logout
                        </button>
                    </form>
                </div>
            @elseif (auth()->check())
                <div class="hidden items-center lg:flex lg:ms-6">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-slate-950 focus:outline-none focus:ring-2 focus:ring-slate-300">
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>
                            <x-dropdown-link :href="route('myprofile')">
                                My Profile
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-slate-950 lg:inline-flex">
                    Login
                </a>
            @endif

            <button
                type="button"
                @click="open = ! open"
                :aria-expanded="open.toString()"
                aria-controls="responsive-navigation-menu"
                aria-label="Toggle navigation menu"
                class="inline-flex items-center justify-center rounded-full border border-slate-200 p-2 text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-300 lg:hidden">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
    </div>

    <div id="responsive-navigation-menu" :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-slate-100 bg-white lg:hidden">
        <div class="space-y-1 px-4 pb-3 pt-2 sm:px-6">
            @if (auth()->user()?->role === 'admin')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.*', 'projects.*')">
                    Projects
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.educations.index')" :active="request()->routeIs('admin.educations.*')">
                    Education
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.experiences.index')" :active="request()->routeIs('admin.experiences.*')">
                    Experience
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.contacts.index')" :active="request()->routeIs('admin.contacts.*')">
                    Messages
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('home')" :active="false">
                    View Public Website
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">Home</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">About</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('education')" :active="request()->routeIs('education')">Education</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('experience')" :active="request()->routeIs('experience')">Experience</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">Projects</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('contact.index')" :active="request()->routeIs('contact.*')">Contact</x-responsive-nav-link>
            @endif
        </div>

        @if (auth()->user()?->role === 'admin')
            <div class="border-t border-slate-100 px-4 py-3 sm:px-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-full border border-slate-200 px-4 py-2 text-start text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-slate-950">
                        Logout
                    </button>
                </form>
            </div>
        @elseif (auth()->check())
            <div class="border-t border-slate-100 px-4 py-4 sm:px-6">
                <p class="font-medium text-slate-900">{{ Auth::user()->name }}</p>
                <p class="mt-0.5 text-sm text-slate-500">{{ Auth::user()->email }}</p>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('myprofile')">My Profile</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        @else
            <div class="border-t border-slate-100 px-4 py-3 sm:px-6">
                <x-responsive-nav-link :href="route('login')">Login</x-responsive-nav-link>
            </div>
        @endif
    </div>
</nav>

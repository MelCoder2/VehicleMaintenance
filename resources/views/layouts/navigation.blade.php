<nav x-data="{ open: false }" class="border-b border-gray-700" style="background-color: #111111;">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        .nav-item {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
    </style>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-white font-bold text-lg tracking-widest uppercase">
                        <span style="color: #E8500A;">Rev</span>Track
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if (Auth::user()->is_admin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')"
                            class="text-gray-300 hover:text-orange-500 uppercase text-sm tracking-wider">
                            <span class="nav-item">
                                <i data-lucide="layout-dashboard" style="width:14px;height:14px;"></i>
                                {{ __('Admin Dashboard') }}
                            </span>
                        </x-nav-link>
                        <x-nav-link :href="route('admin.service-types.index')" :active="request()->routeIs('admin.service-types.*')"
                            class="text-gray-300 hover:text-orange-500 uppercase text-sm tracking-wider">
                            <span class="nav-item">
                                <i data-lucide="wrench" style="width:14px;height:14px;"></i>
                                {{ __('Add Services') }}
                            </span>
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                            class="text-gray-300 hover:text-orange-500 uppercase text-sm tracking-wider">
                            <span class="nav-item">
                                 <i data-lucide="layout-dashboard" style="width:14px;height:14px;"></i>
                                {{ __('Dashboard') }}
                            </span>
                        </x-nav-link>
                        <x-nav-link :href="route('maintenance.create')" :active="request()->routeIs('maintenance.create')"
    class="text-gray-300 hover:text-orange-500 uppercase text-sm tracking-wider">
    <span class="nav-item">
        <i data-lucide="wrench" style="width:14px;height:14px;"></i>
        {{ __('Browse') }}
    </span>
</x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 border text-sm leading-4 font-medium rounded-md transition ease-in-out duration-150"
                            style="border-color: #E8500A; color: #E8500A; background: transparent;">
                            <i data-lucide="user" style="width:13px;height:13px;"></i>
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            <span class="nav-item">
                                <i data-lucide="settings" style="width:13px;height:13px;"></i>
                                {{ __('Profile') }}
                            </span>
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="nav-item">
                                    <i data-lucide="log-out" style="width:13px;height:13px;"></i>
                                    {{ __('Log Out') }}
                                </span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-orange-500 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden" style="background-color: #111111;">
        <div class="pt-2 pb-3 space-y-1">
            @if (Auth::user()->is_admin)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    <span class="nav-item">
                        <i data-lucide="layout-dashboard" style="width:14px;height:14px;"></i>
                        {{ __('Admin Dashboard') }}
                    </span>
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.service-types.index')" :active="request()->routeIs('admin.service-types.*')">
                    <span class="nav-item">
                        <i data-lucide="wrench" style="width:14px;height:14px;"></i>
                        {{ __('Add Services') }}
                    </span>
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    <span class="nav-item">
                        <i data-lucide="gauge" style="width:14px;height:14px;"></i>
                        {{ __('Dashboard') }}
                    </span>
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('maintenance.create')" :active="request()->routeIs('maintenance.create')">
                    <span class="nav-item">
                        <i data-lucide="plus-circle" style="width:14px;height:14px;"></i>
                        {{ __(' Services') }}
                    </span>
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-700">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    <span class="nav-item">
                        <i data-lucide="settings" style="width:13px;height:13px;"></i>
                        {{ __('Profile') }}
                    </span>
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        <span class="nav-item">
                            <i data-lucide="log-out" style="width:13px;height:13px;"></i>
                            {{ __('Log Out') }}
                        </span>
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>lucide.createIcons();</script>
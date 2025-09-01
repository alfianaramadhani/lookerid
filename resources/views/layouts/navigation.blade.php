<nav x-data="{ open: false }" class="bg-white shadow-md fixed top-0 inset-x-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="flex items-center space-x-2">
                    <!-- <img src="/images/logo.png" alt="Logo" class="h-10 w-10"> -->
                    <img src="{{ asset('images/looker-id.jpg') }}" alt="Logo" class="h-12 w-auto object-contain rounded-full">

                    <span class="text-lg font-bold text-blue-600">Looker.ID</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden sm:flex sm:space-x-8">
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.lokers') }}"
                       class="nav-link {{ request()->routeIs('admin.lokers') ? 'active' : '' }}">
                        Kelola Loker
                    </a>
                @else
                    <a href="{{ route('user.dashboard') }}"
                       class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('user.lokers') }}"
                       class="nav-link {{ request()->routeIs('user.lokers') ? 'active' : '' }}">
                        Loker Saya
                    </a>
                @endif
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center space-x-4">
                <span class="text-gray-600 font-semibold">{{ Auth::user()->name }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="p-2 rounded-full hover:bg-gray-100">
                            <svg class="h-6 w-6 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                             onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="sm:hidden">
                <button @click="open = !open" class="p-2 rounded-md text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open }"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden bg-white border-t border-gray-200">
        <div class="px-4 py-3 space-y-2">
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="mobile-link">Dashboard</a>
                <a href="{{ route('admin.lokers') }}" class="mobile-link">Kelola Loker</a>
            @else
                <a href="{{ route('user.dashboard') }}" class="mobile-link">Dashboard</a>
                <a href="{{ route('user.lokers') }}" class="mobile-link">Loker Saya</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="mobile-link">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left mobile-link">Logout</button>
            </form>
        </div>
    </div>
</nav>

<!-- Tambahkan Style Tailwind -->
<style>
    .nav-link {
        padding: 8px 12px;
        border-radius: 8px;
        color: #374151;
        font-weight: 500;
    }
    .nav-link:hover {
        background-color: #f3f4f6;
        color: #2563eb;
    }
    .nav-link.active {
        color: #2563eb;
        font-weight: 700;
        background-color: #e0f2fe;
    }
    .mobile-link {
        display: block;
        padding: 8px 12px;
        color: #374151;
        border-radius: 8px;
    }
    .mobile-link:hover {
        background-color: #f3f4f6;
        color: #2563eb;
    }
</style>

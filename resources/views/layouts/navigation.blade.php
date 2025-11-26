<nav x-data="{ open: false }" class="border-b border-gray-100 bg-black bg-opacity-70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo personnalisé ou texte -->
                <div class="shrink-0 flex items-center">
                     <a href="{{ route('dashboard') }}">
                             <img src="{{ asset('images/gato-logo.png') }}" alt="GATO CONSTRUCTION" class="h-16 w-auto">
                     </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-blue-300">
                        🏡  Catalogue Immobilier
                    </x-nav-link>
                    
                    @auth
                        <x-nav-link :href="route('client.properties.index')" :active="request()->routeIs('client.properties.*')" class="text-white hover:text-purple-300">
                            🏠  Biens Clients Disponible
                        </x-nav-link>
                        
                        @if(Auth::user()->isAdmin())
                            <x-nav-link :href="route('admin.purchased-properties.index')" :active="request()->routeIs('admin.purchased-properties.*')" class="text-white hover:text-green-300">
                                💰 Transactions
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
                
            </div>

            <!-- Auth Section -->
            @auth
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-white hover:text-blue-200 transition">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ml-1 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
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
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <x-nav-link :href="route('login')" class="text-white hover:text-blue-300">{{ __('Login') }}</x-nav-link>
                <x-nav-link :href="route('register')" class="text-white hover:text-blue-300">{{ __('Register') }}</x-nav-link>
            </div>
            @endauth

            <!-- Hamburger (mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="text-white hover:text-gray-200 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Nav -->
    <div :class="{ 'block': open, 'hidden': !open }" class="sm:hidden hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:text-blue-300">
                🏡 Dashboard
            </x-responsive-nav-link>
            
            @auth
                <x-responsive-nav-link :href="route('client.properties.index')" :active="request()->routeIs('client.properties.*')" class="text-white hover:text-purple-300">
                    🏠 Mes Biens
                </x-responsive-nav-link>
                
                @if(Auth::user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.purchased-properties.index')" :active="request()->routeIs('admin.purchased-properties.*')" class="text-white hover:text-green-300">
                        💰 Transactions
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        @auth
        <div class="pt-4 pb-1 border-t border-gray-700 text-white">
            <div class="px-4">
                <div class="font-medium text-base">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-white hover:text-blue-300">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-white hover:text-blue-300">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
        @else
        <div class="pt-4 pb-1 border-t border-gray-700 text-white">
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('login')" class="text-white hover:text-blue-300">{{ __('Login') }}</x-nav-link>
                <x-responsive-nav-link :href="route('register')" class="text-white hover:text-blue-300">{{ __('Register') }}</x-nav-link>
            </div>
        </div>
        @endauth
    </div>
</nav>

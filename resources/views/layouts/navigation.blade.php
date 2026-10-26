<nav>
    <!-- Logo -->
    <a href="{{ route('dashboard') }}">
        <x-application-logo width="40" height="40" />
    </a>

    <!-- Navigation Links -->
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
        {{ __('Dashboard') }}
    </x-nav-link>

    <!-- Settings Dropdown -->
    <x-dropdown>
        <x-slot name="trigger">
            <button>{{ Auth::user()->name }} ▾</button>
        </x-slot>

        <x-slot name="content">
            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
            </x-dropdown-link>

            <!-- Authentication -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                    {{ __('Log Out') }}
                </x-dropdown-link>
            </form>
        </x-slot>
    </x-dropdown>
</nav>

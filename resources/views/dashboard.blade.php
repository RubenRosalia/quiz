<x-app-layout>
    <x-slot name="header">
        <h2>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div>
        <div>
            <div>
                <div>
                    {{ __("You're logged in!") }}
                    <img src="{{ Storage::url(Auth::user()->profile_picture) }}" width="100" alt="Profile picture">
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

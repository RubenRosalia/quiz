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
                    <p>User: {{ $role = Auth::User()->role }}</p>
                    @if ($role == 0)
                        <p>role default</p>
                    @endif

                    <img src="{{ Storage::url(Auth::user()->profile_picture) }}" width="100" alt="Profile picture">

                    @if (Route::has('quizzes.create'))
                        <p>
                            <a href="{{ route('quizzes.create') }}">
                                {{ __('Create Quiz') }}
                            </a>
                        </p>
                    @endif


                    @if (Route::has('quizzes.index'))
                        <p>
                            <a href="{{ route('quizzes.index') }}">
                                {{ __('View all quizzes') }}
                            </a>
                        </p>
                    @endif


                      @if (Route::has('categories.create'))
                        <p>
                            <a href="{{ route('categories.create') }}">
                                {{ __('Create category') }}
                            </a>
                        </p>
                    @endif

                      @if (Route::has('categories.index'))
                        <p>
                            <a href="{{ route('categories.index') }}">
                                {{ __('View all category') }}
                            </a>
                        </p>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

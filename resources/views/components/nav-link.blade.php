@props(['active'])

<a {{ $attributes }} @if ($active ?? false) aria-current="page" @endif>
    {{ $slot }}
</a>

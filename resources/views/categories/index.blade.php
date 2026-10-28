<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p>here comes the categories</p>


    @foreach ($categories as $category)

        <div>
            {{-- dipsplay quiz id in url and title. --}}
            <h2><a href="/categories/{{ $category->id }}">{{ $category->title}}</a></h2>
            <p>By: {{ $category->creator_id}}</p>
            <img src="{{ Storage::url($category->thumbnail) }}" width="100" alt="Image">

            {{-- Edit link. --}}
            {{-- <a href="/posts/{{ $post->id }}/edit">Edit</a> --}}

                @if (Route::has('categories.show'))
                        <p>
                            <a href="{{ route('categories.show', $category->id) }}">
                                {{ __('Quizzes associated with this category') }}
                            </a>
                        </p>
                    @endif


            {{-- Deleting category. --}}
            <form action="/categories/{{ $category->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete quiz?')">Delete</button>
            </form>

        </div>
    @endforeach

</body>
</html>
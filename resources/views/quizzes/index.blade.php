<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p>here comes the quizzes</p>


    @foreach ($quizzes as $quiz)

        <div>
            {{-- dipsplay quiz id in url and title. --}}
            <h2><a href="/quizzes/{{ $quiz->id }}">{{ $quiz->title}}</a></h2>
            <p>By: {{ $quiz->creator_id}}</p>

            {{-- Edit link. --}}
            {{-- <a href="/posts/{{ $post->id }}/edit">Edit</a> --}}

            {{-- Deleting quiz. --}}
            <form action="/quizzes/{{ $quiz->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete quiz?')">Delete</button>
            </form>

            <a href="{{ route('questions.create', $quiz) }}">Add questions</a>


        </div>
    @endforeach

</body>
</html>
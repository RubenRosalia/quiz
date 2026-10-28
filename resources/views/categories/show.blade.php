<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Quizzes in {{ $category->title}}</h1>

    @foreach ($category->$quizzes as $quiz)
        <div>
            <h2>{{$quiz->title}}</h2>
        <p>Difficulty: {{$quiz->difficulty}}</p>
        </div>
        @empty
        <p>No quizzes in this category.</p>
        @endempty
    @endforeach
</body>
</html>
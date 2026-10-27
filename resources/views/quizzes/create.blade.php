<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Create a quiz</h1>

    <form method="POST" action="{{ route('quizzes.store')}}">
        @csrf

        <input type="hidden" id="creator_id" value="{{Auth::user()->id}}">
        <label for="title">title</label>
        <input type="text" id="title" name="title">
        <label for="difficulty">difficulty</label>

        <select id="difficulty" name="difficulty">
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select>

        <button type="submit">Create Quiz</button>
    </form>
</body>
</html>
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
    <p>User: {{ $role = Auth::User()->name }}</p>
    @if ($role == 0)
        <p>role default</p>
        <p>test</p>
    @endif


    <p>ID: {{ $creator_id = Auth::User()->id }}</p>

    <form method="POST" action="{{ route('quizzes.store') }}">
        @csrf

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty">
            <option value="Select Category" disabled selected>Select Category</option>
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>
        @error('difficulty')
            <p>{{ $message }}</p>
        @enderror

        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->title }}</option>
            @endforeach
        </select>
        @error('category_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Create Quiz</button>
    </form>

</body>

</html>

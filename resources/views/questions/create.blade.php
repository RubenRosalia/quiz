<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add question</title>
</head>
<body>
    <h1>Add a question to: {{ $quiz->title }}</h1>

    {{-- Success message after saving. --}}
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    {{-- All validation errors. --}}
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST" action="{{ route('questions.store', $quiz) }}">
        @csrf

        <label for="question">Question</label>
        <input type="text" id="question" name="question" value="{{ old('question') }}">

        <p>Select the right option:</p>

        @for ($i = 0; $i < 4; $i++)
            <div>
                <input type="radio" name="correct" value="{{ $i }}">
                <input type="text" name="options[{{ $i }}]" value="{{ old('options.' . $i) }}">
            </div>
        @endfor

        <button type="submit">Save question</button>
    </form>
</body>
</html>

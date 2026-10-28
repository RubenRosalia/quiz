<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz</title>
</head>
<body>
    <h1>Welcome to Quiz</h1>
     @if(Route::has('register'))
        <p> <a href="{{route('dashboard')}}">{{__('Dashboard') }}</a>
        </p>
        @endif

</body>
</html>

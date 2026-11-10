<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ponuka kurzov</title>
</head>
<body>
    <h1>Ponuka kurzov</h1>
    <p>Ukážkové údaje — zatiaľ bez databázy.</p>

    <ul>
        @foreach ($courses as $course)
            <li>{{ $course['name'] }} — kapacita: {{ $course['capacity'] }}</li>
        @endforeach
    </ul>
</body>
</html>

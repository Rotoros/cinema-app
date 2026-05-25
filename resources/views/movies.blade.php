<!DOCTYPE html>
<html>
<head>
    <title>CineZone</title>
</head>
<body>

    <h1>Lista de películas</h1>

    @foreach($movies as $movie)
        <div>
            <h3>{{ $movie->title }}</h3>
            <p>Género: {{ $movie->genre }}</p>
        </div>
        <hr>
    @endforeach

</body>
</html>
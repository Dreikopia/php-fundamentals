<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movies</title>
</head>
<body>
    <?php
        $movies = [
            [
                'name'        => 'Inception',
                'actor'   => 'Leonardo DiCaprio',
                'releaseYear' => 2010,
            ],
            [
                'name'        => 'Interstellar',
                'actor'   => 'Matthew McConaughey',
                'releaseYear' => 2014,
            ],
            [
                'name'        => 'The Dark Knight',
                'actor'   => 'Christian Bale',
                'releaseYear' => 2008,
            ],
            [
                'name'        => 'Parasite',
                'actor'   => 'Song Kang-ho',
                'releaseYear' => 2019,
            ],
            [
                'name'        => 'The Shawshank Redemption',
                'actor'   => 'Tim Robbins',
                'releaseYear' => 1994,
            ],
            [
                'name'        => 'The Godfather',
                'actor'   => 'Marlon Brando',
                'releaseYear' => 1972,
            ],
            [
                'name'        => 'Titanic',
                'actor'   => 'Leonardo DiCaprio',
                'releaseYear' => 1997,
            ],
            [
                'name'        => 'Forrest Gump',
                'actor'   => 'Tom Hanks',
                'releaseYear' => 1994,
            ],
            [
                'name'        => 'The Matrix',
                'actor'   => 'Keanu Reeves',
                'releaseYear' => 1999,
            ],
            [
                'name'        => 'Gladiator',
                'actor'   => 'Russell Crowe',
                'releaseYear' => 2000,
            ],
        ];

        function filter(array $items, callable $fn): array
        {
            $filteredItems = [];

            foreach ($items as $item) {
                if ($fn($item)) {
                    $filteredItems[] = $item;
                }
            }

            return $filteredItems;
        }

        $filteredMovies = filter($movies, function ($movie) {
            return $movie['releaseYear'] >= 2010;
        });
    ?>

    <h1>Movie Collection</h1>

    <ul>
        <?php foreach ($filteredMovies as $movie) : ?>
            <li>
                <?= htmlspecialchars($movie['name']) ?>
                (<?= $movie['releaseYear'] ?>)
                - Starring <?= htmlspecialchars($movie['actor']) ?>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
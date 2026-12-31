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
                'name'        => 'Project Hail Mary',
                'director'    => 'Phil Lord & Christopher Miller',
                'releaseYear' => 2026,
                'purchaseUrl' => 'http://example.com',
            ],
            [
                'name'        => 'The Odyssey',
                'director'    => 'Christopher Nolan',
                'releaseYear' => 2026,
                'purchaseUrl' => 'http://example.com',
            ],
            [
                'name'        => 'Avengers: Doomsday',
                'director'    => 'Russo Brothers',
                'releaseYear' => 2026,
                'purchaseUrl' => 'http://example.com',
            ],
            [
                'name'        => 'Spider-Man: Brand New Day',
                'director'    => 'Destin Daniel Cretton',
                'releaseYear' => 2026,
                'purchaseUrl' => 'http://example.com',
            ],
        ];

        function filteredBydirector($movies, $director){
            $filteredDirector = [];

            foreach($movies as $movie){
                if($movie['director'] === $director){
                    $filteredDirector[] = $movie;
                };
            };

            return $filteredDirector;
        }
    ?>

    <h1>Latest Movies of 2026</h1>

    <ul>
        <?php foreach (filteredBydirector($movies, 'Christopher Nolan') as $movie) : ?>
            <li>
                <a href="<?= $movie['purchaseUrl'] ?>">
                    <?= ($movie['name']) ?>
                    (<?= $movie['releaseYear'] ?>)
                    - Directed by <?= ($movie['director']) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>

</body>
</html>
<!DOCTYPE html>
<?php
    class Author{
        public function __construct(
            public string $nombre_author,
            public string $fecha_publicacion,
            public array $libros
        ){

        }
    }
    $author = new Author(
        nombre_author:'picaso',
        fecha_publicacion:'25/05/1993',
        libros:[
            'Escritos', 
            'Estructuras de la invención', 
            'confluencias'
        ]
    )
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obras de <?= $author->nombre_author ?></title>
</head>
<body>
    <h5>Las obras de <?= $author->nombre_author ?></h5>
    <ul>
        <?php foreach($author->libros as $libro): ?>
            <li><?= $libro ?></li>
        <?php endforeach ?>
    </ul>    
</body>
</html>
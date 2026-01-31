<!DOCTYPE html>
<?php
    $source="Curso profesional de php y Laravel";
    $tags=[
        'HTML',//0
        'CSS',//1
        'JavaScript',//2
        'PHP'//3
    ];

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $source; ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $source; ?></h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Eos, facere nam! Ut rerum sunt saepe dicta dignissimos cupiditate sit officiis repudiandae. Illo earum nihil asperiores similique impedit, fugiat autem tempora.</p>
    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <li><?= $tags[0] ?></li>
            <li><?= $tags[1] ?></li>
            <li><?= $tags[2] ?></li>
            <li><?= $tags[3] ?></li>
        </ul>
    </p>

</body> 
</html>
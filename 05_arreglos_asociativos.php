<!DOCTYPE html>
<?php
    $source=[
        'title'=>'Curso profesional de PHP y Larabel',
        'subtitle'=>'Aprende PHP y Laravel desde Cero',
        'descripcion'=>'Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsam velit assumenda saepe similique corporis molestias, quis ab enim debitis harum et amet, qui aspernatur omnis est vel aut natus nesciunt?',
        'tags'=>[
            'php',
            'Laravel',
            'JavaScript',
            'HTML',
            'CSS',
            'MySQL'
        ]
    ];
    $lecciones=[
        'title'=>'Lecciones de Curso profesional de PHP y Larabel',
        'subtitle'=>'Lecciones de principales de php y laravel',
        'descripcion'=>'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Amet in ab harum necessitatibus labore temporibus obcaecati aut. Rerum aliquid facilis velit enim sit! Molestiae impedit quasi magnam laboriosam quaerat dolorum.',
        'tags'=>[
            'Leccion 1',
            'leccion 2',
            'leccion 3',
            'leccion 4',
            'leccion 5'
        ]
    ]

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $source['title']; ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $source['title']; ?></h1>
    <h2><?= $source['subtitle'] ?></h2>
    <p><?= $source['descripcion'] ?></p>
    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach($source['tags'] as $tag): ?>
            <li><?= $tag ?></li>
 
            <?php endforeach; ?>
        </ul>
    </p>
    <h1>Bienvenido a <?= $lecciones['title'] ?></h1>
    <h2>Bienvenido al las <?= $lecciones['subtitle'] ?></h2>
    <p><?= $lecciones['descripcion'] ?></p>
    <ul>
        <?php foreach($lecciones['tags'] as $leccion): ?>
            <li><?= $leccion ?></li>
        <?php endforeach; ?>
    </ul>

</body> 
</html>
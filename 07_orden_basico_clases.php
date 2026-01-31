<!DOCTYPE html>
<?php
    require "Course.php";
    $source = new Course(
        'Curso Profesiona del PHP y Laravel',
        'Aprende PHP y Laravel desde cero',
        'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eligendi provident, blanditiis nemo ea rem unde voluptatem cupiditate voluptatibus dignissimos earum molestiae nihil modi, minus reiciendis suscipit commodi dolore beatae iusto!',
        ['PHP', 'Laravel', 'JavaScipt', 'HTML', 'CSS']
    );
    $source->addTag("Perl");
    $source->addTag('Python');
    $source->addTag("Ruby on Rails");
    $source->addTag("PHP");
    $source->addTag('');
    $source->addTag('.net');
    $source->addTag('MySql');
    $source->addTag('Postgres');


?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $source->getTitle(); ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $source->getTitle(); ?></h1>
    <h2><?= $source->getSubtitle() ?></h2>
    <p><?= $source->getDescripcion() ?></p>
    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach($source->getTags() as $tag): ?>
            <li><?= $tag ?></li>
            <?php endforeach; ?>
        </ul>
    </p>

</body> 
</html>
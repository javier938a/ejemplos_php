<!DOCTYPE html>
<?php
    $source="Curso profesional de php y Laravel";
    $tags=[
        'HTML',//0
        'CSS',//1
        'JavaScript',//2
        'PHP',//3
        'python',
        'window'
    ];

    $tags2=[
        'perros',
        'gatos',
        'pollos',
        'gallinas'
    ];

    $tags3=[
        'leche',
        'cocoa',
        'frutas',
        'mango'
    ];

    $aceites=[
        'Oliva',
        'Coco',
        'almendras',
        'maiz',
        'mani'
    ]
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
            <?php
                /*foreach($tags as $tag){
                   echo "<li>$tag</li>" ;
                }*/
            ?>
            <?php foreach($tags as $tag): ?>
                <li><?= $tag ?></li>
            <?php endforeach; ?>
            <?php foreach($tags2 as $tag): ?>
                <li><?= $tag ?></li>
            <?php endforeach; ?>
            
            <?php  
                foreach($tags3 as $tag){
                    echo "<li>$tag</li>";
                }
            ?>
            <?php
                foreach($aceites as $aceite){
                    echo "<li>$aceite</li>";
                }
            ?>
            <?php foreach($aceites as $aceite): ?>
                <li><?= $aceite ?></li>
            <?php endforeach; ?>

            <?php
                foreach($tags as $tag){
                    echo "<li>$tag</li>";
                }
            ?>
            <?php foreach($tags2 as $tag): ?>
                <li><?= $tag ?></li>
            <?php endforeach; ?>

        </ul>
    </p>

</body> 
</html>
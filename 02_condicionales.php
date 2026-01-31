<!DOCTYPE html>
<?php
    $source="Curso profesional de php y Laravel";
    $archived=true;
    $status=$archived ? "archivado":"no activo"//operador terniario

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
    
    <?php
        /*
            if($archived){
                echo "El curso esta archivado";
            }else{
                echo "El curso no esta archivado";
            }
        */
    ?>
    <p>Este curso esta <?= $status ?></p>
</body> 
</html>
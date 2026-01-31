<!DOCTYPE html>
<?php
    //Sintaxis Antigua
    class Course{
        public $title;
        public $subtitle;
        public $descripcion;
        public $tags;
        public function __construct($title, $subtitle, $descripcion, $tags){
            $this->title=$title;
            $this->subtitle=$subtitle;
            $this->descripcion=$descripcion;
            $this->tags=$tags;
        }
    }

    class Course2{
        public function __construct(
            public string $title,
            public string $subtitle,
            public string $descripcion,
            public array $tags
        ){
            //contructor code here
        }
    }

    $source = new Course(
        'Curso Profesiona del PHP y Laravel',
        'Aprende PHP y Laravel desde cero',
        'Lorem ipsum dolor, sit amet consectetur adipisicing elit. Eligendi provident, blanditiis nemo ea rem unde voluptatem cupiditate voluptatibus dignissimos earum molestiae nihil modi, minus reiciendis suscipit commodi dolore beatae iusto!',
        ['PHP', 'Laravel', 'JavaScipt', 'HTML', 'CSS', 'MySQL']
    );
    $source2=new Course2(
        title:'Curso Profesional de PHP y Laravel',
        subtitle:'Aprende desde cero y crea aplicaciones web completas utilizando PHP',
        descripcion:'En este curso aprenderas a desarrollar aplicaciones aplicaciones web completas utilizando PHP',
        tags:['PHP', 'Laravel', 'Desarrollo Web', 'Backend', 'Programacion']
    );

?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $source2->title; ?></title>
</head>
<body>
    <h1>Bienvenido al <?= $source2->title; ?></h1>
    <h2><?= $source2->subtitle ?></h2>
    <p><?= $source2->descripcion ?></p>
    <p>
        <strong>Etiquetas:</strong>
        <ul>
            <?php foreach($source2->tags as $tag): ?>
            <li><?= $tag ?></li>
            <?php endforeach; ?>
        </ul>
    </p>

</body> 
</html>
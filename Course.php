<?php
    class Course{
        public function __construct(
            protected string $title, 
            protected string $subtitle, 
            protected string $descripcion, 
            protected array $tags
        ){
            
        }

        public function __get($name)
        {
            if(property_exists($this, $name)){
                //echo $this->$name; imprime cada valor de la propiedad $name duplica los resultado
                return $this->$name;
            }
            return null;
        }
        public function __toString()
        {
            $html="<h1>{$this->title}</h1>";
            $html.="<h2>{$this->subtitle}</h2>";
            $html.="<p>{$this->descripcion}</p>";
            $html.="<h3>Tags:</h3>";
            $html.="<ul>";
            foreach($this->tags as $tag){
                $html.="<li>{$tag}</li>";
            };
            $html.="</ul>";
            return $html;
        }
        public function setTitle(string $title):void{
            $this->title=$title;
        }
        public function setSubtitle(string $subtitle):void{
            $this->subtitle=$subtitle;
        }
        public function setDescripcion(string $descripcion):void{
            $this->descripcion=$descripcion;
        }
        public function addTag(string $tag):void{//actualiza los elementos del arreglo
            if (in_array($tag, $this->tags)){//evita que se repitan elementos en el arreglo
                return;
            }
            if(empty($tag)){//verifica que la etiqueta este vacio
                return;
            }
            //validando que no hayan mas de 5 etiquetas
            if(count($this->tags)>=5){
                return;
            }
            $this->tags[]=$tag;
        }

    }
<?php

    class Fruit {
        public $name;
        protected $color;
        private $weight;
    }

    $mango = new Fruit();
    echo $mango->name = 'Mangga';
    echo $mango->color = 'Orange'; // Error
    echo $mango->weight = 1; // Error
?>
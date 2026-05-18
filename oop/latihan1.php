<?php

    class Fruit {
        // property
        public $name;
        public $color;

        // method
        function getName() {
            return $this->name;
        }

        function getColor() {
            return $this->color;
        }        
    }

    $apel = new Fruit();
    echo $apel->name = 'Apple';
    echo $apel->color = 'Red';
    echo '<br><br>';

    $banana = new Fruit();
    $banana->name = 'Banana';
    $banana->color = 'Yellow';

    // Tampilkan
    echo $apel->getName();
    echo $apel->getColor();
    echo '<br><br>';
    echo $banana->getName();
    echo $banana->getColor();
?>
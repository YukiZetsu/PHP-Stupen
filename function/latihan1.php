<?php

    $str = 'Belajar bahasa pemrORGaman php';

    $str = strtoupper($str);
    echo '<br>' . $str;

    $str = strtolower($str);
    echo '<br>' . $str;

    $str = ucfirst($str);
    echo '<br>' . $str;

    $str = ucwords($str);
    echo '<br>' . $str;

    echo '<br><br><br>';

    $fruits = ['Pepaya', 'Apel', 'Mangga'];

    sort($fruits);

    foreach ($fruits as $fruit) {
        echo $fruit . '<br>';
    }

    echo '<hr>';

    arsort($fruits);

    foreach ($fruits as $fruit) {
        echo $fruit . '<br>';
    }
?>
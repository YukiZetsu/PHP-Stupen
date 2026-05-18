<?php

    function salam() {
        echo '<br>Selamat pagi teman-teman';
    }

    function sapa($kawan) {
        echo '<br>Selamat pagi ' . $kawan;
    }

    function kabar($kawan='Budi') {
        echo '<br>Hai apa kabar? ' . $kawan;
    }

    salam();

    $nama = 'Dika';
    sapa($nama); 

    kabar($nama);

?>
<?php

    class Lingkaran {
        private $jarijari;
        const PHI = 3.14;

        // constructor
        function __construct($r)
        {
            $this->jarijari = $r;
        }

        function getLuas(){
            return self::PHI * $this->jarijari * $this->jarijari;
        }

        function getKeliling() {
            return 2 * self::PHI * $this->jarijari;
        }
    }
    
    echo 'Nilai PHI= ' . Lingkaran::PHI;
    $lingkarang1 = new Lingkaran(10);
    $lingkarang2 = new Lingkaran(4);

    echo '<br>Luas Lingkaran 1 adalah ' . $lingkarang1->getLuas();
    echo '<br>Luas Lingkaran 2 adalah ' . $lingkarang2->getLuas();

    echo '<br><br>';

    echo '<br>Luas Lingkaran 1 adalah ' . $lingkarang1->getKeliling();
    echo '<br>Luas Lingkaran 2 adalah ' . $lingkarang2->getKeliling();

?>

<?php

for ($i = 1; $i <= 50; $i++) {

    // Jika habis dibagi 3 dan 5
    if ($i % 3 == 0 && $i % 5 == 0) {
        echo "Upin dan Ipin selamanya <br>";
        echo"<br>";

    // Jika habis dibagi 3
    } elseif ($i % 3 == 0) {
        echo "Ipin <br>";
        echo"<br>";

    // Jika habis dibagi 5
    } elseif ($i % 5 == 0) {
        echo "Upin <br>";
        echo "<br>";

    // Jika tidak memenuhi
    } else {
        echo $i . "<br>";
    }
}

?>
<?php
/*
$frutta = ["mela", "pera", "arancia"];
echo $frutta[0] . "<br>";
$frutta[0] = "orange";
unset($frutta[3]);
echo $frutta[2];
foreach ($frutta as $frutta) {
    echo "$frutta<br>";
}
?> 



$numeri = [];
for ($i = 0; $i < 10; $i++) {
    $numeri[] = rand(1, 100); 
}


echo "Numeri maggiori di 50: ";
foreach ($numeri as $n) {
    if ($n > 50) {
        echo $n . " ";
    }
}
?>*/

$rows = 4;

for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "* ";
    }
}

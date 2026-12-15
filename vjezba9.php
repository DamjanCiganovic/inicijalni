<?php

function kvadrat($broj) {
    return $broj * $broj;
}

echo kvadrat(7);
echo "<br>";

echo kvadrat(kvadrat(2));
echo "<br>";

function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ',', '.') . " €";
}

echo formatirajCijenu(1234.5);

echo "<br>";



function a($x){
    echo $x * 2;
}

function b($x){
    return $x * 2;
}

echo "<br>";
echo b(5) + 1;
echo "<br>";

echo "<br>";
a(5);
echo "<br>";

echo "<br>";
$r = a(5);
var_dump($r);
echo "<br>";

echo "<br>";
echo b(b(3));
echo "<br>";


function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}
echo "<br>";
echo ukupnoSPdv(100);
echo "<br>";
echo "<br>";
echo ukupnoSPdv(100, 0.13);
echo "<br><br>";

function trajanje($minute) {
    $sati = floor($minute / 60);
    $ostatak = $minute % 60;

    if ($sati == 0) {
        return $ostatak . " min";
    }

    return $sati . " h " . $ostatak . " min";
}

echo trajanje(135);
echo "<br>";

echo trajanje(45);
echo "<br>";
echo "<br>";
echo "<br>";

$pdv = 0.25;

function sPdv($cijena) {
    return $cijena * (1 + $pdv); 
}

$brojac = 5;
function povecaj($brojac) {
    $brojac++;
    return $brojac;
}
echo povecaj($brojac);
echo "<br>";
echo $brojac;
echo "<br>";

?>

<?php
//A1
$dani = ["Ponedjeljak", "Utorak", "Srijeda", "Četvrtak", "Petak", "Subota", "Nedjelja"];

echo $dani[0];
echo "<br>";
echo $dani[count($dani) -1];

echo "<br>";

echo "<br>";
for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . "<br>";
}

echo "<br>";
echo "<br>";
//A2

echo "<ol>";

foreach ($dani as $dan) {
    echo "<li>$dan</li>";
}
echo "</ol>";

echo "<br>";
$brojevi = [4, 8, 15, 16, 23];
$brojevi[] = 42;
$brojevi[1] = 9;
echo $brojevi[6];



?>
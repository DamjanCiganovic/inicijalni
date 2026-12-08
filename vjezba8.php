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
echo "<br>";
echo "<br>";
//B1
$tvrtka = [
    "naziv" => "Auto servis Ciganović",
    "grad" => "Lipik",
    "godinaOsnutka" => 2008
];
echo $tvrtka["naziv"] . " iz grada  " . $tvrtka["grad"] . " radi od " . $tvrtka["godinaOsnutka"] . ".";
echo "<br>";
echo "<br>";
$tvrtka["email"] = "info@autoservis.hr";

foreach ($tvrtka as $kljuc => $vrijednost) {
    echo $kljuc . ": " . $vrijednost . "<br>";
}
//B2
echo "<br>";
echo "<br>";

$usluge = [
    ["naziv" => "Procjena rizika", "cijena" => 300],
    ["naziv" => "Sigurnosna analiza", "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika", "cijena" => 300],
    
];

$zbroj = 0;
$najskuplja = $usluge[0];
$brojJeftinijih = 0;

foreach ($usluge as $usluga) {

    $zbroj += $usluga["cijena"];

    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;
    }

    if ($usluga["cijena"] < 500) {
        $brojJeftinijih++;
    }
}

echo "Zbroj svih cijena: " . $zbroj . " €<br>";
echo "<br>";

echo "Najskuplja usluga: " . $najskuplja["naziv"] . 
     " - " . $najskuplja["cijena"] . " €<br>";
     echo "<br>";

echo "Broj usluga jeftinijih od 500 €: " . $brojJeftinijih;
echo "<br>";
echo "<br>";
echo "<br>";
//B3
$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo number_format($prosjek, 2, ",", ".");
echo "<br>";
echo "<br>";

rsort($ocjene);

echo implode(", ", $ocjene);

$jezici = explode(",", "HTML,CSS,PHP,SQL");
echo "<br>";
echo "<ul>";

foreach ($jezici as $jezik) {
    echo "<li>" . $jezik . "</li>";
}

echo "</ul>";

?>
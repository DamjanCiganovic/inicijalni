<?php
$dan = (int) date("N"); 
$sat = (int) date("G"); 

$poruka = "Zatvoreno";
$klasa = "zatvoreno";

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno — radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno — radimo do 13:00";
    $klasa = "otvoreno";
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
<h2>Radno vrijeme</h2>

<table>
    <tr>
        <th>Dan</th>
        <th>Radno vrijeme</th>
    </tr>
    <tr>
        <td>Ponedjeljak – petak</td>
        <td>08:00 – 16:00</td>
    </tr>
    <tr>
        <td>Subota</td>
        <td>09:00 – 13:00</td>
    </tr>
    <tr>
        <td>Nedjelja</td>
        <td>Zatvoreno</td>
    </tr>
</table>

<p class="<?= $klasa ?>">
    <?= $poruka?>
</p>

    


</body>
</html>

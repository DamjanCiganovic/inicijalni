<?php
//TSD-4RT | DC | 22.09.2026. 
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

$godina = 2026;
?>
<p class="<?= $klasa ?>"><?= $poruka ?></p>
<p>&copy; <?php echo date("Y"); ?> Sva prava pridržana.</p>
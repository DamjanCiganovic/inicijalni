<?php
$naslovStranice = "Usluge";

const PDV = 0.25;
const CIJENA_PO_RACUNALU = 12;
const POPUST = 0.10;

$usluge = [
    [
        "naziv" => "Procjena rizika",
        "opis" => "Detaljna procjena svih potencijalnih sigurnosnih rizika i ranjivosti sustava",
        "cijena" => 450
    ],
    [
        "naziv" => "Sigurnosna analiza",
        "opis" => "Sveobuhvatna analiza mrežne infrastrukture i sigurnosnih protokola tvrtke.",
        "cijena" => 1280
    ],
    [
        "naziv" => "Edukacija zaposlenika",
        "opis" => "Interaktivne radionice i simulacije za podizanje svijesti zaposlenika o cyber prijetnjama.",
        "cijena" => 300
    ],
   
    [
        "naziv" => "Instalacija antivirusa",
        "opis" => "Povoljna instalacija antivirusa koja stiti vase racunalo.",
        "cijena" => 60
    ]
];

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usluge i Cjenik - Aegis Security</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <?php include 'zaglavlje.php'; ?>
    <main class="main-content">

        <!-- Hero Sekcija -->
        <section class="pricing-hero">
            <span class="badge">Fleksibilni Paketi Zaštite</span>
            <h1>Sigurnosna rješenja prilagođena vašem poslovanju</h1>

            <p>
                Odaberite paket koji odgovara potrebama i veličini vašeg tima.
                Transparentni uvjeti bez skrivenih troškova.
            </p>

        </section>

        <section class="pricing-section">
            <h2 class="text-center">Pregled cijena usluga</h2>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Usluga</th>
                            <th>Opis</th>
                            <th class="text-right">Bez PDV-a</th>
                            <th class="text-right">PDV (25%)</th>
                            <th class="text-right">Ukupno</th>
                            <th class="text-right">Za članove (-15%)</th>
                        </tr>
                    </thead>
                 <tbody>

                    <?php

                    $zbroj = 0;

                    foreach ($usluge as $usluga) {

                        $cijena = $usluga["cijena"];

                        $pdv = $cijena * PDV;

                        $ukupno = $cijena + $pdv;

                        $clanovi = round($ukupno * 0.85);

                        $zbroj += $ukupno;

                    ?>

                        <tr>

                            <td>
                                <?php echo $usluga["naziv"]; ?>
                            </td>

                            <td>
                                <?php echo mb_substr($usluga["opis"], 0, 40) . '...'; ?>
                            </td>

                            <td class="text-right">
                                <?php echo number_format($cijena, 2, ',', '.'); ?> €
                            </td>

                            <td class="text-right">
                                <?php echo number_format($pdv, 2, ',', '.'); ?> €
                            </td>

                            <td class="text-right font-bold">
                                <?php echo number_format($ukupno, 2, ',', '.'); ?> €
                            </td>

                            <td class="text-right text-success-custom">
                                <?php echo number_format($clanovi, 0, ',', '.'); ?> €
                            </td>

                        </tr>

                    <?php
                    }
                    ?>
                        <tr>
                            <td colspan="4"><strong>Zbroj</strong></td>

                            <td class="text-right font-bold">
                                <?php echo number_format($zbroj, 2, ',', '.'); ?> €
                            </td>

                            <td></td>
                        </tr>

                    </tbody>

                </table>

                <table class="custom-table">                  
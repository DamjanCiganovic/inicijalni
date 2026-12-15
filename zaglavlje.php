
<!DOCTYPE html>
<html lang="hr">
<!-- TSD-4RT | DC | 22.09.2026. -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($naslovStranice ?? 'Aegis Security', ENT_QUOTES, 'UTF-8') ?>
    </title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
$izbornik = [
    "index.php" => "Početna",
    "o-nama.php" => "O nama",
    "usluge.php" => "Usluge",
    "kontakt.php" => "Kontakt",
    "blog.php" => "Blog"
];
?>

<header class="main-header">
    <div class="header-container">

        <a href="index.php" class="logo">
            <i class="fas fa-shield-alt"></i>
            <span>Aegis Security</span>
        </a>

        <nav class="main-nav">
            <ul>
                <?php foreach ($izbornik as $datoteka => $tekst): ?>
                    <li>
                        <a href="<?= htmlspecialchars($datoteka, ENT_QUOTES, 'UTF-8') ?>"
                           class="<?= ($trenutnaStranica ?? '') === $datoteka ? 'active' : '' ?>">
                            <?= htmlspecialchars($tekst, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

    </div>
</header>
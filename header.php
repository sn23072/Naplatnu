<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $naslov ?></title>
    <meta name="description" content="<?= $opis ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/stil.css">
</head>
<body class="<?= isset($pozadina) ? 'sa-pozadinom' : '' ?> <?= isset($tamniHeder) ? 'tamni-heder' : '' ?>">

<header class="vrh">
    <a href="index.php" class="logo">
        <img src="slike/logo-mapa.svg" alt="Mapa Crne Gore" class="logo-mapa">
        <span>na platnu</span>
    </a>

    <nav class="meni">
        <a href="index.php" class="<?= $aktivna == 'pocetna' ? 'aktivan' : '' ?>">Mapa</a>
        <a href="slikari.php" class="<?= $aktivna == 'slikari' ? 'aktivan' : '' ?>">Slikari</a>
        <a href="predlozi.php" class="<?= $aktivna == 'predlozi' ? 'aktivan' : '' ?>">Predloži mjesto</a>
    </nav>
</header>

<?php
require "baza.php";

$pojam = isset($_GET["pojam"]) ? trim($_GET["pojam"]) : "";
$trazi = "%" . $pojam . "%";

$upit = mysqli_prepare($konekcija, "SELECT mjesto, opstina, COUNT(*) AS broj, MIN(slika) AS slika FROM radovi WHERE mjesto LIKE ? OR opstina LIKE ? GROUP BY mjesto, opstina ORDER BY mjesto");
mysqli_stmt_bind_param($upit, "ss", $trazi, $trazi);
mysqli_stmt_execute($upit);
$mjesta = mysqli_stmt_get_result($upit);

$upit = mysqli_prepare($konekcija, "SELECT * FROM slikari WHERE ime LIKE ?");
mysqli_stmt_bind_param($upit, "s", $trazi);
mysqli_stmt_execute($upit);
$slikari = mysqli_stmt_get_result($upit);

$broj = mysqli_num_rows($mjesta) + mysqli_num_rows($slikari);

$naslov = "Pretraga: " . htmlspecialchars($pojam) . " | Crna Gora na platnu";
$opis = "Rezultati pretrage slika i slikara Crne Gore.";
$aktivna = "pocetna";
require "header.php";
?>

<main>
    <section class="zaglavlje-stranice">
        <a href="index.php" class="nazad">← Nazad na mapu</a>
        <p class="nadnaslov">Pretraga</p>
        <h1>„<?= htmlspecialchars($pojam) ?>”</h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="uvod-tekst">Pronađeno rezultata: <?= $broj ?></p>

        <form action="pretraga.php" method="get" class="pretraga">
            <input type="text" name="pojam" value="<?= htmlspecialchars($pojam) ?>" placeholder="Potražite mjesto ili slikara">
            <button type="submit" class="dugme">Traži</button>
        </form>
    </section>

    <section class="sekcija">
        <?php if ($broj == 0) { ?>
            <div class="prazno">
                <p class="prazno-ikona">🔍</p>
                <h2>Ovo mjesto još nije naslikano</h2>
                <p>Predložite ga slikarima, pa ako skupi 100 glasova, slikari mogu poslati ponudu.</p>
                <a href="predlozi.php" class="dugme">Predloži mjesto</a>
            </div>
        <?php } ?>

        <div class="rezultati">
            <?php while ($m = mysqli_fetch_assoc($mjesta)) { ?>
                <a href="opstina.php?ime=<?= urlencode($m['opstina']) ?>" class="rezultat">
                    <img src="slike/radovi/<?= $m['slika'] ?>" alt="<?= $m['mjesto'] ?>">
                    <div>
                        <h3><?= $m['mjesto'] ?></h3>
                        <p>📍 <?= $m['opstina'] ?> · slika: <?= $m['broj'] ?></p>
                    </div>
                </a>
            <?php } ?>

            <?php while ($s = mysqli_fetch_assoc($slikari)) { ?>
                <a href="slikar.php?id=<?= $s['id'] ?>" class="rezultat">
                    <?php if ($s['slika'] != "") { ?>
                        <img src="slike/slikari/<?= $s['slika'] ?>" alt="<?= $s['ime'] ?>">
                    <?php } else { ?>
                        <div class="inicijali"><?= mb_substr($s['ime'], 0, 1) ?></div>
                    <?php } ?>
                    <div>
                        <h3><?= $s['ime'] ?></h3>
                        <p>Slikar</p>
                    </div>
                </a>
            <?php } ?>
        </div>
    </section>
</main>

<?php require "footer.php"; ?>

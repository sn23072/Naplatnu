<?php
require "baza.php";

$id = $_GET["id"];

$upit = mysqli_prepare($konekcija, "SELECT * FROM slikari WHERE id = ?");
mysqli_stmt_bind_param($upit, "i", $id);
mysqli_stmt_execute($upit);
$slikar = mysqli_fetch_assoc(mysqli_stmt_get_result($upit));

if (!$slikar) {
    header("Location: slikari.php");
    exit;
}

$upit = mysqli_prepare($konekcija, "SELECT * FROM radovi WHERE slikar_id = ? ORDER BY opstina, mjesto");
mysqli_stmt_bind_param($upit, "i", $id);
mysqli_stmt_execute($upit);
$radovi = mysqli_stmt_get_result($upit);

$naslov = $slikar['ime'] . " – slike i biografija | Crna Gora na platnu";
$opis = "Biografija i djela slikara " . $slikar['ime'] . ". Pogledajte slike Crne Gore i naručite sliku.";
$aktivna = "slikari";
require "header.php";
?>

<main>
    <section class="zaglavlje-stranice">
        <a href="slikari.php" class="nazad">← Svi slikari</a>
        <?php if ($slikar['slika'] != "") { ?>
            <img src="slike/slikari/<?= $slikar['slika'] ?>" alt="<?= $slikar['ime'] ?>" class="inicijali veliki">
        <?php } else { ?>
            <div class="inicijali veliki"><?= mb_substr($slikar['ime'], 0, 1) ?></div>
        <?php } ?>
        <h1><?= $slikar['ime'] ?></h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <?php if ($slikar['godine'] != "") { ?>
            <p class="godine"><?= $slikar['godine'] ?></p>
        <?php } ?>
        <p class="bio-puna"><?= $slikar['biografija'] ?></p>
        <a href="narudzba.php?slikar=<?= $slikar['id'] ?>" class="dugme">Naruči sliku od ovog slikara</a>
    </section>

    <section class="sekcija">
        <h2 class="naslov-sekcije">Djela na mapi</h2>
        <p class="napomena">Kliknite na sliku da je uvećate, a na naziv da otvorite opštinu.</p>

        <div class="galerija">
            <?php while ($rad = mysqli_fetch_assoc($radovi)) { ?>
                <figure class="ram">
                    <div class="ram-slika">
                        <img src="slike/radovi/<?= $rad['slika'] ?>" alt="<?= $rad['naziv'] ?>, <?= $slikar['ime'] ?>">
                    </div>
                    <figcaption>
                        <a href="opstina.php?ime=<?= urlencode($rad['opstina']) ?>" class="ram-slikar"><?= $rad['naziv'] ?></a>
                        <span>📍 <?= $rad['opstina'] ?><?= $rad['dimenzije'] != "" ? " · " . $rad['dimenzije'] : "" ?></span>
                        <span class="cijena">Cijena na upit</span>
                        <a href="narudzba.php?rad=<?= $rad['id'] ?>" class="naruci">Naruči sliku</a>
                    </figcaption>
                </figure>
            <?php } ?>
        </div>
    </section>
</main>

<div class="uvecanje" id="uvecanje">
    <img src="" alt="" id="uvecana-slika">
</div>

<script src="js/uvecaj.js"></script>

<?php require "footer.php"; ?>

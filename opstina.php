<?php
require "baza.php";

$ime = $_GET["ime"];

$upit = mysqli_prepare($konekcija, "SELECT DISTINCT mjesto, fotografija FROM radovi WHERE opstina = ? ORDER BY mjesto");
mysqli_stmt_bind_param($upit, "s", $ime);
mysqli_stmt_execute($upit);
$mjesta = mysqli_stmt_get_result($upit);

$upit = mysqli_prepare($konekcija, "SELECT COUNT(*) AS broj FROM radovi WHERE opstina = ?");
mysqli_stmt_bind_param($upit, "s", $ime);
mysqli_stmt_execute($upit);
$broj = mysqli_fetch_assoc(mysqli_stmt_get_result($upit))["broj"];

$naslov = htmlspecialchars($ime) . " – slike i umjetnička djela | Crna Gora na platnu";
$opis = "Slike opštine " . htmlspecialchars($ime) . " koje su naslikali slikari, uz fotografije tih mjesta danas. Slike se mogu naručiti.";
$aktivna = "pocetna";
require "header.php";
?>

<main>
    <section class="zaglavlje-stranice">
        <a href="index.php" class="nazad">← Nazad na mapu</a>
        <p class="nadnaslov">Opština</p>
        <h1><?= htmlspecialchars($ime) ?></h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="uvod-tekst">Slika na mapi: <?= $broj ?></p>
    </section>

    <section class="sekcija">
        <?php if ($broj == 0) { ?>
            <div class="prazno">
                <p class="prazno-ikona">🎨</p>
                <h2>Ovo mjesto još niko nije naslikao</h2>
                <p>Da li vas je nešto u opštini <?= htmlspecialchars($ime) ?> oduševilo? Predložite mjesto slikarima i skupite glasove.</p>
                <a href="predlozi.php?opstina=<?= urlencode($ime) ?>" class="dugme">Predloži mjesto</a>
            </div>
        <?php } ?>

        <?php while ($mjesto = mysqli_fetch_assoc($mjesta)) { ?>
            <div class="mjesto">
                <div class="mjesto-zaglavlje">
                    <div>
                        <p class="nadnaslov">Mjesto</p>
                        <h2><?= $mjesto['mjesto'] ?></h2>
                        <div class="ukras lijevo"><span></span><span></span><span></span></div>
                        <p class="mjesto-tekst">Kako su ovo mjesto vidjeli slikari</p>
                    </div>

                    <?php if ($mjesto['fotografija'] != "") { ?>
                        <figure class="polaroid">
                            <img src="slike/mjesta/<?= $mjesto['fotografija'] ?>" alt="<?= $mjesto['mjesto'] ?> danas">
                            <figcaption>Ovako izgleda danas</figcaption>
                        </figure>
                    <?php } ?>
                </div>

                <div class="galerija">
                    <?php
                    $upit = mysqli_prepare($konekcija, "SELECT radovi.*, slikari.ime AS slikar FROM radovi JOIN slikari ON radovi.slikar_id = slikari.id WHERE radovi.opstina = ? AND radovi.mjesto = ?");
                    mysqli_stmt_bind_param($upit, "ss", $ime, $mjesto['mjesto']);
                    mysqli_stmt_execute($upit);
                    $radovi = mysqli_stmt_get_result($upit);

                    while ($rad = mysqli_fetch_assoc($radovi)) {
                    ?>
                        <figure class="ram">
                            <div class="ram-slika">
                                <img src="slike/radovi/<?= $rad['slika'] ?>" alt="<?= $rad['naziv'] ?>, <?= $rad['slikar'] ?>">
                            </div>
                            <figcaption>
                                <a href="slikar.php?id=<?= $rad['slikar_id'] ?>" class="ram-slikar"><?= $rad['slikar'] ?></a>
                                <span><?= $rad['dimenzije'] ?><?= $rad['godina'] != "" ? " · " . $rad['godina'] : "" ?></span>
                                <?php if ($rad['izvor'] != "") { ?>
                                    <span class="izvor">Izvor: <?= $rad['izvor'] ?></span>
                                <?php } ?>
                                <span class="cijena">Cijena na upit</span>
                                <a href="narudzba.php?rad=<?= $rad['id'] ?>" class="naruci">Naruči sliku</a>
                            </figcaption>
                        </figure>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </section>
</main>

<div class="uvecanje" id="uvecanje">
    <img src="" alt="" id="uvecana-slika">
</div>

<script src="js/uvecaj.js"></script>

<?php require "footer.php"; ?>

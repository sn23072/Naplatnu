<?php
require "baza.php";

$rezultat = mysqli_query($konekcija, "SELECT opstina, COUNT(*) AS broj FROM radovi GROUP BY opstina");
$naslikane = [];
while ($red = mysqli_fetch_assoc($rezultat)) {
    $naslikane[$red["opstina"]] = $red["broj"];
}

$brojRadova = mysqli_fetch_assoc(mysqli_query($konekcija, "SELECT COUNT(*) AS broj FROM radovi"))["broj"];
$brojSlikara = mysqli_fetch_assoc(mysqli_query($konekcija, "SELECT COUNT(*) AS broj FROM slikari"))["broj"];

$mjesta = mysqli_query($konekcija, "SELECT DISTINCT mjesto FROM radovi ORDER BY mjesto");

$izdvojeni = mysqli_query($konekcija, "SELECT radovi.*, slikari.ime AS slikar FROM radovi JOIN slikari ON radovi.slikar_id = slikari.id ORDER BY RAND() LIMIT 4");

$najtrazeniji = mysqli_fetch_assoc(mysqli_query($konekcija, "SELECT * FROM prijedlozi ORDER BY glasovi DESC LIMIT 1"));

$naslov = "Crna Gora na platnu – slike Crne Gore na mapi";
$opis = "Interaktivna mapa slika Crne Gore. Pogledajte kako su slikari vidjeli Perast, Kotor, Durmitor i druga mjesta i naručite sliku.";
$aktivna = "pocetna";
$pozadina = true;
require "header.php";
?>

<main>
    <section class="uvod">
        <p class="nadnaslov">Interaktivna mapa slika Crne Gore</p>
        <h1>Crna Gora na platnu</h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="podnaslov">Gdje je slikar stao</p>
        <p class="uvod-tekst">Kliknite na opštinu i pogledajte kako su je vidjeli slikari. Sive opštine još čekaju svoje slikare, a vi im možete predložiti mjesto koje vas je oduševilo.</p>

        <div class="brojke">
            <p><strong class="broj" data-cilj="<?= $brojRadova ?>">0</strong> slika</p>
            <p><strong class="broj" data-cilj="<?= $brojSlikara ?>">0</strong> slikara</p>
            <p><strong class="broj" id="broj-naslikanih" data-cilj="0">0</strong> od <strong><?= count($opstine) ?></strong> opština</p>
        </div>

        <form action="pretraga.php" method="get" class="pretraga">
            <input type="text" name="pojam" list="lista-mjesta" placeholder="Potražite mjesto, npr. Perast ili Durmitor">
            <datalist id="lista-mjesta">
                <?php while ($m = mysqli_fetch_assoc($mjesta)) { ?>
                    <option value="<?= $m['mjesto'] ?>">
                <?php } ?>
            </datalist>
            <button type="submit" class="dugme">Traži</button>
        </form>
    </section>

    <section class="mapa-sekcija">
        <div class="mapa-okvir">
            <?php include "mapa.svg"; ?>
            <div class="mapa-oznaka" id="oznaka"></div>
        </div>

        <div class="legenda">
            <p class="legenda-stavka"><span class="kvadrat obojen"></span> Naslikana opština</p>
            <p class="legenda-stavka"><span class="kvadrat siv"></span> Čeka slikara</p>
        </div>
    </section>

    <section class="izdvajamo">
        <p class="nadnaslov">Izdvajamo</p>
        <h2>Slike sa mape</h2>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="uvod-tekst">Nekoliko djela iz naše kolekcije. Svaki put kad otvorite stranicu, prikažu se druge slike.</p>

        <div class="galerija">
            <?php while ($rad = mysqli_fetch_assoc($izdvojeni)) { ?>
                <a href="opstina.php?ime=<?= urlencode($rad['opstina']) ?>" class="ram">
                    <div class="ram-slika">
                        <img src="slike/radovi/<?= $rad['slika'] ?>" alt="<?= $rad['naziv'] ?>, <?= $rad['slikar'] ?>">
                    </div>
                    <span class="ram-natpis">
                        <span class="ram-slikar"><?= $rad['naziv'] ?></span>
                        <span><?= $rad['slikar'] ?> · <?= $rad['opstina'] ?></span>
                    </span>
                </a>
            <?php } ?>
        </div>

        <?php if ($najtrazeniji) { ?>
            <div class="najtrazenije">
                <p class="nadnaslov">Najtraženije mjesto</p>
                <h2><?= htmlspecialchars($najtrazeniji['mjesto']) ?></h2>
                <p><?= htmlspecialchars($najtrazeniji['opstina']) ?> · <?= $najtrazeniji['glasovi'] ?> glasova</p>
                <a href="predlozi.php" class="dugme">Pogledaj prijedloge</a>
            </div>
        <?php } ?>
    </section>
</main>

<script>
    let naslikane = <?= json_encode($naslikane) ?>;
</script>
<script src="js/mapa.js"></script>
<script src="js/brojke.js"></script>

<?php require "footer.php"; ?>

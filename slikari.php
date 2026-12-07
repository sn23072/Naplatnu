<?php
require "baza.php";

$slikari = mysqli_query($konekcija, "SELECT slikari.*, COUNT(radovi.id) AS broj, GROUP_CONCAT(DISTINCT radovi.opstina ORDER BY radovi.opstina SEPARATOR ', ') AS opstine FROM slikari LEFT JOIN radovi ON radovi.slikar_id = slikari.id GROUP BY slikari.id ORDER BY slikari.ime");

$naslov = "Slikari čije su slike na mapi | Crna Gora na platnu";
$opis = "Upoznajte slikare koji su slikali Crnu Goru: biografije, djela i narudžbe slika.";
$aktivna = "slikari";
$tamniHeder = true;
require "header.php";
?>

<main class="svijetlo">
    <section class="bio-baner">
        <p class="nadnaslov">Upoznajte umjetnike</p>
        <h1>Biografije slikara</h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="podnaslov">Ljudi iza platna</p>
    </section>

    <section class="biografije">
        <?php while ($s = mysqli_fetch_assoc($slikari)) { ?>
            <article class="biografija">
                <div class="luk bio-foto">
                    <?php if ($s['slika'] != "") { ?>
                        <img src="slike/slikari/<?= $s['slika'] ?>" alt="<?= $s['ime'] ?>">
                    <?php } else { ?>
                        <span class="portret-slovo"><?= mb_substr($s['ime'], 0, 1) ?></span>
                    <?php } ?>
                </div>

                <div class="bio-tekst">
                    <?php if ($s['godine'] != "") { ?>
                        <p class="oznaka"><?= $s['godine'] ?></p>
                    <?php } ?>
                    <h2><?= $s['ime'] ?></h2>
                    <p><?= $s['biografija'] ?></p>

                    <div class="oznake-opstina">
                        <?php foreach (explode(", ", $s['opstine']) as $o) { ?>
                            <span><?= $o ?></span>
                        <?php } ?>
                    </div>

                    <div class="bio-dugmad">
                        <a href="slikar.php?id=<?= $s['id'] ?>" class="dugme-strelica"><span>→</span> Pogledaj djela (<?= $s['broj'] ?>)</a>
                        <a href="narudzba.php?slikar=<?= $s['id'] ?>" class="naruci">Naruči sliku</a>
                    </div>
                </div>
            </article>
        <?php } ?>
    </section>
</main>

<?php require "footer.php"; ?>

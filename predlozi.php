<?php
require "baza.php";

$poruka = "";
$greska = "";

if (isset($_POST["glasaj"])) {
    $id = $_POST["id"];

    if (isset($_COOKIE["glasao_" . $id])) {
        $greska = "Već ste glasali za ovo mjesto.";
    } else {
        $upit = mysqli_prepare($konekcija, "UPDATE prijedlozi SET glasovi = glasovi + 1 WHERE id = ?");
        mysqli_stmt_bind_param($upit, "i", $id);
        mysqli_stmt_execute($upit);
        setcookie("glasao_" . $id, "da", time() + 365 * 24 * 60 * 60);
        $_COOKIE["glasao_" . $id] = "da";
        $poruka = "Hvala na glasu!";
    }
}

if (isset($_POST["predlozi"])) {
    $mjesto = trim($_POST["mjesto"]);
    $opstina = $_POST["opstina"];
    $opis = trim($_POST["opis"]);
    $ime = trim($_POST["ime"]);

    if ($mjesto == "" || $opstina == "" || strlen($opis) < 10 || $ime == "") {
        $greska = "Popunite sva polja. Opis mora imati bar 10 karaktera.";
    } else {
        $upit = mysqli_prepare($konekcija, "INSERT INTO prijedlozi (mjesto, opstina, opis, ime) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($upit, "ssss", $mjesto, $opstina, $opis, $ime);
        mysqli_stmt_execute($upit);
        $poruka = "Hvala! Vaš prijedlog je dodat.";
    }
}

$izabrana = isset($_GET["opstina"]) ? $_GET["opstina"] : "";

$prijedlozi = mysqli_query($konekcija, "SELECT * FROM prijedlozi ORDER BY glasovi DESC");

$naslov = "Predložite mjesto slikarima | Crna Gora na platnu";
$opis = "Predložite mjesto u Crnoj Gori koje treba naslikati i glasajte za prijedloge. Na 100 glasova slikari šalju ponude.";
$aktivna = "predlozi";
$tamniHeder = true;
require "header.php";
?>

<main class="svijetlo">
    <section class="bio-baner">
        <p class="nadnaslov">Tvoj glas</p>
        <h1>Predloži mjesto</h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="podnaslov">Vi birate, slikari slikaju</p>
        <a href="#lista" class="dugme-strelica svijetla-strelica"><span>↓</span> Pogledaj prijedloge</a>
    </section>

    <section class="staklo" id="lista">
        <div class="staklo-vrh">
            <h2><span class="ikonica">♥</span> Najtraženija mjesta</h2>
            <p>Kliknite na srce da glasate</p>
        </div>

        <?php if ($poruka != "") { ?>
            <p class="poruka uspjeh"><?= $poruka ?></p>
        <?php } ?>
        <?php if ($greska != "") { ?>
            <p class="poruka greska"><?= $greska ?></p>
        <?php } ?>

        <div class="red-kartica">
            <?php while ($p = mysqli_fetch_assoc($prijedlozi)) { ?>
                <div class="mala-kartica <?= $p['glasovi'] >= 100 ? 'ceka' : '' ?>">
                    <div class="osoba">
                        <span class="slovo"><?= mb_substr($p['ime'], 0, 1) ?></span>
                        <div>
                            <strong><?= htmlspecialchars($p['ime']) ?></strong>
                            <small><?= date("d.m.Y.", strtotime($p['datum'])) ?></small>
                        </div>
                    </div>

                    <h3><?= htmlspecialchars($p['mjesto']) ?></h3>
                    <p class="mala-opstina">📍 <?= htmlspecialchars($p['opstina']) ?></p>
                    <p class="mali-opis"><?= htmlspecialchars($p['opis']) ?></p>

                    <div class="napredak">
                        <div class="napredak-traka" style="width: <?= min($p['glasovi'], 100) ?>%"></div>
                    </div>

                    <div class="kartica-dno">
                        <form action="predlozi.php#lista" method="post">
                            <input type="hidden" name="id" value="<?= $p['id'] ?>">
                            <button type="submit" name="glasaj" class="glas <?= isset($_COOKIE['glasao_' . $p['id']]) ? 'glasano' : '' ?>">♥ <?= $p['glasovi'] ?></button>
                        </form>
                        <?php if ($p['glasovi'] >= 100) { ?>
                            <a href="ponuda.php?id=<?= $p['id'] ?>" class="zlatna-oznaka">✦ Slikari obaviješteni</a>
                        <?php } else { ?>
                            <span class="do-cilja">još <?= 100 - $p['glasovi'] ?></span>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <section class="staklo forma-blok">
        <form action="predlozi.php#lista" method="post" class="nova-forma" id="forma-prijedlog">
            <h2><span class="ikonica">✎</span> Predložite novo mjesto</h2>
            <p class="podnaslov-forme">Vaš prijedlog može dovesti slikara tamo gdje niko nije stao.</p>

            <p class="poruka greska" id="js-greska"></p>

            <div class="polje">
                <span>📍</span>
                <input type="text" id="mjesto" name="mjesto" placeholder="Mjesto, npr. Crno jezero">
            </div>

            <div class="polje">
                <span>▦</span>
                <select id="opstina" name="opstina">
                    <option value="">Opština</option>
                    <?php foreach ($opstine as $o) { ?>
                        <option value="<?= $o ?>" <?= $o == $izabrana ? "selected" : "" ?>><?= $o ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="polje polje-visoko">
                <span>✎</span>
                <textarea id="opis" name="opis" rows="3" placeholder="Zašto baš ovo mjesto?"></textarea>
            </div>

            <div class="polje">
                <span>☺</span>
                <input type="text" id="ime" name="ime" placeholder="Vaše ime">
            </div>

            <button type="submit" name="predlozi" class="dugme-bronza">➤ Pošalji prijedlog</button>
        </form>

        <div class="luk-citat">
            <div class="luk">
                <img src="slike/radovi/lucevic-plavsko-jezero-100x70.jpg" alt="Plavsko jezero, Arijeta Lucević">
            </div>
            <p>„Svako mjesto čeka<br>svog slikara.”</p>
            <span class="crtica"></span>
        </div>
    </section>
</main>

<script src="js/predlozi.js"></script>

<?php require "footer.php"; ?>

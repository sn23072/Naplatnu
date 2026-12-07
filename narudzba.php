<?php
require "baza.php";

$rad = null;
$slikar = null;
$uspjeh = "";
$greska = "";

if (isset($_GET["rad"])) {
    $upit = mysqli_prepare($konekcija, "SELECT radovi.*, slikari.ime AS slikar FROM radovi JOIN slikari ON radovi.slikar_id = slikari.id WHERE radovi.id = ?");
    mysqli_stmt_bind_param($upit, "i", $_GET["rad"]);
    mysqli_stmt_execute($upit);
    $rad = mysqli_fetch_assoc(mysqli_stmt_get_result($upit));
    $slikarId = $rad ? $rad["slikar_id"] : 0;
} else {
    $slikarId = $_GET["slikar"];
}

$upit = mysqli_prepare($konekcija, "SELECT * FROM slikari WHERE id = ?");
mysqli_stmt_bind_param($upit, "i", $slikarId);
mysqli_stmt_execute($upit);
$slikar = mysqli_fetch_assoc(mysqli_stmt_get_result($upit));

if (!$slikar) {
    header("Location: slikari.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ime = trim($_POST["ime"]);
    $email = trim($_POST["email"]);
    $telefon = trim($_POST["telefon"]);
    $poruka = trim($_POST["poruka"]);
    $radId = $rad ? $rad["id"] : null;

    if ($ime == "" || $email == "" || $poruka == "") {
        $greska = "Popunite ime, email i poruku.";
    } else {
        $upit = mysqli_prepare($konekcija, "INSERT INTO narudzbe (rad_id, slikar_id, ime, email, telefon, poruka) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($upit, "iissss", $radId, $slikar["id"], $ime, $email, $telefon, $poruka);
        mysqli_stmt_execute($upit);
        $uspjeh = "Hvala! Vaš upit je poslat. Slikar će vam se javiti sa cijenom i rokom izrade.";
    }
}

$naslov = "Naruči sliku – " . $slikar['ime'] . " | Crna Gora na platnu";
$opis = "Naručite sliku od slikara " . $slikar['ime'] . ". Cijena na upit.";
$aktivna = "slikari";
require "header.php";
?>

<main>
    <section class="zaglavlje-stranice">
        <a href="javascript:history.back()" class="nazad">← Nazad</a>
        <p class="nadnaslov">Narudžba</p>
        <h1>Naruči sliku</h1>
        <div class="ukras"><span></span><span></span><span></span></div>
    </section>

    <section class="sekcija narudzba">
        <div class="narudzba-djelo">
            <?php if ($rad) { ?>
                <figure class="ram">
                    <div class="ram-slika">
                        <img src="slike/radovi/<?= $rad['slika'] ?>" alt="<?= $rad['naziv'] ?>">
                    </div>
                </figure>
                <h2><?= $rad['naziv'] ?></h2>
                <p><?= $slikar['ime'] ?> · <?= $rad['opstina'] ?><?= $rad['dimenzije'] != "" ? " · " . $rad['dimenzije'] : "" ?></p>
            <?php } else { ?>
                <?php if ($slikar['slika'] != "") { ?>
                    <img src="slike/slikari/<?= $slikar['slika'] ?>" alt="<?= $slikar['ime'] ?>" class="inicijali veliki">
                <?php } else { ?>
                    <div class="inicijali veliki"><?= mb_substr($slikar['ime'], 0, 1) ?></div>
                <?php } ?>
                <h2><?= $slikar['ime'] ?></h2>
                <p>Nova slika po vašoj želji: mjesto, format i tehniku dogovarate sa slikarom.</p>
            <?php } ?>
            <p class="cijena-velika">Cijena na upit</p>
        </div>

        <form action="" method="post" class="forma kartica-forma" id="forma-narudzba">
            <h2>Pošaljite upit</h2>

            <?php if ($uspjeh != "") { ?>
                <p class="poruka uspjeh"><?= $uspjeh ?></p>
            <?php } ?>
            <?php if ($greska != "") { ?>
                <p class="poruka greska"><?= $greska ?></p>
            <?php } ?>
            <p class="poruka greska" id="js-greska"></p>

            <label for="ime">Ime i prezime</label>
            <input type="text" id="ime" name="ime">

            <div class="dva-polja">
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                </div>
                <div>
                    <label for="telefon">Telefon (nije obavezno)</label>
                    <input type="text" id="telefon" name="telefon">
                </div>
            </div>

            <label for="poruka">Poruka</label>
            <textarea id="poruka" name="poruka" rows="5" placeholder="Npr. željeni format, rok ili mjesto koje želite na slici"></textarea>

            <button type="submit" class="dugme">Pošalji upit</button>
        </form>
    </section>
</main>

<script src="js/narudzba.js"></script>

<?php require "footer.php"; ?>

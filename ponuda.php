<?php
require "baza.php";

$id = $_GET["id"];
$uspjeh = "";
$greska = "";

$upit = mysqli_prepare($konekcija, "SELECT * FROM prijedlozi WHERE id = ?");
mysqli_stmt_bind_param($upit, "i", $id);
mysqli_stmt_execute($upit);
$prijedlog = mysqli_fetch_assoc(mysqli_stmt_get_result($upit));

if (!$prijedlog) {
    header("Location: predlozi.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $prijedlog["glasovi"] >= 100) {
    $ime = trim($_POST["ime"]);
    $email = trim($_POST["email"]);
    $cijena = trim($_POST["cijena"]);
    $rok = trim($_POST["rok"]);
    $poruka = trim($_POST["poruka"]);

    if ($ime == "" || $email == "" || $cijena == "" || $rok == "") {
        $greska = "Popunite ime, email, cijenu i rok.";
    } else {
        $upit = mysqli_prepare($konekcija, "INSERT INTO ponude (prijedlog_id, ime, email, cijena, rok, poruka) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($upit, "isssss", $id, $ime, $email, $cijena, $rok, $poruka);
        mysqli_stmt_execute($upit);
        $uspjeh = "Ponuda je poslata. Hvala!";
    }
}

$naslov = "Ponuda slikara – " . htmlspecialchars($prijedlog['mjesto']) . " | Crna Gora na platnu";
$opis = "Slikari šalju ponudu za mjesto koje su korisnici izglasali.";
$aktivna = "predlozi";
require "header.php";
?>

<main>
    <section class="zaglavlje-stranice">
        <a href="predlozi.php" class="nazad">← Svi prijedlozi</a>
        <p class="nadnaslov">Ponuda slikara</p>
        <h1><?= htmlspecialchars($prijedlog['mjesto']) ?></h1>
        <div class="ukras"><span></span><span></span><span></span></div>
        <p class="uvod-tekst"><?= htmlspecialchars($prijedlog['opstina']) ?> · <?= $prijedlog['glasovi'] ?> glasova</p>
    </section>

    <section class="sekcija">
        <?php if ($prijedlog['glasovi'] < 100) { ?>
            <div class="prazno">
                <h2>Prijedlog još nema 100 glasova</h2>
                <p>Slikari mogu poslati ponudu tek kad prijedlog skupi 100 glasova.</p>
                <a href="predlozi.php" class="dugme">Nazad na prijedloge</a>
            </div>
        <?php } else { ?>
            <form action="ponuda.php?id=<?= $id ?>" method="post" class="forma kartica-forma uska">
                <h2>Pošaljite ponudu</h2>

                <?php if ($uspjeh != "") { ?>
                    <p class="poruka uspjeh"><?= $uspjeh ?></p>
                <?php } ?>
                <?php if ($greska != "") { ?>
                    <p class="poruka greska"><?= $greska ?></p>
                <?php } ?>

                <label for="ime">Ime slikara</label>
                <input type="text" id="ime" name="ime">

                <label for="email">Email</label>
                <input type="email" id="email" name="email">

                <div class="dva-polja">
                    <div>
                        <label for="cijena">Cijena</label>
                        <input type="text" id="cijena" name="cijena" placeholder="npr. 400 €">
                    </div>
                    <div>
                        <label for="rok">Rok izrade</label>
                        <input type="text" id="rok" name="rok" placeholder="npr. 1 mjesec">
                    </div>
                </div>

                <label for="poruka">Poruka</label>
                <textarea id="poruka" name="poruka" rows="4"></textarea>

                <button type="submit" class="dugme">Pošalji ponudu</button>
            </form>
        <?php } ?>
    </section>
</main>

<?php require "footer.php"; ?>

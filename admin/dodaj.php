<?php
require "provjera.php";
require "../baza.php";

$greska = "";
$uspjeh = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $naziv = trim($_POST["naziv"]);
    $slikar = $_POST["slikar"];
    $opstina = $_POST["opstina"];
    $mjesto = trim($_POST["mjesto"]);
    $dimenzije = trim($_POST["dimenzije"]);
    $godina = trim($_POST["godina"]);
    $izvor = trim($_POST["izvor"]);

    if ($naziv == "" || $slikar == "" || $opstina == "" || $mjesto == "" || $_FILES["slika"]["name"] == "") {
        $greska = "Naziv, slikar, opština, mjesto i slika su obavezni.";
    } else {
        $slika = time() . "_" . $_FILES["slika"]["name"];
        move_uploaded_file($_FILES["slika"]["tmp_name"], "../slike/radovi/" . $slika);

        $fotografija = "";
        if ($_FILES["fotografija"]["name"] != "") {
            $fotografija = time() . "_" . $_FILES["fotografija"]["name"];
            move_uploaded_file($_FILES["fotografija"]["tmp_name"], "../slike/mjesta/" . $fotografija);
        }

        $upit = mysqli_prepare($konekcija, "INSERT INTO radovi (naziv, slikar_id, opstina, mjesto, dimenzije, godina, slika, fotografija, izvor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($upit, "sisssssss", $naziv, $slikar, $opstina, $mjesto, $dimenzije, $godina, $slika, $fotografija, $izvor);
        mysqli_stmt_execute($upit);

        $uspjeh = "Rad je dodat.";
    }
}

$slikari = mysqli_query($konekcija, "SELECT id, ime FROM slikari ORDER BY ime");

require "meni.php";
?>

<main class="sekcija">
    <form action="dodaj.php" method="post" enctype="multipart/form-data" class="forma kartica-forma uska">
        <h2>Dodaj rad</h2>

        <?php if ($greska != "") { ?>
            <p class="poruka greska"><?= $greska ?></p>
        <?php } ?>
        <?php if ($uspjeh != "") { ?>
            <p class="poruka uspjeh"><?= $uspjeh ?></p>
        <?php } ?>

        <label for="naziv">Naziv</label>
        <input type="text" id="naziv" name="naziv">

        <label for="slikar">Slikar</label>
        <select id="slikar" name="slikar">
            <option value="">Izaberite</option>
            <?php while ($s = mysqli_fetch_assoc($slikari)) { ?>
                <option value="<?= $s['id'] ?>"><?= $s['ime'] ?></option>
            <?php } ?>
        </select>

        <div class="dva-polja">
            <div>
                <label for="opstina">Opština</label>
                <select id="opstina" name="opstina">
                    <option value="">Izaberite</option>
                    <?php foreach ($opstine as $o) { ?>
                        <option value="<?= $o ?>"><?= $o ?></option>
                    <?php } ?>
                </select>
            </div>
            <div>
                <label for="mjesto">Mjesto</label>
                <input type="text" id="mjesto" name="mjesto" placeholder="npr. Perast">
            </div>
        </div>

        <div class="dva-polja">
            <div>
                <label for="dimenzije">Dimenzije</label>
                <input type="text" id="dimenzije" name="dimenzije" placeholder="npr. 60 × 80 cm">
            </div>
            <div>
                <label for="godina">Godina</label>
                <input type="text" id="godina" name="godina">
            </div>
        </div>

        <label for="izvor">Izvor</label>
        <input type="text" id="izvor" name="izvor" placeholder="sajt ili galerija">

        <label for="slika">Slika djela</label>
        <input type="file" id="slika" name="slika" accept="image/*">

        <label for="fotografija">Fotografija mjesta danas (nije obavezno)</label>
        <input type="file" id="fotografija" name="fotografija" accept="image/*">

        <button type="submit" class="dugme">Sačuvaj</button>
    </form>
</main>

</body>
</html>

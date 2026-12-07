<?php
session_start();
require "../baza.php";

$greska = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $korisnik = $_POST["korisnik"];
    $lozinka = $_POST["lozinka"];

    $upit = mysqli_prepare($konekcija, "SELECT * FROM admin WHERE korisnicko_ime = ?");
    mysqli_stmt_bind_param($upit, "s", $korisnik);
    mysqli_stmt_execute($upit);
    $admin = mysqli_fetch_assoc(mysqli_stmt_get_result($upit));

    if ($admin && password_verify($lozinka, $admin["lozinka"])) {
        $_SESSION["admin"] = $admin["korisnicko_ime"];
        header("Location: index.php");
        exit;
    } else {
        $greska = "Pogrešno korisničko ime ili lozinka.";
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava | Crna Gora na platnu</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/stil.css">
</head>
<body class="admin-prijava">
    <form action="prijava.php" method="post" class="forma kartica-forma uska">
        <p class="nadnaslov">Crna Gora na platnu</p>
        <h2>Prijava za admina</h2>

        <?php if ($greska != "") { ?>
            <p class="poruka greska"><?= $greska ?></p>
        <?php } ?>

        <label for="korisnik">Korisničko ime</label>
        <input type="text" id="korisnik" name="korisnik">

        <label for="lozinka">Lozinka</label>
        <input type="password" id="lozinka" name="lozinka">

        <button type="submit" class="dugme">Prijavi se</button>
        <a href="../index.php" class="nazad">← Nazad na sajt</a>
    </form>
</body>
</html>

<?php
$konekcija = mysqli_connect("localhost", "root", "", "naplatnu");

if (!$konekcija) {
    die("Greška pri povezivanju sa bazom.");
}

mysqli_set_charset($konekcija, "utf8mb4");

$opstine = [];
$rezultat = mysqli_query($konekcija, "SELECT ime FROM opstine ORDER BY ime");
while ($red = mysqli_fetch_assoc($rezultat)) {
    $opstine[] = $red["ime"];
}

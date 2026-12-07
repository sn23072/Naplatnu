<?php
require "provjera.php";
require "../baza.php";

$narudzbe = mysqli_query($konekcija, "SELECT narudzbe.*, slikari.ime AS slikar, radovi.naziv AS rad FROM narudzbe JOIN slikari ON narudzbe.slikar_id = slikari.id LEFT JOIN radovi ON narudzbe.rad_id = radovi.id ORDER BY narudzbe.datum DESC");

require "meni.php";
?>

<main class="sekcija">
    <h1 class="admin-naslov">Narudžbe slika</h1>

    <?php if (mysqli_num_rows($narudzbe) == 0) { ?>
        <p class="napomena">Još nema narudžbi.</p>
    <?php } else { ?>
        <table class="tabela">
            <tr>
                <th>Datum</th>
                <th>Slikar</th>
                <th>Slika</th>
                <th>Kupac</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Poruka</th>
            </tr>
            <?php while ($n = mysqli_fetch_assoc($narudzbe)) { ?>
                <tr>
                    <td><?= $n['datum'] ?></td>
                    <td><?= $n['slikar'] ?></td>
                    <td><?= $n['rad'] != "" ? $n['rad'] : "Nova slika po želji" ?></td>
                    <td><?= htmlspecialchars($n['ime']) ?></td>
                    <td><?= htmlspecialchars($n['email']) ?></td>
                    <td><?= htmlspecialchars($n['telefon']) ?></td>
                    <td><?= htmlspecialchars($n['poruka']) ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</main>

</body>
</html>

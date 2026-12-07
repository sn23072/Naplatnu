<?php
require "provjera.php";
require "../baza.php";

$radovi = mysqli_query($konekcija, "SELECT radovi.*, slikari.ime AS slikar FROM radovi JOIN slikari ON radovi.slikar_id = slikari.id ORDER BY radovi.id DESC");

require "meni.php";
?>

<main class="sekcija">
    <h1 class="admin-naslov">Radovi (<?= mysqli_num_rows($radovi) ?>)</h1>

    <table class="tabela">
        <tr>
            <th>Slika</th>
            <th>Naziv</th>
            <th>Slikar</th>
            <th>Opština</th>
            <th>Dimenzije</th>
            <th></th>
        </tr>
        <?php while ($rad = mysqli_fetch_assoc($radovi)) { ?>
            <tr>
                <td><img src="../slike/radovi/<?= $rad['slika'] ?>" alt="" class="mala-slika"></td>
                <td><?= $rad['naziv'] ?></td>
                <td><?= $rad['slikar'] ?></td>
                <td><?= $rad['opstina'] ?></td>
                <td><?= $rad['dimenzije'] ?></td>
                <td><a href="obrisi.php?id=<?= $rad['id'] ?>" class="obrisi" onclick="return confirm('Obrisati ovaj rad?')">Obriši</a></td>
            </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>

<?php
require "provjera.php";
require "../baza.php";

if (isset($_GET["obrisi"])) {
    $id = $_GET["obrisi"];
    $upit = mysqli_prepare($konekcija, "DELETE FROM prijedlozi WHERE id = ?");
    mysqli_stmt_bind_param($upit, "i", $id);
    mysqli_stmt_execute($upit);
}

$prijedlozi = mysqli_query($konekcija, "SELECT * FROM prijedlozi ORDER BY glasovi DESC");

require "meni.php";
?>

<main class="sekcija">
    <h1 class="admin-naslov">Prijedlozi</h1>

    <table class="tabela">
        <tr>
            <th>Mjesto</th>
            <th>Opština</th>
            <th>Opis</th>
            <th>Predložio/la</th>
            <th>Glasovi</th>
            <th></th>
        </tr>
        <?php while ($p = mysqli_fetch_assoc($prijedlozi)) { ?>
            <tr>
                <td><?= htmlspecialchars($p['mjesto']) ?></td>
                <td><?= htmlspecialchars($p['opstina']) ?></td>
                <td><?= htmlspecialchars($p['opis']) ?></td>
                <td><?= htmlspecialchars($p['ime']) ?></td>
                <td><?= $p['glasovi'] ?></td>
                <td><a href="prijedlozi.php?obrisi=<?= $p['id'] ?>" class="obrisi" onclick="return confirm('Obrisati ovaj prijedlog?')">Obriši</a></td>
            </tr>
        <?php } ?>
    </table>
</main>

</body>
</html>

<?php
require "provjera.php";
require "../baza.php";

$ponude = mysqli_query($konekcija, "SELECT ponude.*, prijedlozi.mjesto FROM ponude JOIN prijedlozi ON ponude.prijedlog_id = prijedlozi.id ORDER BY ponude.datum DESC");

require "meni.php";
?>

<main class="sekcija">
    <h1 class="admin-naslov">Ponude slikara</h1>

    <?php if (mysqli_num_rows($ponude) == 0) { ?>
        <p class="napomena">Još nema ponuda.</p>
    <?php } else { ?>
        <table class="tabela">
            <tr>
                <th>Mjesto</th>
                <th>Slikar</th>
                <th>Email</th>
                <th>Cijena</th>
                <th>Rok</th>
                <th>Poruka</th>
            </tr>
            <?php while ($p = mysqli_fetch_assoc($ponude)) { ?>
                <tr>
                    <td><?= htmlspecialchars($p['mjesto']) ?></td>
                    <td><?= htmlspecialchars($p['ime']) ?></td>
                    <td><?= htmlspecialchars($p['email']) ?></td>
                    <td><?= htmlspecialchars($p['cijena']) ?></td>
                    <td><?= htmlspecialchars($p['rok']) ?></td>
                    <td><?= htmlspecialchars($p['poruka']) ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } ?>
</main>

</body>
</html>

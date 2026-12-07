<?php
require "provjera.php";
require "../baza.php";

$id = $_GET["id"];

$upit = mysqli_prepare($konekcija, "DELETE FROM radovi WHERE id = ?");
mysqli_stmt_bind_param($upit, "i", $id);
mysqli_stmt_execute($upit);

header("Location: index.php");

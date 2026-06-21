<?php
$DB_HOST = "localhost";
$DB_USER = "root";
$DB_PASS = "";
$DB_NAME = "debate";

$konekcija = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($konekcija->connect_error) {
    die("Greška prilikom spajanja na bazu: " . $konekcija->connect_error);
}

$konekcija->set_charset("utf8");
?>

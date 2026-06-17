<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if(!isset($_POST['btnRezervacija']) || !isset($_SESSION['korisnik'])) {
    header("Location: ../../index.php?page=pocetna");
    exit();
}

$restoranId = (int)$_POST['restoran_id'];
$datum = trim($_POST['datum']);
$vreme = trim($_POST['vreme']);
$brojOsoba = (int)$_POST['broj_osoba'];
$korisnikId = (int)$_SESSION['korisnik']->id;

if(empty($datum) || empty($vreme) || $brojOsoba <= 0) {
    $error = "Sva polja moraju biti ispravno popunjena.";
    header("Location: ../../index.php?page=detalji-restorana&id=$restoranId&res_err=" . urlencode($error));
    exit();
}

try {
    $upit = "INSERT INTO rezervacije (korisnik_id, restoran_id, datum_rezervacije, vreme_rezervacije, broj_osoba) 
             VALUES (:korisnik_id, :restoran_id, :datum, :vreme, :broj_osoba)";

    $stmt = $conn->prepare($upit);
    $stmt->execute([
        'korisnik_id' => $korisnikId,
        'restoran_id' => $restoranId,
        'datum' => $datum,
        'vreme' => $vreme,
        'broj_osoba' => $brojOsoba
    ]);

    $poruka = "Uspešno ste rezervisali sto!";
    header("Location: ../../index.php?page=detalji-restorana&id=$restoranId&res_msg=" . urlencode($poruka));
    exit();

} catch(PDOException $e) {
    $error = "Greška na serveru prilikom kreiranja rezervacije.";
    header("Location: ../../index.php?page=detalji-restorana&id=$restoranId&res_err=" . urlencode($error));
    exit();
}
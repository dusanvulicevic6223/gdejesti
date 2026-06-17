<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if(!isset($_SESSION['korisnik']) || (int)$_SESSION['korisnik']->uloga_id !== 1) {
    header("Location: ../../index.php?page=pocetna");
    exit();
}

if(isset($_GET['id']) && isset($_GET['akcija'])) {
    $korisnikId = (int)$_GET['id'];
    $akcija = trim($_GET['akcija']);

    if($korisnikId === (int)$_SESSION['korisnik']->id) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Nemoguće izvršiti akciju nad sopstvenim nalogom!"));
        exit();
    }

    $novaVrednostStatusa = 0;
    $porukaUspeha = "Nalog korisnika je uspešno aktiviran.";

    if($akcija === 'banuj') {
        $novaVrednostStatusa = 1;
        $porukaUspeha = "Korisnik je uspešno banovan. Njegov pristup sistemu je onemogućen.";
    }

    try {
        $upit = "UPDATE korisnici 
                 SET zakljucan = :status, 
                     broj_pokusaja = 0, 
                     vreme_poslednjeg_pokusaja = NULL 
                 WHERE id = :id";

        $stmt = $conn->prepare($upit);
        $stmt->execute([
            'status' => $novaVrednostStatusa,
            'id' => $korisnikId
        ]);

        header("Location: ../../index.php?page=admin&msg=" . urlencode($porukaUspeha));
        exit();

    } catch(PDOException $e) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Greška u bazi: " . $e->getMessage()));
        exit();
    }
} else {
    header("Location: ../../index.php?page=admin");
    exit();
}
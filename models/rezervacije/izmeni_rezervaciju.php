<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

// Bezbednosna provera
if(!isset($_SESSION['korisnik'])) {
    header("Location: ../../index.php?page=login");
    exit();
}

$korisnikId = (int)$_SESSION['korisnik']->id;
$rezervacijaId = (int)$_POST['rezervacija_id'];

if(isset($_POST['btnOtkazi'])) {
    try {
        $upit = "DELETE FROM rezervacije WHERE id = :id AND korisnik_id = :korisnik_id";
        $stmt = $conn->prepare($upit);
        $stmt->execute([
            'id' => $rezervacijaId,
            'korisnik_id' => $korisnikId
        ]);

        $poruka = "Rezervacija je uspešno otkazana.";
        header("Location: ../../index.php?page=profil&mod_msg=" . urlencode($poruka));
        exit();
    } catch(PDOException $e) {
        $greska = "Greška prilikom brisanja.";
        header("Location: ../../index.php?page=profil&mod_err=" . urlencode($greska));
        exit();
    }
}

if(isset($_POST['btnIzmeni'])) {
    if(!isset($_POST['datum']) || !isset($_POST['vreme']) || !isset($_POST['broj_osoba'])) {
        $greska = "Nedostaju podaci za izmenu.";
        header("Location: ../../index.php?page=profil&mod_err=" . urlencode($greska));
        exit();
    }

    $datum = trim($_POST['datum']);
    $vreme = trim($_POST['vreme']);
    $brojOsoba = (int)$_POST['broj_osoba'];

    if($datum === "" || $vreme === "" || $brojOsoba <= 0) {
        $greska = "Sva polja moraju biti popunjena.";
        header("Location: ../../index.php?page=profil&mod_err=" . urlencode($greska));
        exit();
    }

    try {
        $upit = "UPDATE rezervacije 
                 SET datum_rezervacije = :datum_rezervacije, vreme_rezervacije = :vreme, broj_osoba = :broj_osoba 
                 WHERE id = :id AND korisnik_id = :korisnik_id";

        $stmt = $conn->prepare($upit);
        $stmt->execute([
            'datum_rezervacije' => $datum,
            'vreme' => $vreme,
            'broj_osoba' => $brojOsoba,
            'id' => $rezervacijaId,
            'korisnik_id' => $korisnikId
        ]);

        $poruka = "Rezervacija je uspešno izmenjena.";
        header("Location: ../../index.php?page=profil&mod_msg=" . urlencode($poruka));
        exit();
    } catch(PDOException $e) {
        $greska = "Greška prilikom ažuriranja podataka u bazi.";
        header("Location: ../../index.php?page=profil&mod_err=" . urlencode($greska));
        exit();
    }
}
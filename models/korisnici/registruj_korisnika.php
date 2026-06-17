<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if(isset($_POST['btnRegistracija'])) {
    $ime = trim($_POST['ime']);
    $prezime = trim($_POST['prezime']);
    $email = trim($_POST['email']);
    $lozinka = $_POST['lozinka'];

    if(empty($ime) || empty($prezime) || empty($email) || empty($lozinka)) {
        header("Location: ../../index.php?page=registracija&err=" . urlencode("Sva polja su obavezna."));
        exit();
    }

    $reImePrezime = "/^[a-zA-ZčćžšđČĆŽŠĐ ]+$/u";
    if(!preg_match($reImePrezime, $ime) || !preg_match($reImePrezime, $prezime)) {
        header("Location: ../../index.php?page=registracija&err=" . urlencode("Ime i prezime mogu sadržati samo slova."));
        exit();
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../../index.php?page=registracija&err=" . urlencode("Email nije u ispravnom formatu."));
        exit();
    }

    if(strlen($lozinka) < 6) {
        header("Location: ../../index.php?page=registracija&err=" . urlencode("Lozinka mora imati najmanje 6 karaktera."));
        exit();
    }

    try {
        $proveraUpit = "SELECT id FROM korisnici WHERE email = :email";
        $stmtProvera = $conn->prepare($proveraUpit);
        $stmtProvera->execute(['email' => $email]);

        if($stmtProvera->rowCount() > 0) {
            header("Location: ../../index.php?page=registracija&err=" . urlencode("Korisnik sa ovim email-om već postoji."));
            exit();
        }

        $hesiranaLozinka = password_hash($lozinka, PASSWORD_BCRYPT);
        $idUlogeKorisnik = 2; // Običan korisnik

        $upisUpit = "INSERT INTO korisnici (ime, prezime, email, lozinka, uloga_id, aktivan, aktivacioni_token) 
                     VALUES (:ime, :prezime, :email, :lozinka, :uloga_id, 1, NULL)";

        $stmtUpis = $conn->prepare($upisUpit);
        $stmtUpis->execute([
            'ime' => $ime,
            'prezime' => $prezime,
            'email' => $email,
            'lozinka' => $hesiranaLozinka,
            'uloga_id' => $idUlogeKorisnik
        ]);

        // Jednostavna i čista poruka uspeha
        header("Location: ../../index.php?page=login&msg=" . urlencode("Registracija uspešna! Možete se ulogovati odmah."));
        exit();

    } catch(PDOException $e) {
        header("Location: ../../index.php?page=registracija&err=" . urlencode("Sistemska greška na serveru prilikom registracije."));
        exit();
    }
} else {
    header("Location: ../../index.php?page=pocetna");
    exit();
}
<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if(isset($_POST['btnLogin'])) {
    $email = trim($_POST['email']);
    $lozinka = $_POST['lozinka'];

    if(empty($email) || empty($lozinka)) {
        header("Location: ../../index.php?page=login&err=" . urlencode("Sva polja su obavezna."));
        exit();
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../../index.php?page=login&err=" . urlencode("Uneti email nije u ispravnom formatu."));
        exit();
    }

    try {
        $upit = "SELECT k.*, u.naziv AS naziv_uloge FROM korisnici k 
                 INNER JOIN uloge u ON k.uloga_id = u.id 
                 WHERE k.email = :email";
        $stmt = $conn->prepare($upit);
        $stmt->execute(['email' => $email]);

        if($stmt->rowCount() === 0) {
            header("Location: ../../index.php?page=login&err=" . urlencode("Pogrešan email ili lozinka."));
            exit();
        }

        $korisnik = $stmt->fetch();

        // Ostaje samo provera da li ga je Admin banovao preko panela
        if((int)$korisnik->zakljucan === 1) {
            if((int)$korisnik->broj_pokusaja === 0) {
                $error = "Vaš nalog je suspendovan od strane administratora.";
            } else {
                $error = "Vaš nalog je zaključan zbog previše neuspešnih pokušaja prijave.";
            }
            header("Location: ../../index.php?page=login&err=" . urlencode($error));
            exit();
        }

        $lozinkaJeTacna = password_verify($lozinka, $korisnik->lozinka);

        if($lozinkaJeTacna === true) {
            unset($_SESSION['korisnik']);

            $resetUpit = "UPDATE korisnici SET broj_pokusaja = 0, vreme_poslednjeg_pokusaja = NULL WHERE id = :id";
            $conn->prepare($resetUpit)->execute(['id' => $korisnik->id]);

            $logovanjeUpit = "INSERT INTO logovanja_korisnika (korisnik_id) VALUES (:id)";
            $conn->prepare($logovanjeUpit)->execute(['id' => $korisnik->id]);

            $_SESSION['korisnik'] = $korisnik;

            if($korisnik->naziv_uloge === 'Admin') {
                header("Location: ../../index.php?page=admin");
            } else {
                header("Location: ../../index.php?page=pocetna");
            }
            exit();

        } else {
            unset($_SESSION['korisnik']);

            $trenutnoVreme = time();
            $vremePoslednjegPokusaja = strtotime($korisnik->vreme_poslednjeg_pokusaja);
            $razlikaUMinutima = ($trenutnoVreme - $vremePoslednjegPokusaja) / 60;

            if($korisnik->vreme_poslednjeg_pokusaja == NULL || $razlikaUMinutima > 5) {
                $noviBrojPokusaja = 1;
            } else {
                $noviBrojPokusaja = (int)$korisnik->broj_pokusaja + 1;
            }

            $azurirajPokusajeUpit = "UPDATE korisnici SET broj_pokusaja = :broj, vreme_poslednjeg_pokusaja = NOW() WHERE id = :id";
            $conn->prepare($azurirajPokusajeUpit)->execute([
                'broj' => $noviBrojPokusaja,
                'id' => $korisnik->id
            ]);

            if($noviBrojPokusaja >= 5) {
                $zakljucajUpit = "UPDATE korisnici SET zakljucan = 1 WHERE id = :id";
                $conn->prepare($zakljucajUpit)->execute(['id' => $korisnik->id]);

                $error = "Nalog je zaključan zbog 5 neuspešnih pokušaja.";
                header("Location: ../../index.php?page=login&err=" . urlencode($error));
                exit();
            }

            $preostaloPokusaja = 5 - $noviBrojPokusaja;
            $error = "Pogrešan email ili lozinka. Preostalo pokušaja: " . $preostaloPokusaja;
            header("Location: ../../index.php?page=login&err=" . urlencode($error));
            exit();
        }

    } catch(PDOException $e) {
        header("Location: ../../index.php?page=login&err=" . urlencode("Sistemska greška na serveru."));
        exit();
    }
} else {
    header("Location: ../../index.php?page=pocetna");
    exit();
}
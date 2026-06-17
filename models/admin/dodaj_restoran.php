<?php
session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if(!isset($_SESSION['korisnik']) || (int)$_SESSION['korisnik']->uloga_id !== 1) {
    header("Location: ../../index.php?page=pocetna");
    exit();
}

if(isset($_POST['btnDodajRestoran'])) {
    $naziv = trim($_POST['naziv']);
    $gradId = (int)$_POST['grad_id'];
    $cenaIndeks = (int)$_POST['cena_indeks'];
    $opis = trim($_POST['opis']);

    if(!isset($_FILES['slikaRestorana']) || $_FILES['slikaRestorana']['error'] !== UPLOAD_ERR_OK) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Greška prilikom slanja slike."));
        exit();
    }

    $fajl = $_FILES['slikaRestorana'];
    $fajlIme = $fajl['name'];
    $fajlTmp = $fajl['tmp_name'];

    if(empty($naziv) || $gradId <= 0 || $cenaIndeks < 1 || $cenaIndeks > 4 || empty($opis)) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Neispravni tekstualni podaci. Sva polja su obavezna."));
        exit();
    }

    $ekstenzija = strtolower(pathinfo($fajlIme, PATHINFO_EXTENSION));
    $dozvoljeneEkstenzije = ['jpg', 'jpeg', 'png'];

    if(!in_array($ekstenzija, $dozvoljeneEkstenzije)) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Dozvoljeni formati slika su samo JPG, JPEG i PNG."));
        exit();
    }

    $cistoIme = strtolower(trim($naziv));
    $cistoIme = str_replace(['š', 'đ', 'č', 'ć', 'ž'], ['s', 'd', 'c', 'c', 'z'], $cistoIme);
    $cistoIme = preg_replace('/[^a-z0-9]/', '_', $cistoIme);
    $cistoIme = preg_replace('/_+/', '_', $cistoIme);

    $novoImeFajla = $cistoIme . "_" . time() . "." . $ekstenzija;

    $direktorijumOriginal = __DIR__ . "/../../assets/images/";
    $direktorijumThumb = __DIR__ . "/../../assets/images/thumbs/";

    if (!file_exists($direktorijumOriginal)) { mkdir($direktorijumOriginal, 0777, true); }
    if (!file_exists($direktorijumThumb)) { mkdir($direktorijumThumb, 0777, true); }

    $fizickaPutanjaOriginal = $direktorijumOriginal . $novoImeFajla;
    $fizickaPutanjaThumb = $direktorijumThumb . $novoImeFajla;

    if(move_uploaded_file($fajlTmp, $fizickaPutanjaOriginal)) {

        if($ekstenzija === 'png') {
            $izvornaSlika = imagecreatefrompng($fizickaPutanjaOriginal);
        } else {
            $izvornaSlika = imagecreatefromjpeg($fizickaPutanjaOriginal);
        }

        $sirinaOriginal = imagesx($izvornaSlika);
        $visinaOriginal = imagesy($izvornaSlika);

        $novaSirina = 150;
        $novaVisina = floor($visinaOriginal * ($novaSirina / $sirinaOriginal));

        $praznoPlatno = imagecreatetruecolor($novaSirina, $novaVisina);

        if($ekstenzija === 'png') {
            imagealphablending($praznoPlatno, false);
            imagesavealpha($prazanPlatno, true);
        }

        imagecopyresampled($praznoPlatno, $izvornaSlika, 0, 0, 0, 0, $novaSirina, $novaVisina, $sirinaOriginal, $visinaOriginal);

        if($ekstenzija === 'png') {
            imagepng($praznoPlatno, $fizickaPutanjaThumb);
        } else {
            imagejpeg($praznoPlatno, $fizickaPutanjaThumb, 85);
        }

        imagedestroy($izvornaSlika);
        imagedestroy($praznoPlatno);
        // -----------------------------------------------------------

        try {
            $upit = "INSERT INTO restorani (naziv, slika_original, slika_thumb, cena_indeks, grad_id, opis) 
                     VALUES (:naziv, :slika_orig, :slika_thumb, :cena, :grad_id, :opis)";

            $stmt = $conn->prepare($upit);
            $stmt->execute([
                'naziv'        => $naziv,
                'slika_orig'   => $novoImeFajla,
                'slika_thumb'  => $novoImeFajla,
                'cena'         => $cenaIndeks,
                'grad_id'      => $gradId,
                'opis'         => $opis
            ]);
        } catch(PDOException $e) {
            header("Location: ../../index.php?page=admin&err=" . urlencode("Baza javlja grešku: " . $e->getMessage()));
            exit();
        }
    } else {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Greška pri premeštanju fajla na serveru."));
        exit();
    }
}

header("Location: ../../index.php?page=admin");
exit();
<?php

session_start();
require_once __DIR__ . "/../../config/connection.php";
global $conn;

if (!isset($_SESSION['korisnik']) || (int)$_SESSION['korisnik']->uloga_id !== 1) {
    header("Location: ../../index.php?page=pocetna");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        $upitSlika = "SELECT slika_original, slika_thumb FROM restorani WHERE id = :id";
        $stmtSlika = $conn->prepare($upitSlika);
        $stmtSlika->execute(['id' => $id]);
        $restoran = $stmtSlika->fetch();

        if ($restoran) {
            $putanjaOriginal = __DIR__ . "/../../assets/images/" . $restoran->slika_original;
            $putanjaThumb = __DIR__ . "/../../assets/images/thumb/" . $restoran->slika_thumb;

            if (!empty($restoran->slika_original) && file_exists($putanjaOriginal)) {
                unlink($putanjaOriginal);
            }

            if (!empty($restoran->slika_thumb) && file_exists($putanjaThumb)) {
                unlink($putanjaThumb);
            }
        }

        $upitObrisi = "DELETE FROM restorani WHERE id = :id";
        $stmtObrisi = $conn->prepare($upitObrisi);
        $stmtObrisi->execute(['id' => $id]);

        // Vraćanje na admin panel sa porukom o uspehu
        header("Location: ../../index.php?page=admin&msg=" . urlencode("Restoran je uspešno obrisan iz sistema."));
        exit();

    } catch (PDOException $e) {
        header("Location: ../../index.php?page=admin&err=" . urlencode("Greška pri brisanju: " . $e->getMessage()));
        exit();
    }
} else {
    header("Location: ../../index.php?page=admin");
    exit();
}
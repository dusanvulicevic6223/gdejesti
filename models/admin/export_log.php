<?php
session_start();

if(!isset($_SESSION['korisnik']) || (int)$_SESSION['korisnik']->uloga_id !== 1) {
    header("Location: ../../index.php?page=pocetna");
    exit();
}

$putanjaDoFajla = __DIR__ . "/../../data/log.txt";

if(file_exists($putanjaDoFajla)) {

    if (ob_get_level()) { ob_end_clean(); }

    header('Content-Description: File Transfer');
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="log_izvestaj_' . date('d_m_Y') . '.txt"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($putanjaDoFajla));

    readfile($putanjaDoFajla);
    exit();
} else {
    header("Location: ../../index.php?page=admin&err=" . urlencode("Fajl za eksport ne postoji."));
    exit();
}
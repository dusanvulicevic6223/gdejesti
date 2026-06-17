
<?php

$host = "localhost";
$db_name = "restorani_baza";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
} catch(PDOException $e) {
    echo "Greška sa konekcijom: " . $e->getMessage();
    die();
}

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function zabeleziPristup() {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stranica = $_SERVER['REQUEST_URI'];
    $vreme = date("Y-m-col H:i:s");
    $korisnik_id = isset($_SESSION['korisnik']) ? $_SESSION['korisnik']->id : 'Gost';

    $red = "[$vreme]\tIP: $ip\tStranica: $stranica\tKorisnikID: $korisnik_id\n";

    $putanja = __DIR__ . "/../data/log.txt";

    file_put_contents($putanja, $red, FILE_APPEND);
}

zabeleziPristup();
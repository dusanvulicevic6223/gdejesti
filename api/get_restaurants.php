<?php
header("Content-Type: application/json");
require_once "../config/connection.php";
global $conn;

try {
    $gradId = isset($_GET['gradId']) ? (int)$_GET['gradId'] : 0;
    $sortiranje = isset($_GET['sort']) ? $_GET['sort'] : 'naziv-asc';
    $stranica = isset($_GET['stranica']) ? (int)$_GET['stranica'] : 1;

    $poStranici = 3;
    $offset = ($stranica - 1) * $poStranici;

    $params = [];

    $brojUpit = "SELECT COUNT(*) FROM restorani WHERE 1=1";

    if($gradId > 0) {
        $brojUpit .= " AND grad_id = :gradId";
        $params['gradId'] = $gradId;
    }

    $stmtBroj = $conn->prepare($brojUpit);
    $stmtBroj->execute($params);
    $ukupnoRestorana = $stmtBroj->fetchColumn();
    $ukupnoStranica = ceil($ukupnoRestorana / $poStranici);

    $glavniUpit = "SELECT * FROM restorani WHERE 1=1";

    if($gradId > 0) {
        $glavniUpit .= " AND grad_id = :gradId";
    }

    switch($sortiranje) {
        case 'naziv-desc':
            $glavniUpit .= " ORDER BY naziv DESC";
            break;
        case 'cena-asc':
            $glavniUpit .= " ORDER BY cena_indeks ASC";
            break;
        case 'cena-desc':
            $glavniUpit .= " ORDER BY cena_indeks DESC";
            break;
        case 'naziv-asc':
        default:
            $glavniUpit .= " ORDER BY naziv ASC";
            break;
    }

    $glavniUpit .= " LIMIT $poStranici OFFSET $offset";

    $stmtGlavni = $conn->prepare($glavniUpit);
    $stmtGlavni->execute($params);
    $restorani = $stmtGlavni->fetchAll();

    echo json_encode([
        'uspesno' => true,
        'restorani' => $restorani,
        'ukupnoStranica' => $ukupnoStranica,
        'trenutnaStranica' => $stranica
    ]);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'uspesno' => false,
        'poruka' => 'Greška na serveru prilikom čitanja podataka.'
    ]);
}
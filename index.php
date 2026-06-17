<?php
require_once "config/connection.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'pocetna';

include_once "views/fixed/header.php";

switch($page) {
    case 'pocetna':
        include_once "views/pages/pocetna.php";
        break;
    case 'restorani':
        include_once "views/pages/restorani.php";
        break;
    case 'login':
        include_once "views/pages/login.php";
        break;
    case 'registracija':
        include_once "views/pages/registracija.php";
        break;
    case 'admin':
        include_once "views/pages/admin.php";
        break;
    case 'detalji-restorana':
        include "views/pages/detalji_restorana.php";
        break;
    case 'profil':
        include "views/pages/profil.php";
        break;
    case 'autor':
        include "views/pages/autor.php";
        break;
    default:
        include_once "views/pages/404.php";
        break;
}

include_once "views/fixed/footer.php";
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezervacija Restorana | Gde Jesti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

<header class="bg-white shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light container py-3">
        <a class="navbar-brand fw-bold text-danger fs-3" href="index.php?page=pocetna">🍟 Gde Jesti?</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-2 text-center align-items-center">
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="index.php?page=pocetna">Početna</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold text-dark" href="index.php?page=restorani">Restorani</a>
                </li>

                <?php if(isset($_SESSION['korisnik'])): ?>
                        <li>
                            <a class="nav-link" href="index.php?page=profil">Moj Profil</a>
                        </li>
                    <?php if($_SESSION['korisnik']->naziv_uloge == 'Admin'): ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-dark btn-sm px-3" href="index.php?page=admin">Admin Panel</a>
                        </li>

                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm px-3 text-white" href="models/korisnici/logout.php">Odjavi se (<?= $_SESSION['korisnik']->ime ?>)</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm px-3" href="index.php?page=login">Prijava</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm px-3 text-white" href="index.php?page=registracija">Registracija</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>

<main class="container my-5 flex-grow-1">
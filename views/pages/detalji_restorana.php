<?php
global $conn;

// 1. Provera da li je prosleđen validan ID restorana
if(!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>Nije izabran validan restoran.</div>";
    return;
}

$id = (int)$_GET['id'];

try {
    // Fetch-ujemo podatke o restoranu i naziv njegovog grada
    $upit = "SELECT r.*, g.naziv AS ime_grada FROM restorani r 
             INNER JOIN gradovi g ON r.grad_id = g.id 
             WHERE r.id = :id";
    $stmt = $conn->prepare($upit);
    $stmt->execute(['id' => $id]);

    if($stmt->rowCount() === 0) {
        echo "<div class='alert alert-danger text-center'>Traženi restoran ne postoji u bazi.</div>";
        return;
    }

    $restoran = $stmt->fetch();
} catch(PDOException $e) {
    echo "<div class='alert alert-danger text-center'>Greška na serveru prilikom učitavanja.</div>";
    return;
}
?>

<div class="mb-4">
    <a href="index.php?page=restorani" class="btn btn-sm btn-outline-secondary">
        &larr; Nazad na sve restorane
    </a>
</div>

<div class="row g-5">
    <div class="col-12 col-lg-7">
        <img src="assets/images/<?= $restoran->slika_original ?>" class="img-fluid rounded-3 shadow-sm mb-4 w-100" alt="<?= htmlspecialchars($restoran->naziv) ?>" style="max-height: 400px; object-fit: cover;">

        <h1 class="fw-bold text-dark mb-2"><?= htmlspecialchars($restoran->naziv) ?></h1>

        <div class="d-flex gap-2 mb-4">
            <span class="badge bg-danger">📍 <?= htmlspecialchars($restoran->ime_grada) ?>, <?= htmlspecialchars($restoran->adresa) ?></span>
            <span class="badge bg-secondary">Cena: <?= str_repeat('€', $restoran->cena_indeks) ?></span>
        </div>

        <h5 class="fw-bold text-dark mb-2">O restoranu</h5>
        <p class="text-muted lh-base"><?= htmlspecialchars($restoran->opis) ?></p>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card shadow-sm border-0 p-4 sticky-lg-top" style="top: 100px;">
            <h4 class="fw-bold text-dark mb-4"> Rezervacija stola</h4>

            <?php if(isset($_GET['res_msg'])): ?>
                <div class="alert alert-success small"><?= htmlspecialchars($_GET['res_msg']) ?></div>
            <?php endif; ?>
            <?php if(isset($_GET['res_err'])): ?>
                <div class="alert alert-danger small"><?= htmlspecialchars($_GET['res_err']) ?></div>
            <?php endif; ?>

            <?php if(isset($_SESSION['korisnik'])): ?>
                <form action="models/rezervacije/kreiraj_rezervaciju.php" method="POST">

                    <input type="hidden" name="restoran_id" value="<?= $restoran->id ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Datum</label>
                        <input type="date" name="datum" class="form-control" min="<?= date('Y-m-d') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-muted">Vreme</label>
                        <select name="vreme" class="form-select" required>
                            <option value="12:00">12:00 h</option>
                            <option value="14:00">14:00 h</option>
                            <option value="16:00">16:00 h</option>
                            <option value="18:00">18:00 h</option>
                            <option value="20:00">20:00 h</option>
                            <option value="22:00">22:00 h</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-muted">Broj osoba</label>
                        <input type="number" name="broj_osoba" class="form-control" min="1" max="10" value="2" required>
                    </div>

                    <button type="submit" name="btnRezervacija" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                        Potvrdi rezervaciju
                    </button>
                </form>
            <?php else: ?>
                <div class="text-center py-4">
                    <p class="text-muted small">Morate biti prijavljeni na sistem kako biste izvršili rezervaciju stola.</p>
                    <a href="index.php?page=login" class="btn btn-sm btn-outline-danger px-4 fw-semibold">Prijavi se odmah</a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
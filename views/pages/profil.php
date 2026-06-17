<?php
global $conn;

// Provera da li je korisnik ulogovan
if(!isset($_SESSION['korisnik'])) {
    echo "<div class='alert alert-danger text-center my-5'>Morate biti ulogovani da biste videli svoj profil.</div>";
    return;
}

$korisnikId = (int)$_SESSION['korisnik']->id;

try {
    // Izvlačimo sve rezervacije samo za ovog ulogovanog korisnika
    $upit = "SELECT r.*, res.naziv AS naziv_restorana 
             FROM rezervacije r
             INNER JOIN restorani res ON r.restoran_id = res.id
             WHERE r.korisnik_id = :korisnik_id
             ORDER BY r.id DESC";

    $stmt = $conn->prepare($upit);
    $stmt->execute(['korisnik_id' => $korisnikId]);
    $mojeRezervacije = $stmt->fetchAll();
} catch(PDOException $e) {
    echo "<div class='alert alert-danger text-center'>Greška: " . $e->getMessage() . "</div>";
    return;
}
?>

<div class="row my-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark">👤 Moj Profil</h2>
        <p class="text-muted">Dobrodošli nazad, <?= htmlspecialchars($_SESSION['korisnik']->ime) ?>. Ovde možete upravljati vašim rezervacijama.</p>
    </div>
</div>

<?php if(isset($_GET['mod_msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_GET['mod_msg']) ?></div>
<?php endif; ?>
<?php if(isset($_GET['mod_err'])): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($_GET['mod_err']) ?></div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-dark text-white fw-semibold">📅 Moje rezervacije</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Restoran</th>
                    <th>Datum</th>
                    <th>Vreme</th>
                    <th>Osoba</th>
                    <th>Akcija</th>
                </tr>
                </thead>
                <tbody>
                <?php if(count($mojeRezervacije) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Nemate napravljenih rezervacija.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($mojeRezervacije as $res): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($res->naziv_restorana) ?></strong></td>

                            <form action="models/rezervacije/izmeni_rezervaciju.php" method="POST" class="d-inline">
                                <input type="hidden" name="rezervacija_id" value="<?= $res->id ?>">

                                <td>
                                    <input type="date" name="datum" class="form-control form-control-sm" value="<?= $res->datum_rezervacije ?>" min="<?= date('Y-m-d') ?>" required>
                                </td>
                                <td>
                                    <select name="vreme" class="form-select form-select-sm" required>
                                        <option value="12:00" <?= $res->vreme_rezervacije == '12:00' ? 'selected' : '' ?>>12:00 h</option>
                                        <option value="14:00" <?= $res->vreme_rezervacije == '14:00' ? 'selected' : '' ?>>14:00 h</option>
                                        <option value="16:00" <?= $res->vreme_rezervacije == '16:00' ? 'selected' : '' ?>>16:00 h</option>
                                        <option value="18:00" <?= $res->vreme_rezervacije == '18:00' ? 'selected' : '' ?>>18:00 h</option>
                                        <option value="20:00" <?= $res->vreme_rezervacije == '20:00' ? 'selected' : '' ?>>20:00 h</option>
                                        <option value="22:00" <?= $res->vreme_rezervacije == '22:00' ? 'selected' : '' ?>>22:00 h</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="broj_osoba" class="form-control form-control-sm" value="<?= $res->broj_osoba ?>" min="1" max="10" style="width: 70px;" required>
                                </td>
                                <td>
                                    <button type="submit" name="btnIzmeni" class="btn btn-sm btn-success px-3">
                                        Izmeni
                                    </button>
                                    <button type="submit" name="btnOtkazi" class="btn btn-sm btn-outline-danger px-2" onclick="return confirm('Da li sigurno želite otkazati ovu rezervaciju?')">
                                        Otkaži
                                    </button>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
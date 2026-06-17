<?php
global $conn;

if(!isset($_SESSION['korisnik']) || (int)$_SESSION['korisnik']->uloga_id !== 1) {
    echo "<div class='alert alert-danger text-center my-5 fw-bold'>Nemate ovlašćenje za pristup ovoj stranici.</div>";
    return;
}

try {
    $rezervacijeUpit = "SELECT r.*, k.ime, k.prezime, res.naziv AS naziv_restorana 
                        FROM rezervacije r
                        INNER JOIN korisnici k ON r.korisnik_id = k.id
                        INNER JOIN restorani res ON r.restoran_id = res.id
                        ORDER BY r.id DESC";
    $sveRezervacije = $conn->query($rezervacijeUpit)->fetchAll();

    $logovanjaUpit = "SELECT l.*, k.ime, k.prezime, k.email 
                      FROM logovanja_korisnika l
                      INNER JOIN korisnici k ON l.korisnik_id = k.id
                      ORDER BY l.vreme_logovanja DESC 
                      LIMIT 10";
    $svaLogovanja = $conn->query($logovanjaUpit)->fetchAll();

    $sviRestoraniUpit = "SELECT r.*, g.naziv AS naziv_grada 
                         FROM restorani r 
                         INNER JOIN gradovi g ON r.grad_id = g.id 
                         ORDER BY r.id DESC";
    $adminRestorani = $conn->query($sviRestoraniUpit)->fetchAll();

    $sviGradoviUpit = "SELECT * FROM gradovi";
    $adminGradovi = $conn->query($sviGradoviUpit)->fetchAll();

    $korisniciUpit = "SELECT k.*, u.naziv AS naziv_uloge 
                  FROM korisnici k 
                  INNER JOIN uloge u ON k.uloga_id = u.id 
                  WHERE k.uloga_id != 1
                  ORDER BY k.id DESC";

    $sviKorisnici = $conn->query($korisniciUpit)->fetchAll();

} catch(PDOException $e) {
    echo "<div class='alert alert-danger text-center my-5'>Greška na serveru: " . $e->getMessage() . "</div>";
    return;
}

$putanjaDoFajla = __DIR__ . "/../../data/log.txt";
$sviPristupi = [];
if(file_exists($putanjaDoFajla)) {
    $sviPristupi = file($putanjaDoFajla);
    $sviPristupi = array_reverse($sviPristupi);
}
?>

<div class="row my-4">
    <div class="col-12">
        <h2 class="fw-bold text-dark mb-2">Admin Panel</h2>
        <p class="text-muted">Dobrodošli, <?= htmlspecialchars($_SESSION['korisnik']->ime) ?></p>
    </div>
</div>

<?php if(isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <?= htmlspecialchars($_GET['msg']) ?>
    </div>
<?php endif; ?>
<?php if(isset($_GET['err'])): ?>
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <?= htmlspecialchars($_GET['err']) ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-dark text-white fw-semibold py-3">
        Sve rezervacije stolova
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Gost</th>
                    <th>Restoran</th>
                    <th>Datum</th>
                    <th>Vreme</th>
                    <th>Broj osoba</th>
                </tr>
                </thead>
                <tbody>
                <?php if(count($sveRezervacije) === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Trenutno nema napravljenih rezervacija u bazi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($sveRezervacije as $res): ?>
                        <tr>
                            <td class="fw-bold">#<?= $res->id ?></td>
                            <td><?= htmlspecialchars($res->ime . " " . $res->prezime) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($res->naziv_restorana) ?></span></td>
                            <td><?= date("d.m.Y.", strtotime($res->datum_rezervacije)) ?></td>
                            <td><?= htmlspecialchars($res->vreme_rezervacije) ?> h</td>
                            <td><strong><?= $res->broj_osoba ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-lg-4 mb-4 mb-lg-0">
        <div class="card shadow-sm border-0 p-4 bg-light">
            <h5 class="fw-bold text-dark mb-3"> Dodaj novi restoran</h5>

            <form action="models/admin/dodaj_restoran.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Naziv restorana</label>
                    <input type="text" name="naziv" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Izaberi grad</label>
                    <select name="grad_id" class="form-select form-select-sm" required>
                        <option value="">-- Izaberi --</option>
                        <?php foreach($adminGradovi as $g): ?>
                            <option value="<?= $g->id ?>"><?= htmlspecialchars($g->naziv) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Cena indeks (1-4)</label>
                    <input type="number" name="cena_indeks" class="form-control form-control-sm" min="1" max="4" placeholder="Npr. 2" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Opis restorana</label>
                    <textarea name="opis" class="form-control form-control-sm" rows="3" placeholder="Unesite kratak opis restorana, kuhinju, ambijent..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Slika restorana (JPG, JPEG, PNG)</label>
                    <input type="file" name="slikaRestorana" class="form-control form-control-sm" accept="image/jpeg, image/jpg, image/png" required>
                </div>

                <button type="submit" name="btnDodajRestoran" class="btn btn-sm btn-primary w-100 fw-bold py-2">Sačuvaj restoran</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-semibold py-3">
                Restorani
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Slika</th>
                            <th>Naziv</th>
                            <th>Grad</th>
                            <th>Cena</th>
                            <th class="text-center">Akcija</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach($adminRestorani as $rest): ?>
                            <tr>
                                <td><img src="assets/images/thumbs/<?= $rest->slika_thumb ?>" style="width: 50px; height: 38px; object-fit: cover;" class="rounded border"></td>
                                <td class="fw-bold"><?= htmlspecialchars($rest->naziv) ?></td>
                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($rest->naziv_grada) ?></span></td>
                                <td><span class="text-success fw-bold"><?= str_repeat('€', $rest->cena_indeks) ?></span></td>
                                <td class="text-center">
                                    <a href="models/admin/obrisi_restoran.php?id=<?= $rest->id ?>" class="btn btn-sm btn-outline-danger px-3" onclick="return confirm('PAŽNJA: Brisanjem restorana brišete i sve njegove rezervisane termine! Da li ste sigurni?')">
                                        Obriši
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-dark text-white fw-semibold py-3">
        👥 Upravljanje korisnicima (Banovanje naloga)
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Korisnik</th>
                    <th>Email</th>
                    <th>Uloga</th>
                    <th>Status naloga</th>
                    <th class="text-center">Akcija</th>
                </tr>
                </thead>
                <tbody>
                <?php if(count($sviKorisnici) === 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Nema registrovanih korisnika u bazi.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($sviKorisnici as $kor): ?>
                        <tr>
                            <td>#<?= $kor->id ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($kor->ime . " " . $kor->prezime) ?></td>
                            <td><?= htmlspecialchars($kor->email) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($kor->naziv_uloge) ?></span></td>
                            <td>
                                <?php if((int)$kor->zakljucan === 1): ?>
                                    <span class="badge bg-danger"> Blokiran</span>
                                <?php else: ?>
                                    <span class="badge bg-success"> Aktivan</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if((int)$kor->zakljucan === 1): ?>
                                    <a href="models/admin/promeni_status_korisnika.php?id=<?= $kor->id ?>&akcija=odblokiraj" class="btn btn-sm btn-success px-3 fw-semibold">
                                        Odblokiraj
                                    </a>
                                <?php else: ?>
                                    <a href="models/admin/promeni_status_korisnika.php?id=<?= $kor->id ?>&akcija=banuj" class="btn btn-sm btn-danger px-3 fw-semibold" onclick="return confirm('Da li ste sigurni da želite da banujete ovog korisnika? Neće moći da se uloguje na sajt.')">
                                        Blokiraj nalog
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-secondary text-white fw-semibold">
                Logovanje
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-sm align-middle mb-0 small">
                        <thead class="table-light">
                        <tr>
                            <th>Korisnik</th>
                            <th>Email</th>
                            <th>Vreme prijave</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if(count($svaLogovanja) === 0): ?>
                            <tr>
                                <td colspan="3" class="text-center py-3 text-muted">Nema logova.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($svaLogovanja as $log): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($log->ime . " " . $log->prezime) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($log->email) ?></td>
                                    <td><span class="text-dark"> <?= date("d.m.Y. H:i", strtotime($log->vreme_logovanja)) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-info text-white fw-semibold d-flex justify-content-between align-items-center py-2">
                <span>Sve posete sajta</span>
                <a href="models/admin/export_log.php" class="btn btn-sm btn-light fw-bold text-info shadow-sm px-3 py-1" style="font-size: 12px;">
                     Preuzmi fajl
                </a>
            </div>
            <div class="card-body py-2 px-3" style="max-height: 250px; overflow-y: auto; background-color: #f8f9fa;">
                <?php if(count($sviPristupi) === 0): ?>
                    <p class="text-muted small mb-0 py-2">Fajl sa pristupima je prazan.</p>
                <?php else: ?>
                    <div class="font-monospace text-dark" style="font-size: 11px; line-height: 1.6;">
                        <?php
                        $b = 0;
                        foreach($sviPristupi as $p):
                            if($b >= 30) break; // Prikazujemo top 30 najsvežijih redova
                            ?>
                            <div class="border-bottom py-1 text-truncate">▪️ <?= htmlspecialchars(trim($p)) ?></div>
                            <?php
                            $b++;
                        endforeach;
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
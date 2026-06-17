<?php
global $conn;

// Vučemo sve gradove iz baze za potrebe padajućeg menija (filtera)
try {
    $gradoviUpit = "SELECT * FROM gradovi";
    $gradovi = $conn->query($gradoviUpit)->fetchAll();
} catch(PDOException $e) {
    $gradovi = [];
}
?>
<div class="row">
    <div class="col-12 col-lg-3 mb-4">
        <div class="card shadow-sm p-4 border-0">
            <h5 class="fw-bold text-dark mb-3"> Filtriraj i Sortiraj</h5>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Izaberite grad</label>
                <select id="ddlGrad" class="form-select">
                    <option value="0">Svi gradovi</option>
                    <?php foreach($gradovi as $g): ?>
                        <option value="<?= $g->id ?>"><?= htmlspecialchars($g->naziv) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Sortiraj po</label>
                <select id="ddlSort" class="form-select">
                    <option value="naziv-asc">Nazivu (A - Z)</option>
                    <option value="naziv-desc">Nazivu (Z - A)</option>
                    <option value="cena-asc">Ceni (Jeftinije prvo)</option>
                    <option value="cena-desc">Ceni (Skuplje prvo)</option>
                </select>
            </div>

            <button id="btnReset" class="btn btn-sm btn-outline-secondary w-100 mt-2">Resetuj filtere</button>
        </div>
    </div>
    <div class="col-12 col-lg-9">
        <div id="restorani-kontejner" class="row g-4">
            <div class="text-center py-5">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Učitavanje...</span>
                </div>
            </div>
        </div>
        <div class="row mt-5">
            <div class="col-12 d-flex justify-content-center">
                <nav>
                    <ul id="paginacija-kontejner" class="pagination shadow-sm">
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
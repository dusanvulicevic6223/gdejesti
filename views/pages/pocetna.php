<div class="p-5 mb-5 text-white text-center rounded-3 shadow hero-bg bg-dark">
    <div class="py-5">
        <h1 class="display-4 fw-bold">Pronađite i rezervišite savršen sto</h1>
        <p class="fs-5 mx-auto my-4" style="max-width: 700px;">
            Pregledajte najbolje restorane u gradu, pročitajte utiske gostiju i obezbedite svoje mesto brzo i lako.
        </p>
        <a href="index.php?page=restorani" class="btn btn-danger btn-lg px-5 fw-bold shadow-sm">Istraži restorane</a>
    </div>
</div>

<div class="my-5">
    <h3 class="fw-bold text-dark mb-4 text-center text-md-start"> Izdvajamo za vas</h3>

    <div class="row g-4">
        <?php
        try {
            $upit = "SELECT * FROM restorani LIMIT 3";
            $priprema = $conn->query($upit);
            $restorani = $priprema->fetchAll();

            if(count($restorani) > 0):
                foreach($restorani as $r): ?>
                    <div class="col-12 col-md-4">
                        <div class="card h-100 shadow-sm restoran-kartica">
                            <img src="assets/images/thumbs/<?= $r->slika_thumb ?>" class="card-img-top" alt="<?= $r->naziv ?>">

                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark mb-2"><?= $r->naziv ?></h5>
                                <p class="card-text text-muted small flex-grow-1">
                                    <?= substr($r->opis, 0, 110) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span class="badge bg-secondary">Cena: <?= str_repeat('€', $r->cena_indeks) ?></span>
                                    <a href="index.php?page=detalji-restorana&id=<?= $r->id ?>" class="btn btn-sm btn-outline-danger px-3">
                                        Pogledaj profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach;
            else: ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center" role="alert">
                        Trenutno nema unetih restorana u bazi podataka. Posetite nas kasnije!
                    </div>
                </div>
            <?php endif;
        } catch(PDOException $e) {
            echo "<div class='alert alert-danger'>Greška prilikom čitanja podataka sa servera.</div>";
        }
        ?>
    </div>
</div>
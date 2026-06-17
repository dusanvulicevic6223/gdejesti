<div class="row justify-content-center">
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card shadow-sm border-0 p-4">
            <div class="card-body">
                <h3 class="card-title text-center fw-bold mb-4 text-dark">Dobrodošli nazad</h3>

                <?php if(isset($_GET['msg'])): ?>
                    <div class="alert alert-success small">
                        <?= $_GET['msg'] ?>
                    </div>
                <?php endif; ?>
                <?php if(isset($_GET['err'])): ?>
                    <div class="alert alert-danger text-center small"><?= htmlspecialchars($_GET['err']) ?></div>
                <?php endif; ?>

                <form action="models/korisnici/prijavi_korisnika.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email adresa</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Lozinka</label>
                        <input type="password" name="lozinka" class="form-control" required>
                    </div>

                    <button type="submit" name="btnLogin" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                        Prijavi se
                    </button>
                </form>

                <div class="text-center mt-4 small">
                    <span class="text-muted">Nemate nalog?</span>
                    <a href="index.php?page=registracija" class="text-danger fw-semibold text-decoration-none">Registrujte se</a>
                </div>
            </div>
        </div>
    </div>
</div>
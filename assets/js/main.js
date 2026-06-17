
let trenutnoStanje = {
    gradId: 0,
    sort: 'naziv-asc',
    stranica: 1
};

document.addEventListener("DOMContentLoaded", function() {

    if(document.getElementById("restorani-kontejner")) {

        ucitajRestorane();

        document.getElementById("ddlGrad").addEventListener("change", function(e) {
            trenutnoStanje.gradId = e.target.value;
            trenutnoStanje.stranica = 1;
            ucitajRestorane();
        });

        document.getElementById("ddlSort").addEventListener("change", function(e) {
            trenutnoStanje.sort = e.target.value;
            trenutnoStanje.stranica = 1;
            ucitajRestorane();
        });

        document.getElementById("btnReset").addEventListener("click", function() {
            document.getElementById("ddlGrad").value = "0";
            document.getElementById("ddlSort").value = "naziv-asc";

            trenutnoStanje = { gradId: 0, sort: 'naziv-asc', stranica: 1 };
            ucitajRestorane();
        });
    }
});

function ucitajRestorane() {
    const kontejner = document.getElementById("restorani-kontejner");

    kontejner.innerHTML = `
        <div class="text-center w-100 py-5">
            <div class="spinner-border text-danger" role="status"></div>
        </div>`;

    const url = `api/get_restaurants.php?gradId=${trenutnoStanje.gradId}&sort=${trenutnoStanje.sort}&stranica=${trenutnoStanje.stranica}`;

    fetch(url)
        .then(response => {
            if (!response.ok) {
                throw new Error("Mrežna greška.");
            }
            return response.json(); 
        })
        .then(data => {
            if(data.uspesno) {
                prikažiRestorane(data.restorani);
                prikažiPaginaciju(data.ukupnoStranica, data.trenutnaStranica);
            } else {
                kontejner.innerHTML = `<div class="alert alert-danger w-100 text-center">${data.poruka}</div>`;
            }
        })
        .catch(error => {
            console.error("Greška:", error);
            kontejner.innerHTML = `<div class="alert alert-danger w-100 text-center">Došlo je do greške prilikom učitavanja podataka.</div>`;
        });
}

function prikažiRestorane(restorani) {
    const kontejner = document.getElementById("restorani-kontejner");
    kontejner.innerHTML = "";

    if(restorani.length === 0) {
        kontejner.innerHTML = `<div class="alert alert-warning text-center w-100">Nema restorana koji ispunjavaju zadate filtere.</div>`;
        return;
    }

    restorani.forEach(r => {
        const cenaZnakovi = "€".repeat(r.cena_indeks);

        kontejner.innerHTML += `
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm restoran-kartica">
                    <img src="assets/images/thumbs/${r.slika_thumb}" class="card-img-top" alt="${r.naziv}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-bold text-dark mb-2">${r.naziv}</h5>
                        <p class="card-text text-muted small flex-grow-1">
                            ${r.opis.substring(0, 100)}...
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="badge bg-secondary">Cena: ${cenaZnakovi}</span>
                            <a href="index.php?page=detalji-restorana&id=${r.id}" class="btn btn-sm btn-outline-danger px-3">Pogledaj profil</a>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
}

function prikažiPaginaciju(ukupnoStranica, trenutnaStranica) {
    const kontejner = document.getElementById("paginacija-kontejner");
    kontejner.innerHTML = "";

    if(ukupnoStranica <= 1) {
        return;
    }

    for(let i = 1; i <= ukupnoStranica; i++) {
        const aktivnaKlasa = (i === trenutnaStranica) ? 'active bg-danger border-danger' : '';

        kontejner.innerHTML += `
            <li class="page-item ${aktivnaKlasa}">
                <a class="page-link text-dark fw-semibold" href="#" onclick="promeniStranicu(event, ${i})">${i}</a>
            </li>
        `;
    }
}

function promeniStranicu(event, novaStranica) {
    event.preventDefault();
    trenutnoStanje.stranica = novaStranica;
    ucitajRestorane();
}
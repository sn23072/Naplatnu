let brojevi = document.querySelectorAll(".broj");

for (let i = 0; i < brojevi.length; i++) {
    let element = brojevi[i];
    let cilj = Number(element.dataset.cilj);
    let trenutno = 0;
    let korak = Math.ceil(cilj / 40);

    let brojac = setInterval(() => {
        trenutno = trenutno + korak;

        if (trenutno >= cilj) {
            trenutno = cilj;
            clearInterval(brojac);
        }

        element.textContent = trenutno;
    }, 30);
}

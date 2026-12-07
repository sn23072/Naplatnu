let forma = document.getElementById("forma-prijedlog");
let greska = document.getElementById("js-greska");

forma.addEventListener("submit", (dogadjaj) => {
    let mjesto = document.getElementById("mjesto").value.trim();
    let opstina = document.getElementById("opstina").value;
    let opis = document.getElementById("opis").value.trim();
    let ime = document.getElementById("ime").value.trim();

    if (mjesto == "" || opstina == "" || ime == "") {
        dogadjaj.preventDefault();
        greska.textContent = "Popunite sva polja.";
        greska.style.display = "block";
    } else if (opis.length < 10) {
        dogadjaj.preventDefault();
        greska.textContent = "Opis mora imati bar 10 karaktera.";
        greska.style.display = "block";
    }
});

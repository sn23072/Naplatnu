let forma = document.getElementById("forma-narudzba");
let greska = document.getElementById("js-greska");

forma.addEventListener("submit", (dogadjaj) => {
    let ime = document.getElementById("ime").value.trim();
    let email = document.getElementById("email").value.trim();
    let poruka = document.getElementById("poruka").value.trim();

    if (ime == "" || email == "" || poruka == "") {
        dogadjaj.preventDefault();
        greska.textContent = "Popunite ime, email i poruku.";
        greska.style.display = "block";
    } else if (!email.includes("@")) {
        dogadjaj.preventDefault();
        greska.textContent = "Email nije ispravan.";
        greska.style.display = "block";
    }
});

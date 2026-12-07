let boje = ["#7FB3C8", "#E8B98A", "#A9C5A0", "#D9A3A0", "#B7A6CF", "#F0D48A", "#8FC1B5", "#E4A87C", "#9DB4D8", "#C9B99A"];

let mapa = document.getElementById("mapa");
let opstine = document.querySelectorAll("#mapa path");
let oznaka = document.getElementById("oznaka");
let okvir = document.querySelector(".mapa-okvir");
let brojNaslikanih = 0;

for (let i = 0; i < opstine.length; i++) {
    let opstina = opstine[i];
    let ime = opstina.getAttribute("name");
    let tekst = "";

    if (naslikane[ime]) {
        opstina.classList.add("naslikana");
        opstina.style.setProperty("--boja", boje[i % boje.length]);
        tekst = ime + " · slika: " + naslikane[ime];
        brojNaslikanih++;
    } else {
        opstina.classList.add("siva");
        tekst = ime + " · čeka slikara";
    }

    opstina.addEventListener("mouseenter", () => {
        if (mapa.lastElementChild != opstina) {
            mapa.appendChild(opstina);
        }
    });

    opstina.addEventListener("click", () => {
        window.location.href = "opstina.php?ime=" + encodeURIComponent(ime);
    });

    opstina.addEventListener("mousemove", (dogadjaj) => {
        let polozaj = okvir.getBoundingClientRect();
        oznaka.textContent = tekst;
        oznaka.style.left = dogadjaj.clientX - polozaj.left + 15 + "px";
        oznaka.style.top = dogadjaj.clientY - polozaj.top + 15 + "px";
        oznaka.style.display = "block";
    });

    opstina.addEventListener("mouseleave", () => {
        oznaka.style.display = "none";
    });
}

document.getElementById("broj-naslikanih").dataset.cilj = brojNaslikanih;

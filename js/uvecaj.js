let slike = document.querySelectorAll(".ram-slika img, .polaroid img");
let uvecanje = document.getElementById("uvecanje");
let uvecanaSlika = document.getElementById("uvecana-slika");

for (let i = 0; i < slike.length; i++) {
    slike[i].addEventListener("click", () => {
        uvecanaSlika.src = slike[i].src;
        uvecanje.style.display = "flex";
    });
}

uvecanje.addEventListener("click", () => {
    uvecanje.style.display = "none";
});

const kirishBtn = document.getElementById("kirishBtn");
const savatBtn = document.getElementById("savatBtn");
const kirishModal = document.getElementById("kirishModal");
const savatModal = document.getElementById("savatModal");

kirishBtn.onclick = () => kirishModal.classList.add("open");
savatBtn.onclick = () => savatModal.classList.add("open");


document.querySelectorAll(".close").forEach(btn => {
    btn.onclick = () => btn.closest(".modal").classList.remove("open");
});


document.querySelectorAll(".modal").forEach(modal => {
    modal.onclick = (e) => {
        if (e.target === modal) modal.classList.remove("open");
    };
});


const oyna = document.getElementById("oyna");
const qoshishBtn = document.getElementById("qoshishBtn");
const variantlar = document.getElementById("variantlar");
let asosiyNarx = 0;
let soni = 0;

const ichimliklar = [
    { nom: "Ichimliksiz", narx: 0 },
    { nom: "Kola", narx: 15000 },
    { nom: "Fanta", narx: 15000 },
    { nom: "Pepsi", narx: 15000 },
    { nom: "Choy", narx: 5000 },
    { nom: "Limon choy", narx: 7000 },
    { nom: "Kok choy", narx: 5000 }
];

function narxFormat(n) {
    return String(n).replace(" ") + " so'm";
}

ichimliklar.forEach((i, k) => {
    const label = document.createElement("label");
    label.className = "variant";
    label.innerHTML = `
        <div><b>${i.nom}</b><small>+${narxFormat(i.narx)}</small></div>
        <input type="radio" name="ichimlik" value="${i.narx}" ${k === 0 ? "checked" : ""}>
    `;
    label.querySelector("input").onchange = hisobla;
    variantlar.appendChild(label);
});

function hisobla() {
    const qosh = Number(document.querySelector('input[name="ichimlik"]:checked').value);
    qoshishBtn.textContent = "Savatga " + narxFormat(asosiyNarx + qosh);
}

document.querySelectorAll(".btn_savat").forEach(btn => {
    btn.onclick = () => {
        asosiyNarx = Number(btn.dataset.narx);
        document.getElementById("oynaRasm").src = btn.dataset.rasm;
        document.getElementById("oynaNom").textContent = btn.dataset.nom;
        document.getElementById("oynaTavsif").textContent = btn.dataset.tavsif;
        document.querySelector('input[name="ichimlik"]').checked = true;
        hisobla();
        oyna.classList.add("ochiq");
    };
});

document.getElementById("yopishBtn").onclick = () => oyna.classList.remove("ochiq");
oyna.onclick = e => { if (e.target === oyna) oyna.classList.remove("ochiq"); };

qoshishBtn.onclick = () => {
    soni++;
    savatBtn.textContent = "Savat (" + soni + ")";
    oyna.classList.remove("ochiq");
};
const daftarMateri = JSON.parse(document.getElementById("dataMateri").textContent || "{}");
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let materiAktif = null;

function bukaMateri(id) {
    const materi = daftarMateri[id];
    if (!materi) return;

    materiAktif = id;
    document.getElementById("detailKategori").textContent = materi.kategori || "Materi Edukasi";
    document.getElementById("detailJudul").textContent = materi.judul;
    document.getElementById("detailIsi").innerHTML = materi.isi || "";
    document.getElementById("materiModal").classList.add("show");
}

function tutupMateri() {
    document.getElementById("materiModal").classList.remove("show");
    materiAktif = null;
}

// "Selesai Membaca" -> simpan ke tabel progres_materi
async function selesaiMateri() {
    const id = materiAktif;
    if (id === null) return tutupMateri();

    try {
        const response = await fetch("api/materi_selesai.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
            body: JSON.stringify({ id_materi: id })
        });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.pesan || "Gagal menyimpan progres materi.");

        daftarMateri[id].selesai = true;
        const kartu = document.querySelector(`.materi-card[data-materi="${id}"] .materi-content`);
        if (kartu && !kartu.querySelector(".materi-done-badge")) {
            const badge = document.createElement("span");
            badge.className = "materi-done-badge";
            badge.textContent = "✓ Sudah dibaca";
            kartu.querySelector(".materi-category").after(badge);
        }
    } catch (error) {
        alert(error.message);
    }
    tutupMateri();
}

document.getElementById("materiModal").addEventListener("click", function (event) {
    if (event.target === this) tutupMateri();
});

document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") tutupMateri();
});

const checks = document.querySelectorAll(".security-check");
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function updateProgress() {
    const total = checks.length;
    const selesai = document.querySelectorAll(".security-check:checked").length;
    const persen = total ? Math.round((selesai / total) * 100) : 0;

    document.getElementById("progressPercent").textContent = persen + "%";
    document.getElementById("completedCount").textContent = `${selesai} dari ${total} selesai`;
    document.getElementById("progressFill").style.width = persen + "%";

    let status = "Belum dimulai";
    if (persen === 100) status = "Semua selesai";
    else if (persen >= 75) status = "Hampir selesai";
    else if (persen >= 25) status = "Sedang berjalan";
    document.getElementById("progressStatus").textContent = status;
}

// Kirim seluruh status centang ke server (tabel progres_checklist)
async function simpanChecklist() {
    const ids = [];
    checks.forEach(check => {
        if (check.checked) ids.push(Number(check.dataset.id));
    });

    const response = await fetch("api/checklist_simpan.php", {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
        body: JSON.stringify({ ids })
    });
    const data = await response.json();
    if (!response.ok || !data.ok) {
        throw new Error(data.pesan || "Gagal menyimpan checklist.");
    }
    return data;
}

async function selesaiChecklist() {
    try {
        const data = await simpanChecklist();
        updateProgress();
        alert(`Progres berhasil disimpan!\n\n${data.selesai} dari ${data.total} checklist telah selesai.`);
    } catch (error) {
        alert(error.message);
    }
}

checks.forEach(check => {
    check.addEventListener("change", async () => {
        updateProgress();
        try {
            await simpanChecklist();
        } catch (error) {
            alert(error.message);
        }
    });
});

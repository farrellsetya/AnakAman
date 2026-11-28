const daftarSoal = JSON.parse(document.getElementById("dataSoal").textContent || "[]");
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

let nomorSoal = 0;
let jumlahBenar = 0;
let jawabanPengguna = {};   // { id_soal: "A" | "B" | "C" | "D" }
let sudahMenjawab = false;

function mulaiKuis() {
    nomorSoal = 0;
    jumlahBenar = 0;
    jawabanPengguna = {};

    document.getElementById("kuisIntro").style.display = "none";
    document.getElementById("quizResult").style.display = "none";
    document.getElementById("quizBox").style.display = "block";

    tampilkanSoal();
}

function tampilkanSoal() {
    const soal = daftarSoal[nomorSoal];
    sudahMenjawab = false;

    document.getElementById("questionNumber").textContent =
        `Pertanyaan ${nomorSoal + 1} dari ${daftarSoal.length}`;
    document.getElementById("questionCategory").textContent = soal.kategori;
    document.getElementById("questionText").textContent = soal.pertanyaan;
    document.getElementById("quizProgressFill").style.width =
        `${((nomorSoal + 1) / daftarSoal.length) * 100}%`;

    const pilihanContainer = document.getElementById("answerOptions");
    pilihanContainer.innerHTML = "";

    soal.opsi.forEach(opsi => {
        const button = document.createElement("button");
        button.type = "button";
        button.className = "answer-option";
        button.dataset.huruf = opsi.huruf;
        button.textContent = `${opsi.huruf}. ${opsi.teks}`;
        button.onclick = () => pilihJawaban(opsi.huruf);
        pilihanContainer.appendChild(button);
    });

    const feedback = document.getElementById("quizFeedback");
    feedback.className = "quiz-feedback";
    feedback.textContent = "";

    const nextButton = document.getElementById("nextButton");
    nextButton.disabled = true;
    nextButton.textContent =
        nomorSoal === daftarSoal.length - 1 ? "Lihat Hasil →" : "Jawaban Selanjutnya →";
}

function pilihJawaban(huruf) {
    if (sudahMenjawab) return;
    sudahMenjawab = true;

    const soal = daftarSoal[nomorSoal];
    const benar = huruf === soal.benar;

    jawabanPengguna[soal.id] = huruf;
    if (benar) jumlahBenar++;

    document.querySelectorAll(".answer-option").forEach(option => {
        option.disabled = true;
        if (option.dataset.huruf === soal.benar) option.classList.add("correct");
        if (option.dataset.huruf === huruf && !benar) option.classList.add("wrong");
    });

    const feedback = document.getElementById("quizFeedback");
    feedback.className = `quiz-feedback show ${benar ? "success" : "error"}`;
    feedback.innerHTML = "";

    const judul = document.createElement("strong");
    judul.textContent = benar ? "✓ Jawaban Benar!" : "✕ Jawaban Kurang Tepat";
    feedback.appendChild(judul);

    if (soal.pembahasan) {
        const p = document.createElement("p");
        p.textContent = soal.pembahasan;
        feedback.appendChild(p);
    }

    document.getElementById("nextButton").disabled = false;
}

function lanjutPertanyaan() {
    if (!sudahMenjawab) return;

    nomorSoal++;
    if (nomorSoal < daftarSoal.length) {
        tampilkanSoal();
    } else {
        tampilkanHasil();
    }
}

async function tampilkanHasil() {
    const total = daftarSoal.length;
    let benar = jumlahBenar;
    let skor = Math.round((benar / total) * 100);

    // Simpan ke database; server menghitung ulang skor dari kunci jawaban di tabel soal_kuis.
    try {
        const response = await fetch("api/kuis_simpan.php", {
            method: "POST",
            headers: { "Content-Type": "application/json", "X-CSRF-Token": csrfToken },
            body: JSON.stringify({ jawaban: jawabanPengguna })
        });
        const data = await response.json();
        if (!response.ok || !data.ok) throw new Error(data.pesan || "Gagal menyimpan hasil kuis.");
        benar = data.benar;
        skor = data.skor;
    } catch (error) {
        alert(error.message + "\nHasil tetap ditampilkan, tetapi belum tersimpan.");
    }

    const salah = total - benar;

    document.getElementById("quizBox").style.display = "none";
    document.getElementById("quizResult").style.display = "block";

    document.getElementById("resultScore").textContent = skor;
    document.getElementById("correctCount").textContent = benar;
    document.getElementById("wrongCount").textContent = salah;

    let pesan, rekomendasi;
    if (skor >= 80) {
        pesan = "Bagus! Pemahaman Anda tentang keamanan digital sudah baik.";
        rekomendasi = "Pertahankan kebiasaan baik Anda. Terus dampingi anak dan periksa pengaturan keamanan secara berkala.";
    } else if (skor >= 60) {
        pesan = "Cukup baik! Masih ada beberapa hal yang perlu dipelajari.";
        rekomendasi = "Pelajari kembali materi tentang privasi digital, penipuan online, dan pendampingan anak.";
    } else {
        pesan = "Anda masih perlu meningkatkan pemahaman keamanan digital.";
        rekomendasi = "Mulailah dengan membaca seluruh materi AnakAman dan praktikkan checklist keamanan bersama keluarga.";
    }

    document.getElementById("resultMessage").textContent = pesan;
    document.getElementById("recommendationText").textContent = rekomendasi;
}

function ulangiKuis() {
    mulaiKuis();
}

function kembaliIntro() {
    const yakin = confirm("Apakah Anda yakin ingin keluar dari kuis? Progres kuis saat ini tidak akan disimpan.");
    if (!yakin) return;

    document.getElementById("quizBox").style.display = "none";
    document.getElementById("kuisIntro").style.display = "block";
}

// Simulasi kasus
function jawabSimulasi(button, benar) {
    const buttons = document.querySelectorAll(".simulation-options button");
    const feedback = document.getElementById("simulationFeedback");

    if (feedback.classList.contains("show")) return;

    buttons.forEach(item => { item.disabled = true; });
    button.classList.add(benar ? "correct" : "wrong");

    feedback.className = `simulation-feedback show ${benar ? "success" : "error"}`;
    feedback.innerHTML = benar
        ? "<strong>✓ Tepat sekali!</strong><p>Kode OTP merupakan informasi rahasia. Jangan pernah membagikannya kepada orang lain. Blokir akun mencurigakan dan laporkan jika diperlukan.</p>"
        : "<strong>✕ Jawaban belum tepat.</strong><p>Jangan pernah memberikan kode OTP kepada orang lain. Tolak tawaran tersebut dan blokir akun yang mencurigakan.</p>";
}


if (window.AnakAman && !AnakAman.requireLogin()) {
    // Pengguna harus masuk sebelum mengisi penilaian.
}

const assessmentForm = document.getElementById("assessmentForm");
const assessmentResult = document.getElementById("assessmentResult");

assessmentForm.addEventListener("submit", function (event) {
    event.preventDefault();

    let totalSkor = 0;
    const jumlahPertanyaan = 10;

    for (let i = 1; i <= jumlahPertanyaan; i++) {
        const jawaban = document.querySelector(`input[name="q${i}"]:checked`);

        if (!jawaban) {
            alert(`Pertanyaan nomor ${i} belum dijawab.`);
            document.querySelector(`[name="q${i}"]`).closest(".assessment-question")
                .scrollIntoView({ behavior: "smooth", block: "center" });
            return;
        }

        totalSkor += Number(jawaban.value);
    }

    const skor = totalSkor;
    let kategori = "";
    let deskripsi = "";
    let rekomendasi = [];

    if (skor >= 80) {
        kategori = "Baik";
        deskripsi = "Keluarga sudah menerapkan banyak langkah keamanan digital. Pertahankan kebiasaan baik ini dan lakukan pemeriksaan secara berkala.";
        rekomendasi = [
            "Pertahankan pengawasan terhadap aktivitas digital anak.",
            "Periksa kembali pengaturan privasi dan keamanan akun secara berkala.",
            "Terus ajak anak berdiskusi tentang pengalaman mereka di internet."
        ];
    } else if (skor >= 60) {
        kategori = "Cukup";
        deskripsi = "Keamanan digital keluarga sudah mulai diterapkan, tetapi masih ada beberapa hal yang perlu ditingkatkan.";
        rekomendasi = [
            "Terapkan batas waktu penggunaan perangkat secara konsisten.",
            "Periksa pengaturan privasi akun dan aplikasi anak.",
            "Berikan pemahaman tentang penipuan digital, OTP, dan data pribadi."
        ];
    } else if (skor >= 40) {
        kategori = "Perlu Ditingkatkan";
        deskripsi = "Masih terdapat beberapa aspek keamanan digital yang perlu diperhatikan agar anak lebih terlindungi saat menggunakan internet.";
        rekomendasi = [
            "Aktifkan kunci layar dan fitur kontrol orang tua pada perangkat anak.",
            "Mulai dampingi aktivitas anak saat bermain game dan mengakses media sosial.",
            "Ajarkan anak untuk tidak membagikan data pribadi, kata sandi, atau kode OTP."
        ];
    } else {
        kategori = "Perlu Perhatian Khusus";
        deskripsi = "Perlindungan aktivitas digital anak masih perlu mendapat perhatian. Mulailah dari langkah-langkah keamanan dasar.";
        rekomendasi = [
            "Atur kunci layar dan aktifkan fitur kontrol orang tua.",
            "Dampingi anak saat menggunakan internet dan mengenali aplikasi yang digunakan.",
            "Jelaskan bahaya membagikan data pribadi, kata sandi, dan kode OTP.",
            "Bangun komunikasi agar anak berani bercerita ketika mengalami masalah di internet."
        ];
    }

    document.getElementById("assessmentScore").textContent = skor;
    document.getElementById("assessmentCategory").textContent = kategori;
    document.getElementById("assessmentDescription").textContent = deskripsi;

    const listRekomendasi = document.getElementById("assessmentRecommendations");
    listRekomendasi.innerHTML = "";

    rekomendasi.forEach(function (item) {
        const li = document.createElement("li");
        li.textContent = item;
        listRekomendasi.appendChild(li);
    });

    const dataPenilaian = {
        skor: skor,
        kategori: kategori,
        rekomendasi: rekomendasi,
        tanggal: new Date().toISOString()
    };

    AnakAman.setUserData("penilaian", dataPenilaian);
    AnakAman.addActivity(
        "penilaian",
        `Menyelesaikan penilaian awal dengan skor ${skor}/100`
    );

    assessmentForm.hidden = true;
    assessmentResult.hidden = false;
    assessmentResult.scrollIntoView({ behavior: "smooth" });
});

function ulangPenilaian() {
    assessmentForm.reset();
    assessmentForm.hidden = false;
    assessmentResult.hidden = true;
    window.scrollTo({ top: 0, behavior: "smooth" });
}

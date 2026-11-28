if (!AnakAman.requireLogin()) {
  throw new Error("Halaman profil membutuhkan sesi login.");
}

const profileMessage = document.getElementById("profileMessage");
const profileForm = document.getElementById("profileForm");
const passwordForm = document.getElementById("passwordForm");
const logoutButton = document.getElementById("logoutButton");
const session = AnakAman.getSession();

function showProfileMessage(message, type) {
  profileMessage.textContent = message;
  profileMessage.className = `profile-message ${type}`;
  profileMessage.hidden = false;
}

function readUsers() {
  try {
    const rawUsers = localStorage.getItem("anakaman_users");
    if (!rawUsers) {
      showProfileMessage("Data akun tidak ditemukan di penyimpanan perangkat.", "error");
      return null;
    }

    const users = JSON.parse(rawUsers);
    if (!Array.isArray(users)) {
      throw new Error("Format data akun tidak valid.");
    }
    return users;
  } catch (error) {
    showProfileMessage("Data akun tidak dapat dibaca. Silakan coba masuk kembali.", "error");
    return null;
  }
}

let users = readUsers();
let userIndex = users
  ? users.findIndex(user => user && String(user.id) === String(session.id))
  : -1;
let currentUser = userIndex >= 0 ? users[userIndex] : null;

function setFormsDisabled(disabled) {
  profileForm.querySelectorAll("input, button").forEach(element => {
    element.disabled = disabled;
  });
  passwordForm.querySelectorAll("input, button").forEach(element => {
    element.disabled = disabled;
  });
}

function formatDate(value) {
  if (!value) return "";
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return "";
  return date.toLocaleDateString("id-ID", {
    day: "numeric",
    month: "long",
    year: "numeric"
  });
}

function getJoinDate(user) {
  const savedDate = user.createdAt || user.tanggalDaftar || user.joinedAt;
  if (savedDate) return formatDate(savedDate) || "Belum tersedia";

  const idTimestamp = Number(user.id);
  if (Number.isFinite(idTimestamp) && idTimestamp >= 946684800000 && idTimestamp <= Date.now()) {
    return formatDate(idTimestamp) || "Belum tersedia";
  }

  return "Belum tersedia";
}

function displayUserProfile() {
  if (!currentUser) {
    showProfileMessage("Informasi akun tidak ditemukan. Silakan masuk kembali.", "error");
    setFormsDisabled(true);
    return;
  }

  const nama = typeof currentUser.nama === "string" ? currentUser.nama : "";
  const email = typeof currentUser.email === "string" ? currentUser.email : "";
  const role = currentUser.role === "parent"
    ? "Orang Tua"
    : (currentUser.role || "Belum tersedia");

  document.getElementById("profileName").textContent = nama || "Belum tersedia";
  document.getElementById("profileEmail").textContent = email || "Belum tersedia";
  document.getElementById("profileRole").textContent = `Status akun: ${role}`;
  document.getElementById("profileJoined").textContent =
    `Bergabung: ${getJoinDate(currentUser)}`;
  document.getElementById("profileAvatar").textContent =
    nama.trim() ? nama.trim().charAt(0).toUpperCase() : "?";
  document.getElementById("profileNameInput").value = nama;
  document.getElementById("profileEmailInput").value = email;
}

function displayActivitySummary() {
  const assessment = AnakAman.getUserData("penilaian");
  const checklist = AnakAman.getUserData("checklist");
  const quiz = AnakAman.getUserData("kuis");
  const hasAssessment = assessment && typeof assessment.skor === "number";
  const completedChecklist = Array.isArray(checklist) ? checklist.length : 0;
  const hasChecklist = completedChecklist > 0;
  const hasQuiz = quiz && typeof quiz.skor === "number";
  const totalChecklist = 12;

  if (hasAssessment) {
    document.getElementById("profileAssessmentScore").textContent =
      `${assessment.skor}/100`;
    document.getElementById("profileAssessmentCategory").textContent =
      assessment.kategori || "";
  }

  if (hasChecklist) {
    const percentage = Math.min(
      100,
      Math.round((completedChecklist / totalChecklist) * 100)
    );
    document.getElementById("profileChecklistProgress").textContent =
      `${percentage}%`;
    document.getElementById("profileChecklistCount").textContent =
      `${completedChecklist} dari ${totalChecklist} langkah selesai`;
  }

  if (hasQuiz) {
    document.getElementById("profileQuizScore").textContent =
      `${quiz.skor}/100`;
    document.getElementById("profileQuizDate").textContent =
      formatDate(quiz.tanggal) || "";
  }

  document.getElementById("profileActivityEmpty").hidden =
    Boolean(hasAssessment || hasChecklist || hasQuiz);
}

function saveUsers() {
  try {
    localStorage.setItem("anakaman_users", JSON.stringify(users));
    const updatedSession = {
      id: currentUser.id,
      nama: currentUser.nama,
      email: currentUser.email,
      role: currentUser.role
    };
    localStorage.setItem("anakaman_session", JSON.stringify(updatedSession));
    return true;
  } catch (error) {
    showProfileMessage("Perubahan tidak dapat disimpan di perangkat ini.", "error");
    return false;
  }
}

profileForm.addEventListener("submit", function (event) {
  event.preventDefault();
  if (!currentUser) return;

  const nama = document.getElementById("profileNameInput").value.trim();
  const email = document.getElementById("profileEmailInput").value.trim().toLowerCase();

  if (!nama || !email) {
    showProfileMessage("Nama dan email wajib diisi.", "error");
    return;
  }

  const emailUsed = users.some((user, index) =>
    index !== userIndex && String(user.email).toLowerCase() === email
  );
  if (emailUsed) {
    showProfileMessage("Email tersebut sudah digunakan akun lain.", "error");
    return;
  }

  currentUser.nama = nama;
  currentUser.email = email;
  if (!saveUsers()) return;

  displayUserProfile();
  showProfileMessage("Profil berhasil diperbarui.", "success");
});

passwordForm.addEventListener("submit", function (event) {
  event.preventDefault();
  if (!currentUser) return;

  const currentPassword = document.getElementById("currentPassword").value;
  const newPassword = document.getElementById("newPassword").value;
  const confirmPassword = document.getElementById("confirmPassword").value;

  if (currentPassword !== currentUser.password) {
    showProfileMessage("Password saat ini tidak sesuai.", "error");
    return;
  }
  if (newPassword.length < 8) {
    showProfileMessage("Password baru minimal 8 karakter.", "error");
    return;
  }
  if (newPassword !== confirmPassword) {
    showProfileMessage("Konfirmasi password baru tidak sesuai.", "error");
    return;
  }

  currentUser.password = newPassword;
  if (!saveUsers()) return;

  passwordForm.reset();
  showProfileMessage("Password berhasil diubah.", "success");
});

logoutButton.addEventListener("click", function () {
  try {
    localStorage.removeItem("anakaman_session");
    window.location.replace("index.html");
  } catch (error) {
    showProfileMessage("Sesi tidak dapat dihapus. Silakan coba lagi.", "error");
  }
});

displayUserProfile();
displayActivitySummary();

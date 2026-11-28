console.log("AnakAman berhasil dijalankan!");
window.AnakAman = (function () {
  const SESSION_KEY = "anakaman_session";

  function safeParse(value, fallback) {
    try {
      return value ? JSON.parse(value) : fallback;
    } catch (error) {
      return fallback;
    }
  }

  function getSession() {
    return safeParse(localStorage.getItem(SESSION_KEY), null);
  }

  function getBucketName(dataName) {
    return "anakaman_" + dataName + "_per_user";
  }

  function getUserData(dataName) {
    const session = getSession();
    if (!session) return null;

    const bucket = safeParse(
      localStorage.getItem(getBucketName(dataName)),
      {}
    );
    return bucket[String(session.id)] || null;
  }

  function setUserData(dataName, value) {
    const session = getSession();
    if (!session) return false;

    const bucketName = getBucketName(dataName);
    const bucket = safeParse(localStorage.getItem(bucketName), {});
    bucket[String(session.id)] = value;
    localStorage.setItem(bucketName, JSON.stringify(bucket));
    return true;
  }

  function migrateLegacyData(userId) {
    if (!getSession()) return;

    [
      ["penilaian", "anakaman_penilaian"],
      ["checklist", "anakaman_checklist"],
      ["kuis", "anakaman_kuis"],
      ["aktivitas", "anakaman_aktivitas"]
    ].forEach(function (entry) {
      const dataName = entry[0];
      const legacyKey = entry[1];
      const bucket = safeParse(
        localStorage.getItem(getBucketName(dataName)),
        {}
      );

      if (!bucket[String(userId)]) {
        const legacy = safeParse(localStorage.getItem(legacyKey), null);
        if (legacy !== null) bucket[String(userId)] = legacy;
      }

      localStorage.setItem(getBucketName(dataName), JSON.stringify(bucket));
      localStorage.removeItem(legacyKey);
    });
  }

  function requireLogin() {
    const session = getSession();
    if (!session) {
      window.location.replace("login.html");
      return false;
    }
    return true;
  }

  function requireAssessment() {
    if (!requireLogin()) return false;
    if (!getUserData("penilaian")) {
      window.location.replace("penilaian.html");
      return false;
    }
    return true;
  }

  function addActivity(type, detail) {
    const session = getSession();
    if (!session) return;

    const aktivitas = getUserData("aktivitas") || [];
    aktivitas.unshift({
      type: type,
      detail: detail,
      tanggal: new Date().toISOString()
    });
    setUserData("aktivitas", aktivitas.slice(0, 20));
  }

  function setupSessionNavigation() {
    if (!getSession()) return;

    document.querySelectorAll('a[href="login.html"]').forEach(function (link) {
      link.textContent = "Dashboard";
      link.href = "dashboard.html";
    });
  }

  function guardMaterialsPage() {
    const currentPage = window.location.pathname.split("/").pop().toLowerCase();
    if (currentPage === "materi.html") {
      requireAssessment();
    }
  }

  setupSessionNavigation();
  guardMaterialsPage();

  return {
    getSession: getSession,
    getUserData: getUserData,
    setUserData: setUserData,
    migrateLegacyData: migrateLegacyData,
    requireLogin: requireLogin,
    requireAssessment: requireAssessment,
    addActivity: addActivity
  };
})();

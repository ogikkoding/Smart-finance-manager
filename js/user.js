document.addEventListener("DOMContentLoaded", function () {
  // =====================================
  // DARK MODE
  // =====================================

  const darkModeToggle = document.getElementById("darkModeToggle");
  const darkModeIcon = document.getElementById("darkModeIcon");
  const body = document.body;

  // Memuat preferensi Dark Mode
  const darkModeAktif = localStorage.getItem("darkMode") === "true";

  if (darkModeAktif) {
    body.classList.add("dark-mode");
  }

  // Mengatur ikon berdasarkan tema
  function updateDarkModeIcon() {
    if (!darkModeIcon) return;

    if (body.classList.contains("dark-mode")) {
      darkModeIcon.classList.remove("fa-moon");
      darkModeIcon.classList.add("fa-sun");

      if (darkModeToggle) {
        darkModeToggle.title = "Aktifkan Light Mode";
      }
    } else {
      darkModeIcon.classList.remove("fa-sun");
      darkModeIcon.classList.add("fa-moon");

      if (darkModeToggle) {
        darkModeToggle.title = "Aktifkan Dark Mode";
      }
    }
  }

  updateDarkModeIcon();

  // Klik tombol Dark Mode
  if (darkModeToggle) {
    darkModeToggle.addEventListener("click", function () {
      body.classList.toggle("dark-mode");

      const aktif = body.classList.contains("dark-mode");

      localStorage.setItem("darkMode", aktif);

      updateDarkModeIcon();
    });
  }

  // =====================================
  // FORMAT RUPIAH OTOMATIS
  // =====================================

  const semuaInputRupiah = document.querySelectorAll(".format-rupiah");

  semuaInputRupiah.forEach(function (input) {
    input.addEventListener("input", function () {
      let angka = this.value.replace(/\D/g, "");

      this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
  });
});

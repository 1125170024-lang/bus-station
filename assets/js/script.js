// Dark Mode Toggle
function toggleDarkMode() {
  const body = document.body;
  body.classList.toggle("dark-mode");
  const isDark = body.classList.contains("dark-mode");
  localStorage.setItem("darkMode", isDark ? "1" : "0");
  // Sync to server via hidden form or fetch
  fetch(window.location.pathname, {
    method: "POST",
    headers: { "Content-Type": "application/x-www-form-urlencoded" },
    body: "toggle_dark=1&dark=" + (isDark ? "1" : "0"),
  }).catch(() => {});
}

// Init dark mode from localStorage
(function () {
  const saved = localStorage.getItem("darkMode");
  if (saved === "1") {
    document.body.classList.add("dark-mode");
  }
  // Also check PHP session
  const phpDark = document.body.dataset.dark;
  if (phpDark === "1") {
    document.body.classList.add("dark-mode");
    localStorage.setItem("darkMode", "1");
  } else if (phpDark === "0") {
    document.body.classList.remove("dark-mode");
    localStorage.setItem("darkMode", "0");
  }
})();

// Scroll animations
const observerOptions = { threshold: 0.1, rootMargin: "0px 0px -50px 0px" };
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("fade-in-up");
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll(".animate-on-scroll").forEach((el) => {
  el.style.opacity = "0";
  observer.observe(el);
});

// Seat selection
function selectSeat(el, seatId, seatLabel) {
  if (el.classList.contains("terisi")) return;

  // Deselect all
  document.querySelectorAll(".seat.selected").forEach((s) => s.classList.remove("selected"));

  // Select this
  el.classList.add("selected");
  document.getElementById("selected_seat_id").value = seatId;
  document.getElementById("selected_seat_label").value = seatLabel;
  document.getElementById("seat_display").textContent = "Kursi " + seatLabel;
}

// Swap cities
function swapCities() {
  const asal = document.getElementById("kota_asal");
  const tujuan = document.getElementById("kota_tujuan");
  if (asal && tujuan) {
    const temp = asal.value;
    asal.value = tujuan.value;
    tujuan.value = temp;
  }
}

// Confirm delete
function confirmDelete(url) {
  if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
    window.location.href = url;
  }
}

// Copy booking code
function copyBooking(code) {
  navigator.clipboard.writeText(code).then(() => {
    const btn = event.target;
    const orig = btn.textContent;
    btn.textContent = "Tersalin!";
    setTimeout(() => (btn.textContent = orig), 1500);
  });
}

// Print ticket
function printTicket() {
  window.print();
}

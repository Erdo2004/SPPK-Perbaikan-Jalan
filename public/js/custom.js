// Highlight menu aktif di sidebar
document.addEventListener("DOMContentLoaded", function () {
    let navLinks = document.querySelectorAll("nav .nav-link");

    navLinks.forEach(link => {
        link.addEventListener("click", function () {
            navLinks.forEach(l => l.classList.remove("active"));
            this.classList.add("active");
        });
    });
});

// Notifikasi contoh
document.addEventListener("DOMContentLoaded", function () {
    let bell = document.querySelector(".bi-bell");
    if (bell) {
        bell.addEventListener("click", () => {
            alert("📢 Kamu punya notifikasi baru!");
        });
    }
});

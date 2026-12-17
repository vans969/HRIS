// Sidebar dan navbar selalu terbuka
document.addEventListener("DOMContentLoaded", function () {
  const sidebar = document.querySelector("#sidebar");
  const navbar = document.querySelector(".navbar");

  if (sidebar) {
    sidebar.classList.add("expand");
  }

  if (navbar) {
    navbar.classList.add("expand");
  }
});

// Active state toggle (jika ingin klik menu ganti active)
// document.querySelectorAll(".sidebar-link").forEach(link => {
//     link.addEventListener("click", function(e) {
//         e.preventDefault();

//         document.querySelectorAll(".sidebar-link").forEach(el => el.classList.remove("active"));
//         this.classList.add("active");
//     });
// });

    // FITUR JS 1 < MODE GELAP DAN MODE TERANG>
(function () {
  const KUNCI = "bsg-tema"; 
  const root = document.documentElement;

  const style = document.createElement("style");
  style.textContent = `
    /* Tombol ganti tema */
    .js-theme-btn {
      position: fixed; right: 20px; bottom: 20px; z-index: 999;
      width: 46px; height: 46px; display: flex; align-items: center; justify-content: center;
      border: 1px solid #e3e9f2; border-radius: 50%;
      background: #fff; font-size: 20px; line-height: 1; cursor: pointer;
      box-shadow: 0 8px 20px rgba(20, 33, 61, 0.15);
      transition: transform .3s, background-color .3s, border-color .3s;
    }
    .js-theme-btn:hover { transform: translateY(-2px); }

    /* Transisi halus saat ganti tema */
    body, .navbar, .contact, .contact-form { transition: background-color .3s, color .3s; }

    /* ===== TEMA GELAP ===== */
    html.js-dark { color-scheme: dark; }
    html.js-dark body { background-color: #0b1220; color: #e6edf7; }

    /* Navbar */
    html.js-dark .navbar { background-color: #0f1a2e; border-bottom-color: #1e2b45; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.4); }
    html.js-dark .nav-brand,
    html.js-dark .mobile-menu { color: #f1f5fb; }
    html.js-dark .navbar-menu a { color: #d5deec; }
    html.js-dark .navbar-menu a:hover,
    html.js-dark .navbar-menu a.active { color: #5b9bff; }
    html.js-dark .navbar-menu a::after { background-color: #5b9bff; }

    /* Judul bagian */
    html.js-dark .section-label { color: #a78bfa; }
    html.js-dark .section-heading h2,
    html.js-dark .contact-info h2 { color: #f1f5fb; }
    html.js-dark .section-heading > p:last-child,
    html.js-dark .contact-description { color: #9fb0c8; }

    /* Card */
    html.js-dark .service-card { background-color: #111c30; border-color: #22304d; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.35); }
    html.js-dark .service-card:hover { box-shadow: 0 18px 35px rgba(0, 0, 0, 0.55); }
    html.js-dark .card-icon { background-color: #1a2a47; }
    html.js-dark .card-content h3 { color: #f1f5fb; }
    html.js-dark .card-content p { color: #9fb0c8; }
    html.js-dark .card-link { color: #5b9bff; }

    /* Kontak */
    html.js-dark .contact { background: linear-gradient(135deg, #0d1627, #0b1220); }
    html.js-dark .contact-item { color: #d5deec; }
    html.js-dark .contact-form { background-color: #111c30; box-shadow: 0 15px 40px rgba(0, 0, 0, 0.45); }
    html.js-dark .form-group label { color: #d5deec; }
    html.js-dark .form-group input,
    html.js-dark .form-group textarea { background-color: #0b1220; border-color: #2a3a58; color: #e6edf7; }
    html.js-dark .form-group input::placeholder,
    html.js-dark .form-group textarea::placeholder { color: #6f819e; }
    html.js-dark .form-group input:focus,
    html.js-dark .form-group textarea:focus { border-color: #5b9bff; box-shadow: 0 0 0 3px rgba(91, 155, 255, 0.18); }

    /* Tombol tema saat gelap */
    html.js-dark .js-theme-btn { background: #111c30; border-color: #2a3a58; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5); }
  `;
  document.head.appendChild(style);

  function bacaTema() {
    try {
      return localStorage.getItem(KUNCI);
    } catch (e) {
      return null;
    }
  }

  function simpanTema(nilai) {
    try {
      localStorage.setItem(KUNCI, nilai);
    } catch (e) {
    }
  }

  //AGAR TEMA TIDAK BERKEDIP SAAT PENNUKARAN TEMANYA
  if (bacaTema() === "dark") root.classList.add("js-dark");

//ICON TEMA
  function buatTombol() {
    const btn = document.createElement("button");
    btn.className = "js-theme-btn";
    document.body.appendChild(btn);

    function tampilkan() {
      const gelap = root.classList.contains("js-dark");
      btn.textContent = gelap ? "☀️" : "🌙"; // IKON TERANG DAN GELAP
      btn.setAttribute("aria-label", gelap ? "Ganti ke mode terang" : "Ganti ke mode gelap");
      btn.setAttribute("aria-pressed", String(gelap));
    }

    btn.addEventListener("click", () => {
      const gelap = root.classList.toggle("js-dark");
      simpanTema(gelap ? "dark" : "light");
      tampilkan();
    });

    tampilkan();
  }

  if (document.body) buatTombol();
  else document.addEventListener("DOMContentLoaded", buatTombol);
})();

 
//FITUR 2 JS, JIKA KITA GA MENGGERAKKAN KURSOR SELAMA 5 DETIK MAKA AKAN DI TANYA

document.addEventListener("DOMContentLoaded", () => {
  const BATAS_DIAM = 5000; //WAKTU MUNCUL 5000= 5 DETIK
  const PESAN = "Masih di sana? 👀";

  const style = document.createElement("style");
  style.textContent = `
    .js-toast {
      position: fixed; left: 50%; bottom: 30px; z-index: 2000;
      transform: translate(-50%, 20px); opacity: 0;
      padding: 12px 22px; border-radius: 8px;
      background: #14213d; color: #fff;
      font-size: 14px; font-weight: 600; max-width: 90%; text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
      transition: opacity .3s, transform .3s; pointer-events: none;
    }
    .js-toast.show { opacity: 1; transform: translate(-50%, 0); }
  `;
  document.head.appendChild(style);

  const toast = document.createElement("div");
  toast.className = "js-toast";
  toast.textContent = PESAN;
  document.body.appendChild(toast);

  let terakhirAktif = Date.now();
  let sudahMuncul = false;

  function aktif() {
    terakhirAktif = Date.now();
    sudahMuncul = false;
    toast.classList.remove("show");
  }

  ["mousemove", "mousedown", "keydown", "scroll", "touchstart", "click"].forEach((nama) =>
    window.addEventListener(nama, aktif, { passive: true })
  );

  document.addEventListener("visibilitychange", () => {
    if (!document.hidden) aktif();
  });

  setInterval(() => {
    if (document.hidden || sudahMuncul) return;

    if (Date.now() - terakhirAktif >= BATAS_DIAM) {
      toast.classList.add("show");
      sudahMuncul = true;
    }
  }, 1000);
});



//FITUR 3 JS <KONFIRMASI JIKA MAU BUKA LINK IG DAN TT>

const linkSosmed = document.querySelectorAll(".social-links a");

linkSosmed.forEach(function (link) {

  link.addEventListener("click", function (event) {

    const nama = link.getAttribute("aria-label");

    const lanjut = confirm("Kamu akan membuka " + nama + " Generation 06. Lanjut?");

    if (lanjut === false) {
      event.preventDefault();
    }
  });
});


//FITUR 4 JS, JIKA KITA PINDAH KE TAP LAIN MAKA DIA AKAN MINTA KITA KEMBALI KE TAP BSG
const judulAsli = document.title;
let timerJudul;

document.addEventListener("visibilitychange", () => {
  clearTimeout(timerJudul);

  if (document.hidden) {
    document.title = "Balik lagi ya 🥺";
  } else {
    document.title = "Yey, kamu balik! 🎉";
    timerJudul = setTimeout(() => (document.title = judulAsli), 2000);
  }
});
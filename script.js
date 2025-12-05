document.addEventListener("DOMContentLoaded", () => {
  // --- 1. VALIDASI KONTAK FORM ---
  const contactForm = document.getElementById("contact-form");
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      e.preventDefault();

      const name = this.querySelector('input[type="text"]').value.trim();
      const email = this.querySelector('input[type="email"]').value.trim();
      const message = this.querySelector("textarea").value.trim();

      if (!name || !email || !message) {
        alert("Semua kolom harus diisi!");
        return;
      }

      alert(`Pesan terkirim!
Nama: ${name}
Email: ${email}
Pesan Anda akan segera kami balas.`);

      this.reset();
    });
  }

  // --- 2. NAVIGATION ACTIVE STATE & SMOOTH SCROLL (INTERSECTION OBSERVER) ---
  const navLinks = document.querySelectorAll(".nav-link");
  const sections = document.querySelectorAll("main section");
  const header = document.querySelector(".main-header");
  const headerHeight = header ? header.offsetHeight : 80;

  const options = {
    root: null,
    rootMargin: `-${headerHeight}px 0px -50% 0px`,
    threshold: 0.5,
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const currentId = entry.target.id;
        navLinks.forEach((link) => {
          link.classList.remove("active");
          if (link.getAttribute("href").includes(currentId)) {
            link.classList.add("active");
          }
        });
      }
    });
  }, options);

  sections.forEach((section) => {
    observer.observe(section);
  });

  // --- 3. STICKY CTA LOGIC ---
  const stickyCta = document.getElementById("sticky-cta");
  const heroSection = document.getElementById("hero");

  if (stickyCta && heroSection) {
    const ctaObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          // Jika Hero Section tidak terlihat (isIntersecting = false), tampilkan CTA
          if (!entry.isIntersecting) {
            stickyCta.classList.add("show");
          } else {
            stickyCta.classList.remove("show");
          }
        });
      },
      {
        root: null,
        threshold: 0.5,
      }
    );

    ctaObserver.observe(heroSection);
  }

  // --- 4. ANIMASI FADE-IN ON SCROLL LOGIC ---
  const faders = document.querySelectorAll(".fade-in");

  const appearOptions = {
    threshold: 0.2, // Elemen muncul saat 20% bagiannya terlihat
    rootMargin: "0px 0px -50px 0px", // Sedikit margin bawah agar muncul lebih awal
  };

  const appearObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) {
        return;
      } else {
        entry.target.classList.add("appear");
        observer.unobserve(entry.target); // Hentikan observasi setelah muncul
      }
    });
  }, appearOptions);

  faders.forEach((fader) => {
    appearObserver.observe(fader);
  });
});

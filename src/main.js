import "./main.css";

/* ─────────────────────────────────────────────
   SCROLL-TRIGGERED FADE-UP
───────────────────────────────────────────── */

const fadeObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("is-visible");
        fadeObserver.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.1, rootMargin: "0px 0px -55px 0px" }
);

document.querySelectorAll(".fade-up").forEach((el) => fadeObserver.observe(el));


/* ─────────────────────────────────────────────
   NAV — transparent → solid on scroll
───────────────────────────────────────────── */

const nav = document.getElementById("main-nav");

const updateNav = () => {
  if (!nav) return;
  if (window.scrollY > 75) {
    nav.classList.add("nav-scrolled");
  } else {
    nav.classList.remove("nav-scrolled");
  }
};

window.addEventListener("scroll", updateNav, { passive: true });
updateNav();


/* ─────────────────────────────────────────────
   MOBILE MENU
───────────────────────────────────────────── */

const hamburger   = document.getElementById("hamburger");
const mobileMenu  = document.getElementById("mobile-menu");
const mobileClose = document.getElementById("mobile-close");

const openMenu = () => {
  if (!mobileMenu || !hamburger) return;
  mobileMenu.classList.add("is-open");
  mobileMenu.setAttribute("aria-hidden", "false");
  hamburger.setAttribute("aria-expanded", "true");
  document.body.classList.add("menu-open");
  mobileClose?.focus();
};

const closeMenu = () => {
  if (!mobileMenu || !hamburger) return;
  mobileMenu.classList.remove("is-open");
  mobileMenu.setAttribute("aria-hidden", "true");
  hamburger.setAttribute("aria-expanded", "false");
  document.body.classList.remove("menu-open");
  hamburger.focus();
};

hamburger?.addEventListener("click", openMenu);
mobileClose?.addEventListener("click", closeMenu);

// Close on any link click inside mobile menu
mobileMenu?.querySelectorAll("a").forEach((a) => {
  a.addEventListener("click", closeMenu);
});

// Close on Escape key
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && mobileMenu?.classList.contains("is-open")) {
    closeMenu();
  }
});

// Close on backdrop click (outside the nav content)
mobileMenu?.addEventListener("click", (e) => {
  if (e.target === mobileMenu) closeMenu();
});


/* ─────────────────────────────────────────────
   SMOOTH SCROLL — anchors with offset for nav
───────────────────────────────────────────── */

document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    const href = this.getAttribute("href");
    if (!href || href === "#") return;
    const target = document.querySelector(href);
    if (!target) return;
    e.preventDefault();
    const navHeight = nav ? nav.offsetHeight : 0;
    const top = target.getBoundingClientRect().top + window.scrollY - navHeight;
    window.scrollTo({ top, behavior: "smooth" });
  });
});


/* ─────────────────────────────────────────────
   HERO KANJI — subtle parallax on scroll
───────────────────────────────────────────── */

const heroKanji = document.querySelector(".hero-kanji");

if (heroKanji) {
  window.addEventListener(
    "scroll",
    () => {
      const y = window.scrollY;
      if (y < window.innerHeight * 1.5) {
        heroKanji.style.transform = `translateY(${y * 0.16}px)`;
      }
    },
    { passive: true }
  );
}

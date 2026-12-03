// Animasi katalog publik: muncul saat scroll, kartu miring 3D, hero 3D, tombol jeda.
// Gaya ada di css/motion.css. Tanpa library; "kurangi gerak" dan browser lama melihat halaman statis.
(() => {
  "use strict";
  if (matchMedia("(prefers-reduced-motion: reduce)").matches || !("IntersectionObserver" in window)) return;

  const REVEAL = ".section-heading, .page-banner .container, .category-card, .plant-card, .guide-intro, .guide-card, .callout, .about-symbol, .about-layout > div:last-child, .about-note";
  const TILT = ".plant-card, .category-card, .guide-card";
  const main = document.querySelector("main");
  const hero = document.querySelector(".hero");
  const art = document.querySelector(".hero-art");
  let paused = false;

  // ---- Muncul saat scroll ----
  // Wadah yang isinya sudah pernah muncul (grid katalog saat mencari/mengurutkan) langsung tampil tanpa animasi.
  const seen = new WeakSet();
  const io = new IntersectionObserver(entries => {
    let i = 0;
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      const el = entry.target;
      el.style.setProperty("--i", Math.min(i++, 6)); // jeda antar kartu 30 ms, maksimal 6
      el.classList.add("is-visible");
      seen.add(el.parentElement);
      io.unobserve(el);
    }
  }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });

  const collect = node => {
    if (node.nodeType !== 1) return;
    const found = node.matches(REVEAL) ? [node] : [];
    found.push(...node.querySelectorAll(REVEAL));
    for (const el of found) seen.has(el.parentElement) ? el.classList.add("shown") : io.observe(el);
  };
  collect(main);
  // app.js mengisi grid lewat innerHTML setelah data dimuat, jadi elemen baru ikut dipantau.
  new MutationObserver(list => list.forEach(m => m.addedNodes.forEach(collect))).observe(main, { childList: true, subtree: true });
  document.documentElement.classList.add("js-ready");

  // ---- Miring 3D mengikuti kursor (mouse saja; layar sentuh tidak punya hover) ----
  const tilt = (target, ref, e, max) => {
    const r = ref.getBoundingClientRect();
    target.style.setProperty("--rx", (((e.clientX - r.left) / r.width - 0.5) * max).toFixed(2));
    target.style.setProperty("--ry", ((-((e.clientY - r.top) / r.height - 0.5)) * max).toFixed(2));
  };
  const clear = el => { el.style.removeProperty("--rx"); el.style.removeProperty("--ry"); };

  document.addEventListener("pointermove", e => {
    if (paused || e.pointerType !== "mouse") return;
    const card = e.target.closest(TILT);
    if (card) tilt(card, card, e, 10);
    if (art && hero.contains(e.target)) tilt(art, hero, e, 14);
  });
  document.addEventListener("pointerout", e => {
    const card = e.target.closest(TILT);
    if (card && !card.contains(e.relatedTarget)) clear(card);
    if (art && hero.contains(e.target) && !hero.contains(e.relatedTarget)) clear(art);
  });

  // ---- Hero miring ke belakang saat di-scroll ----
  let queued = false;
  addEventListener("scroll", () => {
    if (queued || !art) return;
    queued = true;
    requestAnimationFrame(() => {
      queued = false;
      const h = hero.offsetHeight; // 0 saat halaman lain sedang tampil
      if (h) art.style.setProperty("--sc", Math.min(Math.max(scrollY / h, 0), 1).toFixed(3));
    });
  }, { passive: true });

  // ---- Jeda animasi ----
  const btn = document.getElementById("motionToggle");
  if (btn) btn.addEventListener("click", () => {
    paused = !paused;
    document.documentElement.classList.toggle("motion-paused", paused);
    btn.setAttribute("aria-pressed", String(paused));
    btn.textContent = paused ? "Putar animasi" : "Jeda animasi";
    if (paused && art) clear(art);
  });
})();

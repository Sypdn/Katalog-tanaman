const pageIds = ["beranda", "katalog", "detail", "panduan", "tentang"];
let plants = [];
let activeCategory = "Semua";
let activeRelation = "semua";
let categories = [
  { name: "Semua", icon: "🌿", description: "Seluruh koleksi" },
  { name: "Sayuran", icon: "🥬", description: "Tanaman pangan" },
  { name: "Buah", icon: "🍊", description: "Tanaman buah" },
  { name: "Tanaman hias", icon: "🌺", description: "Penghias pekarangan" },
  { name: "Tanaman obat", icon: "🌱", description: "Tanaman herbal" }
];
const $ = (selector) => document.querySelector(selector);
const escapeHTML = (value) => String(value ?? "").replace(/[&<>"']/g, ch => ({
  "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#039;"
}[ch]));

function relationLabel(plant) {
  return plant.relation === "aku-hati" ? "Koleksi Aku Hati" : "Referensi relevan";
}
function plantCard(plant) {
  const visual = plant.image
    ? `<img src="uploads/tanaman/${encodeURIComponent(plant.image)}" alt="${escapeHTML(plant.name)}" loading="lazy">`
    : escapeHTML(plant.icon || "🌱");
  return `<article class="plant-card">
    <div class="plant-visual" role="img" aria-label="Ilustrasi ${escapeHTML(plant.name)}">${visual}</div>
    <div class="plant-info">
      <span class="plant-tag">${escapeHTML(plant.category)}</span>
      <span class="relation-tag ${plant.relation === "aku-hati" ? "relation-primary" : "relation-reference"}">${relationLabel(plant)}</span>
      <h3>${escapeHTML(plant.name)}</h3>
      <p>${escapeHTML(plant.short || "Informasi tanaman dapat dilihat pada halaman detail.")}</p>
      <a class="card-link" href="#detail/${Number(plant.id)}">Lihat informasi →</a>
    </div>
  </article>`;
}
function renderHome() {
  $("#homeCategories").innerHTML = categories.filter(c => c.name !== "Semua")
    .map(c => `<button class="category-card" data-home-category="${escapeHTML(c.name)}">
      <span class="category-icon">${c.icon}</span><strong>${escapeHTML(c.name)}</strong><small>${escapeHTML(c.description)}</small>
    </button>`).join("");
  const priorityPlants = plants.filter(p => p.relation === "aku-hati");
  const featured = (priorityPlants.length ? priorityPlants : plants.filter(p => p.relation === "referensi")).slice(0, 4);
  $("#featuredPlants").innerHTML = featured.length ? featured.map(plantCard).join("") :
    '<p class="notice">Koleksi tanaman akan ditampilkan setelah data ditambahkan oleh pengurus Aku Hati.</p>';
  document.querySelectorAll("[data-home-category]").forEach(button => {
    button.addEventListener("click", () => {
      activeCategory = button.dataset.homeCategory;
      location.hash = "katalog";
      renderCatalog();
    });
  });
}
function renderRelationFilters() {
  const options = [
    { value: "semua", label: "Semua koleksi" },
    { value: "aku-hati", label: "Tanaman Aku Hati" },
    { value: "referensi", label: "Referensi relevan" }
  ];
  $("#relationButtons").innerHTML = options.map(o =>
    `<button class="filter-btn ${activeRelation === o.value ? "active" : ""}" data-relation="${o.value}">${o.label}</button>`
  ).join("");
  document.querySelectorAll("[data-relation]").forEach(button => button.addEventListener("click", () => {
    activeRelation = button.dataset.relation; renderCatalog();
  }));
}
function renderFilters() {
  $("#filterButtons").innerHTML = categories.map(c =>
    `<button class="filter-btn ${activeCategory === c.name ? "active" : ""}" data-category="${escapeHTML(c.name)}">${escapeHTML(c.name)}</button>`
  ).join("");
  document.querySelectorAll("[data-category]").forEach(button => button.addEventListener("click", () => {
    activeCategory = button.dataset.category; renderCatalog();
  }));
}
function renderCatalog() {
  if (!$("#catalogGrid")) return;
  renderRelationFilters(); renderFilters();
  const query = $("#searchInput").value.trim().toLocaleLowerCase("id");
  const sort = $("#sortSelect").value;
  let filtered = plants.filter(p => {
    const matchesCategory = activeCategory === "Semua" || p.category === activeCategory;
    const matchesRelation = activeRelation === "semua" || p.relation === activeRelation;
    const matchesSearch = `${p.name} ${p.category} ${p.short}`.toLocaleLowerCase("id").includes(query);
    return matchesCategory && matchesRelation && matchesSearch;
  });
  filtered.sort((a,b) => sort === "za" ? b.name.localeCompare(a.name, "id") : a.name.localeCompare(b.name, "id"));
  $("#catalogGrid").innerHTML = filtered.map(plantCard).join("");
  $("#resultCount").textContent = `Menampilkan ${filtered.length} dari ${plants.length} entri katalog`;
  $("#emptyState").classList.toggle("hidden", filtered.length !== 0);
  if (!filtered.length) {
    $("#emptyState h3").textContent = activeRelation === "aku-hati" ? "Koleksi Aku Hati belum ditambahkan" : "Tanaman tidak ditemukan";
    $("#emptyState p").textContent = activeRelation === "aku-hati"
      ? "Data tanaman akan ditampilkan setelah nama dan keterkaitannya dikonfirmasi bersama kelompok Aku Hati."
      : "Coba kata kunci, kategori, atau jenis koleksi lainnya.";
  }
}
function renderDetail(id) {
  const plant = plants.find(p => Number(p.id) === Number(id));
  if (!plant) {
    $("#detailContent").innerHTML = '<div class="empty-state"><span>🌱</span><h3>Informasi tidak ditemukan</h3><a class="text-link" href="#katalog">Kembali ke katalog</a></div>';
    return;
  }
  const list = items => `<ul>${(items || []).map(item => `<li>${escapeHTML(item)}</li>`).join("")}</ul>`;
  const visual = plant.image
    ? `<img src="uploads/tanaman/${encodeURIComponent(plant.image)}" alt="${escapeHTML(plant.name)}">`
    : escapeHTML(plant.icon || "🌱");
  $("#detailContent").innerHTML = `
    <div class="detail-layout">
      <div class="detail-visual">${visual}</div>
      <div class="detail-copy">
        <span class="plant-tag">${escapeHTML(plant.category)}</span>
        <span class="relation-tag ${plant.relation === "aku-hati" ? "relation-primary" : "relation-reference"}">${relationLabel(plant)}</span>
        <h1>${escapeHTML(plant.name)}</h1><p>${escapeHTML(plant.description)}</p>
        <div class="detail-block"><h3>Manfaat dan pemanfaatan</h3>${list(plant.benefits)}</div>
        <div class="detail-block"><h3>Cara menanam</h3>${list(plant.planting)}</div>
        <div class="detail-block"><h3>Perawatan</h3>${list(plant.care)}</div>
        ${plant.seedInfo ? `<div class="detail-block"><h3>Informasi bibit</h3><p>${escapeHTML(plant.seedInfo)}</p></div>` : ""}
        ${plant.relationNote ? `<div class="detail-block documentation-block"><h3>Catatan koleksi Aku Hati</h3><p>${escapeHTML(plant.relationNote)}</p></div>` : ""}
        ${plant.documentation ? `<div class="detail-block"><h3>Catatan dokumentasi</h3><p>${escapeHTML(plant.documentation)}</p></div>` : ""}
      </div>
    </div>`;
}
/* Menu ponsel: buka/tutup dengan status yang jelas untuk pembaca layar. */
function setMenuOpen(open) {
  $("#mainNav").classList.toggle("open", open);
  $("#menuToggle").setAttribute("aria-expanded", String(open));
  $("#menuToggle").setAttribute("aria-label", open ? "Tutup menu" : "Buka menu");
  $("#menuToggle").textContent = open ? "\u2715" : "\u2630";
}
/* Halaman detail masih bagian dari katalog, jadi tautan katalog tetap ditandai. */
function activeNavId(page) {
  return page === "detail" ? "katalog" : page;
}
function navigate() {
  const hash = location.hash.replace(/^#/, "") || "beranda";
  const [page, id] = hash.split("/");
  const target = pageIds.includes(page) ? page : "beranda";
  const navTarget = activeNavId(target);
  pageIds.forEach(p => $(`#page-${p}`).classList.toggle("active", p === target));
  document.querySelectorAll("[data-nav]").forEach(link => {
    const isActive = link.dataset.nav === navTarget;
    link.classList.toggle("active", isActive);
    if (isActive) link.setAttribute("aria-current", "page");
    else link.removeAttribute("aria-current");
  });
  if (target === "detail") renderDetail(id);
  if (target === "katalog") renderCatalog();
  setMenuOpen(false);
  window.scrollTo({ top: 0, behavior: "smooth" });
}
async function loadPlants() {
  try {
    const response = await fetch("api/tanaman.php", { headers: { "Accept": "application/json" } });
    const data = await response.json();
    if (!response.ok || !data.success) throw new Error(data.message || "Gagal memuat data");
    plants = data.plants || [];
    if (Array.isArray(data.categories) && data.categories.length) {
      categories = [{ name: "Semua", icon: "🌿", description: "Seluruh koleksi" }, ...data.categories.map(c => ({ name: c.name, icon: "🌱", description: "Kategori tanaman" }))];
    }
  } catch (error) {
    console.error(error);
    plants = [];
    $("#featuredPlants").innerHTML = '<p class="notice">Data katalog belum dapat dimuat. Pastikan Apache dan MySQL aktif serta database sudah diimpor.</p>';
  }
  renderHome();
  navigate();
}
$("#searchInput").addEventListener("input", renderCatalog);
$("#sortSelect").addEventListener("change", renderCatalog);
$("#menuToggle").addEventListener("click", () => {
  setMenuOpen(!$("#mainNav").classList.contains("open"));
});
/* Klik di luar menu atau tombol Esc menutup drawer ponsel. */
document.addEventListener("click", (event) => {
  if (!$("#mainNav").classList.contains("open")) return;
  if (event.target.closest("#mainNav, #menuToggle")) return;
  setMenuOpen(false);
});
document.addEventListener("keydown", (event) => {
  if (event.key === "Escape") setMenuOpen(false);
});
/* Header mengecil setelah halaman digulir agar isi terasa lebih lapang. */
const siteHeader = document.querySelector(".site-header");
let headerTick = false;
function syncHeader() {
  siteHeader.classList.toggle("is-scrolled", window.scrollY > 12);
  headerTick = false;
}
addEventListener("scroll", () => {
  if (headerTick) return;
  headerTick = true;
  requestAnimationFrame(syncHeader);
}, { passive: true });
syncHeader();
window.addEventListener("hashchange", navigate);
$("#year").textContent = new Date().getFullYear();
loadPlants();

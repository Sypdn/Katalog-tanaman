// Konfirmasi tindakan permanen: form ber-atribut data-confirm-title membuka dialog yang menyebut nama datanya.
(() => {
  const dialog = document.createElement("dialog");
  dialog.className = "confirm";
  dialog.setAttribute("aria-labelledby", "confirm-title");
  dialog.innerHTML = '<form method="dialog"><h2 id="confirm-title"></h2><p></p><div class="admin-actions"><button class="admin-btn secondary" value="batal">Batal</button><button class="admin-btn admin-danger" value="ya"></button></div></form>';
  document.body.append(dialog);
  let pending = null;

  document.addEventListener("submit", event => {
    const form = event.target.closest("form[data-confirm-title]");
    if (!form) return;
    event.preventDefault();
    pending = form;
    dialog.querySelector("h2").textContent = form.dataset.confirmTitle;
    dialog.querySelector("p").textContent = form.dataset.confirmBody || "";
    dialog.querySelector("[value=ya]").textContent = form.dataset.confirmVerb;
    dialog.showModal();
  });

  // Esc, Batal, atau klik di luar menutup dialog tanpa mengirim form.
  dialog.addEventListener("close", () => {
    if (dialog.returnValue === "ya" && pending) pending.submit();
    pending = null;
    dialog.returnValue = "";
  });
  dialog.addEventListener("click", event => { if (event.target === dialog) dialog.close(); });
})();

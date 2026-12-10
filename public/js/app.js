// Konfirmasi hapus lewat jendela modal Bootstrap
let pending = null;
const modalEl = document.getElementById('modalHapus');
if (modalEl) {
  const modal = new bootstrap.Modal(modalEl);
  document.querySelectorAll('form.js-confirm').forEach(f => f.addEventListener('submit', ev => {
    ev.preventDefault(); pending = f;
    document.getElementById('modalMsg').textContent = f.dataset.msg; modal.show();
  }));
  document.getElementById('modalOk').addEventListener('click', () => {
    if (pending) { pending.classList.remove('js-confirm'); pending.submit(); }
  });
}
// Kotak pencarian untuk <select data-cari="#idInput"> (mis. cari pasien berdasarkan ID/nama saat registrasi)
document.querySelectorAll('input[data-filter-select]').forEach(inp => inp.addEventListener('input', () => {
  const sel = document.querySelector(inp.dataset.filterSelect), k = inp.value.toLowerCase();
  [...sel.options].forEach((o, i) => { if (i > 0) o.hidden = k !== '' && !o.text.toLowerCase().includes(k); });
}));
// Filter dokter menurut spesialis pada form registrasi kunjungan
document.querySelectorAll('select[data-filter-spesialis]').forEach(sp => sp.addEventListener('change', () => {
  const sel = document.querySelector(sp.dataset.filterSpesialis);
  [...sel.options].forEach((o, i) => { if (i > 0) o.hidden = sp.value !== '' && o.dataset.spes !== sp.value; });
  if (sel.selectedOptions[0] && sel.selectedOptions[0].hidden) sel.value = '';
}));

function filterTable(input, id) {
  const q = input.value.trim().toLowerCase();
  const tbody = document.querySelector('#' + id + ' tbody');
  if (!tbody) return;

  const rows = Array.from(tbody.querySelectorAll('tr:not(.no-result-row)'));
  let visibleCount = 0;

  rows.forEach((tr) => {
    // Biarkan baris bawaan "Belum ada data" tetap terkendali jika memang tabel kosong
    if (tr.querySelector('.empty')) {
      tr.style.display = q ? 'none' : '';
      if (!q) visibleCount++;
      return;
    }

    const match = tr.innerText.toLowerCase().includes(q);
    tr.style.display = match ? '' : 'none';
    if (match) visibleCount++;
  });

  // Tampilkan pesan ramah jika hasil pencarian kosong
  let emptyRow = tbody.querySelector('.no-result-row');
  if (visibleCount === 0 && q !== '') {
    if (!emptyRow) {
      const colCount = document.querySelectorAll('#' + id + ' thead th').length || 5;
      emptyRow = document.createElement('tr');
      emptyRow.className = 'no-result-row';
      emptyRow.innerHTML = `<td colspan="${colCount}" class="empty">Tidak ada data yang cocok dengan "<b>${escapeHtml(input.value)}</b>"</td>`;
      tbody.appendChild(emptyRow);
    } else {
      emptyRow.querySelector('b').textContent = input.value;
      emptyRow.style.display = '';
    }
  } else if (emptyRow) {
    emptyRow.style.display = 'none';
  }
}

function escapeHtml(str) {
  return str
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

document.addEventListener('DOMContentLoaded', () => {
  // Tutup sidebar mobile saat klik di luar area menu
  document.addEventListener('click', (e) => {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.mobile-menu');
    if (
      sidebar &&
      sidebar.classList.contains('show') &&
      !sidebar.contains(e.target) &&
      (!toggleBtn || !toggleBtn.contains(e.target))
    ) {
      sidebar.classList.remove('show');
    }
  });

  // Auto-hide alert sukses setelah 4 detik agar tampilan tetap bersih
  document.querySelectorAll('.alert.success').forEach((alert) => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-4px)';
      setTimeout(() => alert.remove(), 360);
    }, 4000);
  });
});
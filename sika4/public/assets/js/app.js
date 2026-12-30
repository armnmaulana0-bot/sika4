// SIKA 4 - Main JavaScript

function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.remove('open');
}

function openEditMahasiswaModal(btn) {
    document.getElementById('edit_id').value = btn.dataset.id || '';
    document.getElementById('edit_nim').value = btn.dataset.nim || '';
    document.getElementById('edit_nama').value = btn.dataset.nama || '';
    document.getElementById('edit_prodi').value = btn.dataset.prodi || 'Sistem Informasi';
    document.getElementById('edit_angkatan').value = btn.dataset.angkatan || '';
    document.getElementById('edit_email').value = btn.dataset.email || '';
    openModal('editMahasiswaModal');
}

function closeEditMahasiswaModal() {
    closeModal('editMahasiswaModal');
}

document.addEventListener('click', function (e) {
    if (e.target.classList && e.target.classList.contains('modal-backdrop')) {
        e.target.classList.remove('open');
    }
});

function filterMahasiswaTable() {
    const input = document.getElementById('searchMahasiswa');
    const table = document.getElementById('tableMahasiswa');
    if (!input || !table) return;

    const filter = input.value.toLowerCase();
    table.querySelectorAll('tbody tr').forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
    });
}

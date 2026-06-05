(function () {
    'use strict';

    const searchInput    = document.getElementById('searchProduk');
    const filterKategori = document.getElementById('filterKategori');
    const btnReset       = document.getElementById('btnResetFilter');
    const tbody          = document.getElementById('bodyProduk');
    const jumlahTampil   = document.getElementById('jumlahTampil');

    function filterTable() {
        const keyword  = searchInput.value.toLowerCase().trim();
        const kategori = filterKategori.value.toLowerCase();

        const rows = tbody.querySelectorAll('tr[data-kategori]');
        let visible = 0;

        rows.forEach(function (row) {
            const text     = row.innerText.toLowerCase();
            const rowKat   = (row.dataset.kategori || '').toLowerCase();

            const matchSearch  = !keyword  || text.includes(keyword);
            const matchKat     = !kategori || rowKat === kategori;

            if (matchSearch && matchKat) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (jumlahTampil) jumlahTampil.textContent = visible;
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (filterKategori) filterKategori.addEventListener('change', filterTable);

    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (filterKategori) filterKategori.value = '';
            filterTable();
        });
    }
})();

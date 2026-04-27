(function () {
    'use strict';

    const searchInput    = document.getElementById('searchProduk');
    const filterKategori = document.getElementById('filterKategori');
    const filterBrand    = document.getElementById('filterBrand');
    const btnReset       = document.getElementById('btnResetFilter');
    const tbody          = document.getElementById('bodyProduk');
    const jumlahTampil   = document.getElementById('jumlahTampil');

    function filterTable() {
        const keyword  = searchInput.value.toLowerCase().trim();
        const kategori = filterKategori.value.toLowerCase();
        const brand    = filterBrand.value.toLowerCase();

        const rows = tbody.querySelectorAll('tr[data-kategori]');
        let visible = 0;

        rows.forEach(function (row) {
            const text     = row.innerText.toLowerCase();
            const rowKat   = (row.dataset.kategori || '').toLowerCase();
            const rowBrand = (row.dataset.brand || '').toLowerCase();

            const matchSearch  = !keyword  || text.includes(keyword);
            const matchKat     = !kategori || rowKat === kategori;
            const matchBrand   = !brand    || rowBrand === brand;

            if (matchSearch && matchKat && matchBrand) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (jumlahTampil) jumlahTampil.textContent = visible;
    }

    searchInput.addEventListener('input', filterTable);
    filterKategori.addEventListener('change', filterTable);
    filterBrand.addEventListener('change', filterTable);

    btnReset.addEventListener('click', function () {
        searchInput.value    = '';
        filterKategori.value = '';
        filterBrand.value    = '';
        filterTable();
    });
})();

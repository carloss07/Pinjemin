document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const mobileBackdrop = document.getElementById('mobileBackdrop');

    if (menuToggle && sidebar && mobileBackdrop) {
        menuToggle.addEventListener('click', function () {
            const isOpen = sidebar.classList.toggle('open');
            mobileBackdrop.hidden = !isOpen;
            menuToggle.setAttribute('aria-expanded', String(isOpen));
        });
        mobileBackdrop.addEventListener('click', function () {
            sidebar.classList.remove('open');
            mobileBackdrop.hidden = true;
            menuToggle.setAttribute('aria-expanded', 'false');
        });
    }

    const drawerTambah = document.getElementById('drawerTambahItem');
    const drawerDetail = document.getElementById('drawerDetailItem');
    const drawerEdit = document.getElementById('drawerEditItem');
    const drawerBantuan = document.getElementById('drawerBantuan');
    const btnOpenTambah = document.getElementById('btnBukaTambahItem');
    const btnOpenBantuan = document.getElementById('btnBukaBantuan');
    const selectJenisTambah = document.getElementById('selectJenisItem');
    const inputStokTambah = document.getElementById('inputStokItem');
    const selectJenisEdit = document.getElementById('editJenisItem');
    const inputStokEdit = document.getElementById('editStokItem');
    const formEdit = document.getElementById('formEditItem');

    let currentDataset = null;

    function setFieldValue(id, value) {
        const el = document.getElementById(id);
        if (el) {
            el.value = value ?? '';
        }
    }

    function setTextValue(id, value) {
        const el = document.getElementById(id);
        if (el) {
            el.textContent = value ?? '';
        }
    }

    function openDrawer(targetDrawer) {
        if (!targetDrawer) return;
        document.querySelectorAll('.modal-layer:not([hidden])').forEach(function (layer) {
            layer.hidden = true;
        });
        targetDrawer.hidden = false;
    }

    function closeAllDrawers() {
        document.querySelectorAll('.modal-layer:not([hidden])').forEach(function (layer) {
            layer.hidden = true;
        });
    }

    function syncRoomStock(selectEl, stokEl) {
        if (!selectEl || !stokEl) return;
        if (selectEl.value === 'ruangan') {
            stokEl.value = 1;
            stokEl.readOnly = true;
        } else {
            stokEl.readOnly = false;
        }
    }

    function fillEditForm(data) {
        if (!drawerEdit || !data) return;

        if (formEdit && data.updateUrl) {
            formEdit.action = data.updateUrl;
        }

        setFieldValue('editNamaItem', data.name || '');
        setFieldValue('editJenisItem', data.type || 'barang');

        if (data.categoryId) {
            setFieldValue('editKategoriItem', data.categoryId);
        }

        setFieldValue('editStokItem', data.stockTotal || 1);
        setFieldValue('editKondisiItem', data.condition || 'baik');
        setFieldValue('editLokasiItem', data.location || '');
        setFieldValue('editSpesifikasiItem', data.specifications || '');

        syncRoomStock(selectJenisEdit, inputStokEdit);
    }

    if (btnOpenTambah) {
        btnOpenTambah.addEventListener('click', function () {
            syncRoomStock(selectJenisTambah, inputStokTambah);
            openDrawer(drawerTambah);
        });
    }

    if (btnOpenBantuan) {
        btnOpenBantuan.addEventListener('click', function () {
            openDrawer(drawerBantuan);
        });
    }

    document.querySelectorAll('.modal-backdrop, .btn-close-drawer').forEach(function (el) {
        el.addEventListener('click', closeAllDrawers);
    });

    if (selectJenisTambah && inputStokTambah) {
        selectJenisTambah.addEventListener('change', function () {
            syncRoomStock(selectJenisTambah, inputStokTambah);
        });
    }

    if (selectJenisEdit && inputStokEdit) {
        selectJenisEdit.addEventListener('change', function () {
            syncRoomStock(selectJenisEdit, inputStokEdit);
        });
    }

    document.querySelectorAll('.btn-detail-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const d = btn.dataset;
            currentDataset = d;
            setTextValue('viewNamaItem', d.name || '-');
            setTextValue('viewKodeItem', d.code || '-');
            setTextValue('viewKategoriItem', d.category || '-');
            setTextValue('viewJenisItem', d.type || '-');
            setTextValue('viewStokItem', (d.stockAvailable || 0) + ' / ' + (d.stockTotal || 0));
            setTextValue('viewLokasiItem', d.location || '-');
            setTextValue('viewSpesifikasiItem', d.specifications || 'Tidak ada deskripsi tambahan.');

            const statusBadge = document.getElementById('viewStatusItem');
            if (statusBadge) {
                const isMaintenance = d.condition !== 'baik';
                const isBorrowedOut = !isMaintenance && Number(d.stockAvailable) === 0;
                const computedLabel = isMaintenance ? 'Perawatan' : (isBorrowedOut ?
                    'Dipinjam' : 'Tersedia');
                const computedClass = isMaintenance ? 'maintenance' : (isBorrowedOut ?
                    'borrowed' : 'available');

                statusBadge.className = 'status ' + computedClass;
                statusBadge.textContent = d.statusLabel || computedLabel;
            }

            const imgEl = document.getElementById('viewFotoItem');
            const phEl = document.getElementById('viewPlaceholderFoto');
            if (imgEl && phEl) {
                if (d.photoUrl) {
                    imgEl.src = d.photoUrl;
                    imgEl.hidden = false;
                    phEl.hidden = true;
                } else {
                    imgEl.src = '';
                    imgEl.hidden = true;
                    phEl.hidden = false;
                }
            }

            openDrawer(drawerDetail);
        });
    });

    document.querySelectorAll('.btn-edit-item').forEach(function (btn) {
        btn.addEventListener('click', function () {
            currentDataset = btn.dataset;
            fillEditForm(currentDataset);
            openDrawer(drawerEdit);
        });
    });

    const btnEditDariDetail = document.getElementById('btnEditDariDetail');
    if (btnEditDariDetail && drawerEdit) {
        btnEditDariDetail.addEventListener('click', function () {
            if (!currentDataset) return;
            fillEditForm(currentDataset);
            openDrawer(drawerEdit);
        });
    }

    const filterForm = document.getElementById('formFilterKatalog');
    const searchInput = filterForm?.querySelector('input[name="search"]');
    const clearSearchBtn = document.getElementById('btnClearItemSearch');
    const categorySelect = filterForm?.querySelector('select[name="category_id"]');
    const availabilitySelect = filterForm?.querySelector('select[name="availability"]');
    const visibleCountEl = document.getElementById('visibleItemCount');
    const catalogGrid = document.querySelector('.catalog-grid');
    const assetCards = Array.from(document.querySelectorAll('.asset-card'));

    function syncClearSearchButton() {
        if (!clearSearchBtn || !searchInput) return;
        clearSearchBtn.hidden = searchInput.value.length === 0;
    }

    if (catalogGrid && assetCards.length > 0) {
        let emptyCatalogEl = document.getElementById('instantCatalogEmpty');
        if (!emptyCatalogEl) {
            emptyCatalogEl = document.createElement('div');
            emptyCatalogEl.id = 'instantCatalogEmpty';
            emptyCatalogEl.className = 'panel';
            emptyCatalogEl.style.gridColumn = '1 / -1';
            emptyCatalogEl.hidden = true;
            emptyCatalogEl.innerHTML = `
                <div class="empty-state">
                    <div class="empty-icon" aria-hidden="true">
                        <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m20 20-4-4"></path>
                        </svg>
                    </div>
                    <h4>Data item atau ruangan tidak ditemukan</h4>
                    <p>Coba ubah kata kunci pencarian atau filter kategori maupun ketersediaan.</p>
                </div>
            `;
            catalogGrid.appendChild(emptyCatalogEl);
        }

        function applyCatalogFilters() {
            const kw = (searchInput?.value || '').trim().toLowerCase();
            const selectedCategory = (categorySelect?.value || '').trim();
            const selectedAvailability = (availabilitySelect?.value || '').trim().toLowerCase();

            syncClearSearchButton();

            let visible = 0;

            assetCards.forEach(function (card) {
                const matchesText = !kw || card.textContent.toLowerCase().includes(kw);
                const matchesCategory = !selectedCategory || (card.dataset.categoryId || '') === selectedCategory;
                const matchesAvailability = !selectedAvailability || (card.dataset.availability || '').toLowerCase() === selectedAvailability;

                const isMatch = matchesText && matchesCategory && matchesAvailability;
                card.style.display = isMatch ? '' : 'none';
                if (isMatch) visible++;
            });

            if (visibleCountEl) {
                visibleCountEl.textContent = visible;
            }
            emptyCatalogEl.hidden = visible > 0;
        }

        filterForm?.addEventListener('submit', function (e) {
            e.preventDefault();
            applyCatalogFilters();
        });

        clearSearchBtn?.addEventListener('click', function () {
            if (!searchInput) return;
            searchInput.value = '';
            applyCatalogFilters();
            searchInput.focus();
        });

        searchInput?.addEventListener('input', applyCatalogFilters);
        searchInput?.addEventListener('search', applyCatalogFilters);
        categorySelect?.addEventListener('change', applyCatalogFilters);
        availabilitySelect?.addEventListener('change', applyCatalogFilters);

        applyCatalogFilters();
    } else {
        syncClearSearchButton();
        searchInput?.addEventListener('input', syncClearSearchButton);
        searchInput?.addEventListener('search', syncClearSearchButton);
        clearSearchBtn?.addEventListener('click', function () {
            if (!searchInput) return;
            searchInput.value = '';
            syncClearSearchButton();
            searchInput.focus();
        });
    }

    const toastStack = document.getElementById('toastStack');
    if (toastStack) {
        setTimeout(function () {
            toastStack.remove();
        }, 3500);
    }
});
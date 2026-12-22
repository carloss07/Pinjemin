document.addEventListener('DOMContentLoaded', () => {
  const calendarModal = document.getElementById('calendarModal');
  const requestModal = document.getElementById('requestModal');
  const viewModal = document.getElementById('viewModal');
  const editModal = document.getElementById('editModal');
  const handoverModal = document.getElementById('handoverModal');
  const returnModal = document.getElementById('returnModal');

  // 1. Buka Modal Kalender
  const openCalendar = document.querySelector('[data-action="show-calendar"]');
  if (openCalendar && calendarModal) {
    openCalendar.addEventListener('click', () => {
      calendarModal.hidden = false;
    });
  }

  // 2. Buka Modal Buat Pengajuan
  const openRequest = document.querySelector('[data-action="add-request"]');
  if (openRequest && requestModal) {
    openRequest.addEventListener('click', () => {
      requestModal.hidden = false;
    });
  }

  // 3. Buka Modal Detail (READ) & isi datanya dari atribut tombol
  document.querySelectorAll('[data-action="view-request"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.getElementById('viewModalTitle').textContent = 'Detail Transaksi ' + btn.dataset.kode;
      document.getElementById('viewCreated').textContent = 'Dibuat ' + btn.dataset.created;

      const badge = document.getElementById('viewStatusBadge');
      badge.className = 'status ' + btn.dataset.status;
      badge.textContent = btn.dataset.statusLabel;

      document.getElementById('viewNama').textContent = btn.dataset.nama;
      document.getElementById('viewNpm').textContent = btn.dataset.npm;
      document.getElementById('viewItem').textContent = btn.dataset.item;
      document.getElementById('viewJumlah').textContent = btn.dataset.jumlah;
      document.getElementById('viewMulai').textContent = btn.dataset.mulai;
      document.getElementById('viewBatas').textContent = btn.dataset.batas;
      document.getElementById('viewKeperluan').textContent = btn.dataset.keperluan;

      const idWrap = document.getElementById('viewIdentitasWrap');
      if (btn.dataset.fotoIdentitas) {
        idWrap.className = '';
        idWrap.innerHTML = `<img src="${btn.dataset.fotoIdentitas}" class="evidence-preview" alt="Kartu Identitas">`;
      } else {
        idWrap.className = 'no-evidence';
        idWrap.textContent = 'Tidak ada lampiran identitas.';
      }

      const brgWrap = document.getElementById('viewBarangWrap');
      if (btn.dataset.fotoBarang) {
        brgWrap.className = '';
        brgWrap.innerHTML = `<img src="${btn.dataset.fotoBarang}" class="evidence-preview" alt="Foto Barang">`;
      } else {
        brgWrap.className = 'no-evidence';
        brgWrap.textContent = 'Tidak ada lampiran foto barang.';
      }

      const penyerahanWrap = document.getElementById('viewPenyerahanWrap');
      if (penyerahanWrap) {
        if (btn.dataset.fotoPenyerahan) {
          penyerahanWrap.className = '';
          penyerahanWrap.innerHTML = `<img src="${btn.dataset.fotoPenyerahan}" class="evidence-preview" alt="Bukti Serah Terima">`;
        } else {
          penyerahanWrap.className = 'no-evidence';
          penyerahanWrap.textContent = 'Belum ada foto penyerahan.';
        }
      }

      // Tampilkan section Hasil Pengembalian HANYA jika status === 'returned'
      const returnSection = document.getElementById('viewReturnSection');
      if (returnSection) {
        if (btn.dataset.status === 'returned') {
          returnSection.hidden = false;
          document.getElementById('viewWaktuKembali').textContent = btn.dataset.waktuKembali || '-';
          document.getElementById('viewKondisi').textContent = btn.dataset.kondisi || '-';
          document.getElementById('viewDenda').textContent = btn.dataset.denda || 'Rp 0';
          document.getElementById('viewCatatanKembali').textContent = btn.dataset.catatanKembali || '—';

          const kembaliWrap = document.getElementById('viewPengembalianWrap');
          if (btn.dataset.fotoPengembalian) {
            kembaliWrap.className = '';
            kembaliWrap.innerHTML = `<img src="${btn.dataset.fotoPengembalian}" class="evidence-preview" alt="Foto Kondisi Pengembalian">`;
          } else {
            kembaliWrap.className = 'no-evidence';
            kembaliWrap.textContent = 'Belum ada foto kondisi (data demo atau ruangan).';
          }
        } else {
          returnSection.hidden = true;
        }
      }

      if (viewModal) viewModal.hidden = false;
    });
  });

  // 4. Buka Modal Edit (UPDATE) & isi nilai form dari baris yang diklik
  document.querySelectorAll('[data-action="edit-request"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const form = document.getElementById('editRequestForm');
      form.action = btn.dataset.updateUrl;

      document.getElementById('editModalTitle').textContent = 'Edit Pengajuan ' + (btn.dataset.kode || '');
      document.getElementById('editMahasiswaLabel').value = btn.dataset.mahasiswaLabel || '';
      document.getElementById('editMahasiswaId').value = btn.dataset.mahasiswaId || '';

      const itemSelect = document.getElementById('editItemId');
      const targetItemId = String(btn.dataset.itemId || '');
      Array.from(itemSelect.options).forEach((opt) => {
        opt.selected = opt.value === targetItemId;
      });

      document.getElementById('editMulai').value = btn.dataset.mulai || '';
      document.getElementById('editBatas').value = btn.dataset.batas || '';
      document.getElementById('editJumlah').value = btn.dataset.jumlah || 1;
      document.getElementById('editKeperluan').value = btn.dataset.keperluan || '';

      const idPreview = document.getElementById('editIdentitasPreview');
      if (btn.dataset.fotoIdentitas) {
        idPreview.innerHTML = `<img src="${btn.dataset.fotoIdentitas}" class="evidence-preview" alt="Kartu Identitas Lama">`;
      } else {
        idPreview.innerHTML = `<div class="no-evidence">Belum ada lampiran identitas.</div>`;
      }

      const brgPreview = document.getElementById('editBarangPreview');
      if (btn.dataset.fotoBarang) {
        brgPreview.innerHTML = `<img src="${btn.dataset.fotoBarang}" class="evidence-preview" alt="Foto Barang Lama">`;
      } else {
        brgPreview.innerHTML = `<div class="no-evidence">Belum ada lampiran foto barang.</div>`;
      }

      if (editModal) editModal.hidden = false;
    });
  });

  // 5. Buka Modal Serah Terima Aset
  document.querySelectorAll('[data-action="handover-request"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const form = document.getElementById('handoverForm');
      form.action = btn.dataset.statusUrl;

      document.getElementById('handoverItemName').textContent = btn.dataset.item || '-';
      document.getElementById('handoverMhsName').textContent = btn.dataset.nama || '-';

      if (handoverModal) handoverModal.hidden = false;
    });
  });

  // 6. Buka Modal Catat Pengembalian
  // 6. Buka Modal Catat Pengembalian
  const returnForm = document.getElementById('returnForm');
  const returnError = document.getElementById('returnDateError');
  const returnDateInput = returnForm?.querySelector('input[name="waktu_pengembalian"]');
  let returnStartTimestamp = null;

  function validateReturnDate() {
    if (!returnError || !returnDateInput) return true;
    if (!returnDateInput.value || returnStartTimestamp === null) {
      returnError.hidden = true;
      return true;
    }
    const chosen = Date.parse(returnDateInput.value);
    if (!Number.isNaN(chosen) && chosen < returnStartTimestamp) {
      returnError.hidden = false;
      return false;
    }
    returnError.hidden = true;
    return true;
  }

  returnDateInput?.addEventListener('change', validateReturnDate);
  returnDateInput?.addEventListener('input', validateReturnDate);

  returnForm?.addEventListener('submit', (e) => {
    if (!validateReturnDate()) {
      e.preventDefault();
      returnDateInput?.focus();
    }
  });

  document.querySelectorAll('[data-action="return-request"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const form = document.getElementById('returnForm');
      form.action = btn.dataset.statusUrl;
      document.getElementById('returnModalTitle').textContent = 'Catat Pengembalian ' + (btn.dataset.kode || '');
      document.getElementById('returnAssetHint').innerHTML =
        `Pengembalian <strong>${btn.dataset.item || '-'}</strong> oleh <strong>${btn.dataset.nama || '-'}</strong>. Barang: foto kondisi pengembalian wajib.`;

      const parsedStart = btn.dataset.mulai ? Date.parse(btn.dataset.mulai) : NaN;
      returnStartTimestamp = Number.isNaN(parsedStart) ? null : parsedStart;
      if (returnError) returnError.hidden = true;

      if (returnModal) returnModal.hidden = false;
    });
  });

  // 7. Tutup modal apa pun saat tombol Tutup / X / Backdrop diklik
  document.querySelectorAll('[data-action="close-modal"]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const parentModal = btn.closest('.modal-layer');
      if (parentModal) {
        parentModal.hidden = true;
      }
    });
  });

  // 8. Filter Search & Status secara langsung di tabel
  const searchInput = document.getElementById('searchInput');
  const clearSearchBtn = document.getElementById('btnClearSearch');
  const statusFilter = document.getElementById('statusFilter');
  const tableRows = document.querySelectorAll('.data-table tbody tr[data-status]');
  const tableScroller = document.querySelector('.table-scroller');

  let emptyStateBox = document.getElementById('requestEmptyStateBox');
  if (!emptyStateBox && tableScroller) {
    emptyStateBox = document.createElement('div');
    emptyStateBox.id = 'requestEmptyStateBox';
    emptyStateBox.hidden = true;
    emptyStateBox.style.padding = '48px 20px';
    emptyStateBox.style.textAlign = 'center';
    emptyStateBox.innerHTML = `
      <div class="empty-state">
        <div class="empty-icon" aria-hidden="true">
          <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="7"></circle>
            <path d="m20 20-4-4"></path>
          </svg>
        </div>
        <h4>Data tidak ditemukan</h4>
        <p>Coba ubah filter atau tambahkan data baru.</p>
      </div>
    `;
    tableScroller.insertAdjacentElement('afterend', emptyStateBox);
  }

  function syncClearSearchBtn() {
    if (!clearSearchBtn || !searchInput) return;
    clearSearchBtn.hidden = searchInput.value.length === 0;
  }

  function filterTable() {
    const query = (searchInput?.value || '').toLowerCase();
    const status = statusFilter?.value || '';
    syncClearSearchBtn();

    let visibleCount = 0;
    tableRows.forEach((tr) => {
      const matchesText = tr.textContent.toLowerCase().includes(query);
      const matchesStatus = !status || tr.dataset.status === status;
      const isMatch = matchesText && matchesStatus;
      tr.style.display = isMatch ? '' : 'none';
      if (isMatch) visibleCount++;
    });

    if (emptyStateBox) {
      emptyStateBox.hidden = visibleCount > 0;
    }
  }

  clearSearchBtn?.addEventListener('click', () => {
    if (!searchInput) return;
    searchInput.value = '';
    filterTable();
    searchInput.focus();
  });

  searchInput?.addEventListener('input', filterTable);
  searchInput?.addEventListener('search', filterTable);
  statusFilter?.addEventListener('change', filterTable);
  filterTable();

  // 9. Autocomplete Pencarian Akun Peminjam
  const mhsInput = document.getElementById('mahasiswaSearchInput');
  const mhsHidden = document.getElementById('mahasiswaIdHidden');
  const mhsDropdown = document.getElementById('mahasiswaDropdown');
  const mhsEmpty = document.getElementById('mahasiswaEmpty');
  const mhsWrap = document.getElementById('mahasiswaAutocomplete');

  if (mhsInput && mhsHidden && mhsDropdown) {
    const mhsItems = Array.from(mhsDropdown.querySelectorAll('.autocomplete-item'));

    function filterMahasiswa() {
      const keyword = mhsInput.value.trim().toLowerCase();
      let visibleCount = 0;

      mhsItems.forEach((item) => {
        const match = item.dataset.search.includes(keyword);
        item.hidden = !match;
        if (match) visibleCount++;
      });

      if (mhsEmpty) {
        mhsEmpty.hidden = visibleCount > 0;
      }
      mhsDropdown.hidden = false;
    }

    mhsInput.addEventListener('focus', filterMahasiswa);
    mhsInput.addEventListener('input', () => {
      mhsHidden.value = '';
      filterMahasiswa();
    });

    mhsItems.forEach((item) => {
      item.addEventListener('click', () => {
        mhsInput.value = item.dataset.label;
        mhsHidden.value = item.dataset.id;
        mhsDropdown.hidden = true;
      });
    });

    document.addEventListener('click', (e) => {
      if (mhsWrap && !mhsWrap.contains(e.target)) {
        mhsDropdown.hidden = true;
      }
    });

    const createForm = mhsInput.closest('form');
    createForm?.addEventListener('submit', (e) => {
      if (!mhsHidden.value) {
        e.preventDefault();
        alert('Silakan pilih nama mahasiswa dari daftar yang muncul.');
        mhsInput.focus();
      }
    });
  }

  // 10. Sinkronisasi Ketersediaan Stok & Jadwal Real-Time
  const itemsData = window.PINJEMIN_ITEMS || [];
  const bookingsData = window.PINJEMIN_BOOKINGS || [];

  function getAvailableStock(itemId, startStr, endStr, excludeId = null) {
    const item = itemsData.find((i) => String(i.id) === String(itemId));
    if (!item) return null;

    const start = new Date(startStr);
    const end = new Date(endStr);
    if (isNaN(start) || isNaN(end) || end <= start) {
      return { total: item.total, available: item.total, invalidRange: true };
    }

    const used = bookingsData
      .filter((b) => {
        if (String(b.item_id) !== String(itemId)) return false;
        if (excludeId && String(b.id) === String(excludeId)) return false;
        const bStart = new Date(b.mulai);
        const bEnd = new Date(b.batas);
        return bStart < end && bEnd > start;
      })
      .reduce((sum, b) => sum + Number(b.jumlah || 0), 0);

    return {
      total: item.total,
      available: Math.max(0, item.total - used),
      invalidRange: false,
    };
  }

  // Live Check pada Form Buat Pengajuan (#requestModal)
  const createFormEl = document.querySelector('#requestModal form');
  const createItemSelect = createFormEl?.querySelector('[name="IC"]');
  const createStartInput = createFormEl?.querySelector('[name="mulai_pinjam"]');
  const createEndInput = createFormEl?.querySelector('[name="batas_kembali"]');
  const createQtyInput = createFormEl?.querySelector('[name="jumlah"]');
  const createSubmitBtn = createFormEl?.querySelector('button[type="submit"]');
  const feedbackBox = document.getElementById('availabilityFeedback');

  function updateCreateAvailability() {
    if (!createItemSelect || !feedbackBox) return;
    const itemId = createItemSelect.value;
    if (!itemId) {
      feedbackBox.textContent = 'Pilih aset dan periode peminjaman untuk melihat ketersediaan.';
      feedbackBox.style.background = '';
      feedbackBox.style.color = '';
      return;
    }

    const res = getAvailableStock(itemId, createStartInput.value, createEndInput.value);
    if (!res) return;

    if (res.invalidRange) {
      feedbackBox.textContent = 'Batas pengembalian harus lebih akhir dari waktu mulai pinjam.';
      feedbackBox.style.background = '#fdf3f2';
      feedbackBox.style.color = '#c0392b';
      if (createSubmitBtn) createSubmitBtn.disabled = true;
      return;
    }

    if (res.available === 0) {
      feedbackBox.innerHTML = `<strong>Tidak tersedia (0 dari ${res.total} unit)</strong> pada rentang waktu yang dipilih.`;
      feedbackBox.style.background = '#fdf3f2';
      feedbackBox.style.color = '#c0392b';
      if (createQtyInput) createQtyInput.max = 0;
      if (createSubmitBtn) createSubmitBtn.disabled = true;
    } else {
      feedbackBox.innerHTML = `<strong>${res.available} dari ${res.total} unit tersedia</strong> untuk periode yang dipilih.`;
      feedbackBox.style.background = '#f0f9f4';
      feedbackBox.style.color = '#2c6e54';
      if (createQtyInput) {
        createQtyInput.max = res.available;
        if (Number(createQtyInput.value) > res.available) {
          createQtyInput.value = res.available;
        }
      }
      if (createSubmitBtn) createSubmitBtn.disabled = false;
    }
  }

  [createItemSelect, createStartInput, createEndInput].forEach((el) => {
    el?.addEventListener('change', updateCreateAvailability);
  });

  // Kalender Ketersediaan 14 Hari ke Depan (#calendarModal)
  const calendarSelect = document.getElementById('calendarAssetSelect');
  const calendarContainer = document.getElementById('calendarAvailability');

  function renderCalendar14Days() {
    if (!calendarSelect || !calendarContainer) return;
    const itemId = calendarSelect.value;
    if (!itemId) {
      calendarContainer.innerHTML = '<p class="form-hint">Pilih aset di atas untuk melihat ketersediaan 14 hari ke depan.</p>';
      return;
    }

    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    let cardsHtml = '<p class="form-hint mb-20">Ketersediaan minimum harian (00.00–23.59). Jadwal per jam dicek otomatis di form pengajuan.</p>';
    cardsHtml += '<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px">';

    const today = new Date();
    for (let i = 0; i < 30; i++) {
      const d = new Date(today.getFullYear(), today.getMonth(), today.getDate() + i);
      const yyyy = d.getFullYear();
      const mm = String(d.getMonth() + 1).padStart(2, '0');
      const dd = String(d.getDate()).padStart(2, '0');
      const dayLabel = `${dd} ${months[d.getMonth()]} ${yyyy}`;

      const res = getAvailableStock(itemId, `${yyyy}-${mm}-${dd}T00:00`, `${yyyy}-${mm}-${dd}T23:59`);
      const isEmpty = res.available === 0;
      const bg = isEmpty ? '#fdf3f2' : '#f6fbf6';
      const border = isEmpty ? '#f5c6cb' : '#e5ede8';
      const color = isEmpty ? '#c0392b' : '#438160';

      cardsHtml += `
        <div style="padding:12px;border:1px solid ${border};border-radius:9px;background:${bg}">
          <div class="text-small text-strong">${dayLabel}</div>
          <div class="text-small" style="margin-top:6px;color:${color}">${res.available} / ${res.total} tersedia</div>
        </div>
      `;
    }
    cardsHtml += '</div>';
    calendarContainer.innerHTML = cardsHtml;
  }

  calendarSelect?.addEventListener('change', renderCalendar14Days);
  if (calendarSelect && calendarSelect.options.length > 1) {
    calendarSelect.selectedIndex = 1;
    renderCalendar14Days();
  }
});
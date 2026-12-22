(function () {
    const ICONS = {
        dashboard: '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>',
        users: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        catalog: '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
        requests: '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',
        checkCircle: '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        warning: '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        reports: '<line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>',
        download: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>',
        x: '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
        menu: '<line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/>',
    };
    function renderIcons() {
        document.querySelectorAll('[data-icon]').forEach((el) => {
            const key = el.getAttribute('data-icon');
            if (ICONS[key]) {
                el.innerHTML = `<svg viewBox="0 0 24 24" aria-hidden="true">${ICONS[key]}</svg>`;
            }
        });
    }
    const pageEl = document.getElementById('pageContent');
    const dataUrl = pageEl?.dataset.urlData;
    const laporanUrl = pageEl?.dataset.urlLaporan;
    const logoUrl = pageEl?.dataset.urlLogo;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const btnFilter = document.getElementById('btnFilterPeriode');
    const periodeLabel = document.getElementById('periodeLabel');
    const errorBox = document.getElementById('laporanError');
    const modalLayer = document.getElementById('modalLayer');
    const btnBukaModal = document.getElementById('btnBukaModalLaporan');
    const btnPrint = document.getElementById('btnPrintLaporan');
    const laporanForm = document.getElementById('simpanLaporanForm');
    const laporanBody = document.getElementById('laporanTersimpanBody');
    const modalError = document.getElementById('laporanModalError');
    const modalSuccess = document.getElementById('laporanModalSuccess');

    startDateInput.value = '2026-01-01';
    endDateInput.value = '2026-12-31';
    let peminjamanChart = null;
    let ruanganChart = null;
    let daftarLaporanCache = [];
    let editingLaporanId = null;
    let statistikTerakhir = null;
    let logoImg = null;

    if (logoUrl) {
        logoImg = new Image();
        logoImg.src = logoUrl;
    }


    const formatRupiah = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.hidden = !msg;
    }

    function renderCharts(peminjaman, ruangan) {
        if (typeof Chart === 'undefined') return;
        const pjmEl = document.getElementById('peminjamanChart');
        const rngEl = document.getElementById('ruanganChart');
        if (!pjmEl || !rngEl) return;
        const ctxPjm = pjmEl.getContext('2d');
        if (peminjamanChart) peminjamanChart.destroy();
        peminjamanChart = new Chart(ctxPjm, {
            type: 'line',
            data: {
                labels: peminjaman?.labels || [],
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: peminjaman?.data || [],
                    borderColor: '#1265e2',
                    backgroundColor: 'rgba(18, 101, 226, 0.12)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
        const ctxRng = rngEl.getContext('2d');
        if (ruanganChart) ruanganChart.destroy();
        ruanganChart = new Chart(ctxRng, {
            type: 'bar',
            data: {
                labels: ruangan?.labels || [],
                datasets: [{
                    label: 'Total Peminjaman',
                    data: ruangan?.data || [],
                    backgroundColor: '#1265e2',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }

    async function loadStatistik() {
        showError('');
        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        periodeLabel.textContent = `${startDate} s/d ${endDate}`;
        try {
            const res = await fetch(
                `${dataUrl}?startDate=${encodeURIComponent(startDate)}&endDate=${encodeURIComponent(endDate)}`,
                { headers: { 'Accept': 'application/json' } }
            );
            const json = await res.json();
            if (!res.ok) {
                showError(json.message || 'Gagal memuat data statistik.');
                return;
            }
            const pjmData = json.peminjaman?.data || [];
            const totalPengajuan = pjmData.reduce((a, b) => a + Number(b || 0), 0);
            document.getElementById('statTotalPengajuan').textContent = totalPengajuan;
            document.getElementById('trenTotalAngka').textContent = totalPengajuan;
            document.getElementById('statTotalDikembalikan').textContent = json.ringkasan?.total_dikembalikan ?? 0;
            document.getElementById('statSedangOverdue').textContent = json.ringkasan?.sedang_overdue ?? 0;
            const totalDenda = json.denda?.total ?? 0;
            document.getElementById('statTotalDenda').textContent = formatRupiah(totalDenda);
            document.getElementById('ringkasanTotalDenda').textContent = formatRupiah(totalDenda);
            const daftarDenda = json.denda?.daftar || [];
            const tbody = document.getElementById('dendaBody');
            statistikTerakhir = json;
            if (!daftarDenda.length) {
                tbody.innerHTML = '<tr><td colspan="4" class="muted">Tidak ada denda pada periode ini.</td></tr>';
            } else {
                tbody.innerHTML = daftarDenda.map(row => `
                    <tr>
                        <td><span class="cell-title">${row.kode_objek_peminjaman ?? '-'}</span></td>
                        <td>${row.nama_peminjam ?? '-'}</td>
                        <td><strong>${formatRupiah(row.nominal_denda)}</strong></td>
                        <td>
                            <span class="status ${row.status_denda === 'L' ? 'returned' : 'overdue'}">
                                ${row.status_denda === 'L' ? 'Lunas' : 'Belum Lunas'}
                            </span>
                        </td>
                    </tr>
                `).join('');
            }
            renderCharts(json.peminjaman, json.ruangan);
        } catch (err) {
            showError('Terjadi kesalahan jaringan saat mengambil data.');
        }
    }

    function renderDaftarLaporan() {
        if (!daftarLaporanCache.length) {
            laporanBody.innerHTML = '<tr><td colspan="4" class="muted">Belum ada laporan tersimpan.</td></tr>';
            return;
        }
        laporanBody.innerHTML = daftarLaporanCache.map(item => {
            if (Number(editingLaporanId) === Number(item.id)) {
                return `
                    <tr>
                        <td>
                            <input type="text" id="editNama_${item.id}" class="field-control"
                                maxlength="100" value="${escapeHtml(item.nama_laporan)}" required />
                        </td>
                        <td>
                            <input type="date" id="editAwal_${item.id}" class="field-control"
                                value="${escapeHtml(item.tanggal_awal)}" required />
                        </td>
                        <td>
                            <input type="date" id="editAkhir_${item.id}" class="field-control"
                                value="${escapeHtml(item.tanggal_akhir)}" required />
                        </td>
                        <td>
                            <div class="inline-actions">
                                <button type="button" class="btn btn-primary btn-xs"
                                    onclick="window.__simpanEditLaporan(${item.id})">Simpan</button>
                                <button type="button" class="btn btn-light btn-xs"
                                    onclick="window.__batalEditLaporan()">Batal</button>
                            </div>
                        </td>
                    </tr>
                `;
            }
            return `
                <tr>
                    <td><span class="cell-title">${escapeHtml(item.nama_laporan)}</span></td>
                    <td>${escapeHtml(item.tanggal_awal)}</td>
                    <td>${escapeHtml(item.tanggal_akhir)}</td>
                    <td>
                        <div class="inline-actions">
                            <button type="button" class="btn btn-light btn-xs"
                                onclick="window.__terapkanPeriodeLaporan('${item.tanggal_awal}', '${item.tanggal_akhir}')">Pakai</button>
                            <button type="button" class="btn btn-light btn-xs"
                                onclick="window.__mulaiEditLaporan(${item.id})">Edit</button>
                            <button type="button" class="btn btn-light btn-xs" title="Unduh PDF" aria-label="Unduh PDF"
                                onclick="window.__unduhLaporan(${item.id})">Unduh</button>
                            <button type="button" class="btn btn-danger btn-xs"
                                onclick="window.__hapusLaporan(${item.id})">Hapus</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function printPdfLaporan(nama) {
        if (!statistikTerakhir) {
            showError('Data belum dimuat, coba lagi sebentar.');
            return;
        }
        if (!window.jspdf) {
            showError('Library PDF gagal dimuat.');
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ unit: 'mm', format: 'a4' });
        const pageW = doc.internal.pageSize.getWidth();
        const pageH = doc.internal.pageSize.getHeight();
        const margin = 14;
        const contentW = pageW - margin * 2;
        let y = 20;

        const startDate = startDateInput.value;
        const endDate = endDateInput.value;
        const d = statistikTerakhir;

        const ensureSpace = (needed) => {
            if (y + needed > pageH - 20) {
                doc.addPage();
                y = 20;
            }
        };

        const logoSize = 22; // mm
        if (logoImg && logoImg.complete && logoImg.naturalWidth) {
            try {
                const logoH = logoSize * (logoImg.naturalHeight / logoImg.naturalWidth);
                doc.addImage(logoImg, 'PNG', pageW - margin - logoSize, 12, logoSize, logoH);
            } catch (e) {
                console.warn('Logo gagal ditambahkan ke PDF:', e);
            }
        }

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(18);
        doc.text('Laporan Peminjaman', margin, y);
        y += 7;

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(10);
        doc.setTextColor(100);
        doc.text(`Periode: ${startDate} s/d ${endDate}`, margin, y);
        y += 5;
        doc.text(`Dicetak: ${new Date().toLocaleString('id-ID')}`, margin, y);
        doc.setTextColor(0);
        y += 4;

        doc.setDrawColor(18, 101, 226);
        doc.setLineWidth(0.6);
        doc.line(margin, y, pageW - margin, y);
        y += 8;

        const pjmData = d.peminjaman?.data || [];
        const totalPengajuan = pjmData.reduce((a, b) => a + Number(b || 0), 0);

        doc.autoTable({
            startY: y,
            margin: { left: margin, right: margin },
            head: [['Ringkasan', 'Nilai']],
            body: [
                ['Total Pengajuan', String(totalPengajuan)],
                ['Total Dikembalikan', String(d.ringkasan?.total_dikembalikan ?? 0)],
                ['Sedang Overdue', String(d.ringkasan?.sedang_overdue ?? 0)],
                ['Total Denda', formatRupiah(d.denda?.total ?? 0)],
            ],
            theme: 'grid',
            headStyles: { fillColor: [18, 101, 226] },
            columnStyles: { 1: { halign: 'right', fontStyle: 'bold' } },
        });
        y = doc.lastAutoTable.finalY + 10;

        const addChart = (chart, title) => {
            if (!chart) return;
            const img = chart.toBase64Image();
            const ratio = chart.canvas.height / chart.canvas.width;
            const w = contentW;
            const h = w * ratio;
            ensureSpace(h + 12);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(12);
            doc.text(title, margin, y);
            y += 4;
            doc.addImage(img, 'PNG', margin, y, w, h);
            y += h + 8;
        };
        addChart(peminjamanChart, 'Tren Peminjaman');
        addChart(ruanganChart, 'Peminjaman per Ruangan');

        ensureSpace(30);
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(12);
        doc.text('Daftar Denda', margin, y);
        y += 3;

    const daftarDenda = d.denda?.daftar || [];
    doc.autoTable({
        startY: y,
        margin: { left: margin, right: margin },
        head: [['Kode', 'Peminjam', 'Nominal', 'Status']],
        body: daftarDenda.length
            ? daftarDenda.map(r => [
                r.kode_objek_peminjaman ?? '-',
                r.nama_peminjam ?? '-',
                formatRupiah(r.nominal_denda),
                r.status_denda === 'L' ? 'Lunas' : 'Belum Lunas',
            ])
            : [[{ content: 'Tidak ada denda pada periode ini.', colSpan: 4,
                  styles: { halign: 'center', textColor: 120 } }]],
        theme: 'striped',
        headStyles: { fillColor: [18, 101, 226] },
        columnStyles: { 2: { halign: 'right' } },

        didParseCell: (data) => {
            if (data.section === 'body' && data.column.index === 3) {
                data.cell.styles.textColor =
                    data.cell.raw === 'Lunas' ? [22, 130, 70] : [200, 40, 40];
            }
        },
    });

    const totalPages = doc.getNumberOfPages();
    for (let i = 1; i <= totalPages; i++) {
        doc.setPage(i);
        doc.setFontSize(9);
        doc.setTextColor(130);
        doc.text(`Halaman ${i} dari ${totalPages}`, pageW / 2, pageH - 10, { align: 'center' });
    }

    const safeNama = typeof nama === 'string' ? nama.replace(/[\\/:*?"<>|]+/g, '').trim() : '';
    doc.save(`${safeNama || `laporan-peminjaman_${startDate}_${endDate}`}.pdf`);
}

    async function loadDaftarLaporan() {
        modalError.hidden = true;
        try {
            const res = await fetch(laporanUrl, { headers: { 'Accept': 'application/json' } });
            daftarLaporanCache = await res.json();
            renderDaftarLaporan();
        } catch (e) {
            modalError.textContent = 'Gagal memuat daftar laporan.';
            modalError.hidden = false;
        }
    }

    window.__mulaiEditLaporan = function (id) {
        modalError.hidden = true;
        modalSuccess.hidden = true;
        editingLaporanId = id;
        renderDaftarLaporan();
        document.getElementById(`editNama_${id}`)?.focus();
    };

    window.__batalEditLaporan = function () {
        modalError.hidden = true;
        editingLaporanId = null;
        renderDaftarLaporan();
    };

    window.__simpanEditLaporan = async function (id) {
        modalError.hidden = true;
        modalSuccess.hidden = true;
        const payload = {
            nama_laporan: document.getElementById(`editNama_${id}`)?.value.trim() || '',
            tanggal_awal: document.getElementById(`editAwal_${id}`)?.value || '',
            tanggal_akhir: document.getElementById(`editAkhir_${id}`)?.value || '',
        };
        try {
            const res = await fetch(`${laporanUrl}/${id}`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok) {
                modalError.textContent = json.message || 'Gagal memperbarui laporan.';
                modalError.hidden = false;
                return;
            }
            editingLaporanId = null;
            modalSuccess.textContent = 'Laporan berhasil diperbarui.';
            modalSuccess.hidden = false;
            await loadDaftarLaporan();
        } catch (e) {
            modalError.textContent = 'Terjadi kesalahan saat memperbarui laporan.';
            modalError.hidden = false;
        }
    };

    window.__terapkanPeriodeLaporan = function (awal, akhir) {
        startDateInput.value = awal;
        endDateInput.value = akhir;
        modalLayer.hidden = true;
        loadStatistik();
    };

    window.__unduhLaporan = async function (id) {
        const item = daftarLaporanCache.find(x => Number(x.id) === Number(id));
        if (!item) return;
        startDateInput.value = item.tanggal_awal;
        endDateInput.value = item.tanggal_akhir;
        await loadStatistik();
        printPdfLaporan(item.nama_laporan);
    };

    window.__hapusLaporan = async function (id) {
        try {
            await fetch(`${laporanUrl}/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            if (Number(editingLaporanId) === Number(id)) {
                editingLaporanId = null;
            }
            loadDaftarLaporan();
        } catch (e) { }
    };

    laporanForm.addEventListener('submit', async function (e) {
        e.preventDefault();
        modalError.hidden = true;
        modalSuccess.hidden = true;
        const payload = {
            nama_laporan: document.getElementById('namaLaporanInput').value,
            tanggal_awal: document.getElementById('tanggalAwalInput').value,
            tanggal_akhir: document.getElementById('tanggalAkhirInput').value,
        };
        try {
            const res = await fetch(laporanUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!res.ok) {
                modalError.textContent = json.message || 'Validasi gagal.';
                modalError.hidden = false;
                return;
            }
            laporanForm.reset();
            modalSuccess.textContent = 'Laporan berhasil disimpan.';
            modalSuccess.hidden = false;
            loadDaftarLaporan();
        } catch (err) {
            modalError.textContent = 'Gagal menyimpan laporan.';
            modalError.hidden = false;
        }
    });

    btnBukaModal.addEventListener('click', () => {
        editingLaporanId = null;
        document.getElementById('tanggalAwalInput').value = startDateInput.value;
        document.getElementById('tanggalAkhirInput').value = endDateInput.value;
        modalLayer.hidden = false;
        loadDaftarLaporan();
    });

    document.querySelectorAll('[data-action="close-modal"]').forEach(el => {
        el.addEventListener('click', () => { modalLayer.hidden = true; });
    });
    btnFilter.addEventListener('click', loadStatistik);
    btnPrint.addEventListener('click', printPdfLaporan);

    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('mobileBackdrop');
    if (menuToggle && sidebar && backdrop) {
        menuToggle.addEventListener('click', () => {
            const open = sidebar.classList.toggle('open');
            backdrop.hidden = !open;
            menuToggle.setAttribute('aria-expanded', String(open));
        });
        backdrop.addEventListener('click', () => {
            sidebar.classList.remove('open');
            backdrop.hidden = true;
            menuToggle.setAttribute('aria-expanded', 'false');
        });
    }
    renderIcons();
    loadStatistik();
})();
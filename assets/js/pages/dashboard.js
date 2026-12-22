(function(){const PJ=window.PJ;PJ.pages=PJ.pages||{};
PJ.pages.dashboard=()=>{
  const s=PJ.summary(), all=[...PJ.db.data.requests].sort((a,b)=>new Date(b.createdAt)-new Date(a.createdAt)),month=PJ.monthlyData();
  const data=[{label:'Tertunda',value:s.pending,color:'#f6bb66'},{label:'Disetujui',value:s.approved,color:'#5eaeff'},{label:'Dipinjam',value:s.borrowed,color:'#1559db'},{label:'Selesai',value:s.returned,color:'#60c3c3'},{label:'Lainnya',value:all.filter(r=>['rejected','canceled'].includes(r.status)).length,color:'#d4dfeb'}];
  const rows=all.slice(0,7).map(r=>`<tr><td><span class="cell-title">${PJ.e(r.id)}</span><div class="cell-subtitle">${PJ.date(r.createdAt,false)}</div></td><td>${PJ.userCell(PJ.user(r.userId))}</td><td>${PJ.assetCell(PJ.asset(r.assetId))}</td><td>${PJ.badge(PJ.status(r))}</td><td><button class="icon-btn" type="button" data-action="view-request" data-id="${PJ.e(r.id)}" title="Lihat pengajuan">${PJ.icon('eye')}</button></td></tr>`).join('');
  return `<div class="page-heading"><div><div class="eyebrow">RINGKASAN OPERASIONAL</div><h1>Dashboard</h1><p>Pantau inventaris, pengajuan, dan aktivitas peminjaman kampus hari ini.</p></div><div class="page-actions"><button class="btn btn-light" data-action="reset-demo" type="button">${PJ.icon('refresh')} Reset Data Demo</button></div></div>
  <section class="hero-panel"><div class="hero-copy"><div class="eyebrow">SELAMAT DATANG KEMBALI, ADMIN 👋</div><h2>Semua kebutuhan kampus,<br/>lebih mudah dengan Pinjemin.</h2><p>Kelola peminjaman barang dan ruangan dengan cepat, tercatat, dan terorganisasi dalam satu sistem.</p></div><div class="hero-brand-emblem" aria-hidden="true"><img src="assets/img/pinjemin-logo.png" alt=""/></div></section>
  <div class="stat-grid">
    ${stat('Aset / Ruangan Tersedia',s.assetsAvailable,'dari '+s.assetsTotal+' jenis aset tercatat','catalog','green')}
    ${stat('Total Pengajuan',s.requestsTotal,s.pending+' menunggu persetujuan','requests','orange')}
    ${stat('Sedang Dipinjam',s.borrowed,(s.overdue?s.overdue+' terlambat • ':'')+'belum dikembalikan','box','blue')}
    ${stat('Total Pengembalian',s.returned,'transaksi telah selesai','returns','purple')}
  </div>
  <div class="dashboard-columns">
    <section class="panel"><div class="panel-header"><div><h3>Tren Peminjaman Barang & Ruangan</h3><p>Jumlah pengajuan selama enam bulan terakhir</p></div><a class="panel-link" href="#reports">Lihat laporan ${PJ.icon('arrow-right')}</a></div><div class="chart-wrap">${PJ.barChart(month)}</div></section>
    <section class="panel"><div class="panel-header"><div><h3>Status Peminjaman</h3><p>Distribusi seluruh transaksi</p></div></div><div class="donut-wrap">${PJ.donut(data)}<div class="legend-stack">${data.filter(x=>x.value>0).map(x=>`<div class="legend-row"><span class="legend-text"><i class="legend-dot" style="background:${x.color}"></i>${x.label}</span><strong>${x.value}</strong></div>`).join('')}</div></div></section>
  </div>
  <section class="panel table-panel"><div class="panel-header"><div><h3>Riwayat Peminjaman Terbaru</h3><p>Aktivitas terakhir dari seluruh pengguna</p></div><a class="panel-link" href="#requests">Lihat semua ${PJ.icon('arrow-right')}</a></div><div class="table-scroller"><table class="data-table"><thead><tr><th>ID Pengajuan</th><th>Peminjam</th><th>Aset / Ruangan</th><th>Status</th><th>Detail</th></tr></thead><tbody>${rows||`<tr><td colspan="5">Belum ada data</td></tr>`}</tbody></table></div></section>`;
};
function stat(name,count,note,icon,color){return `<div class="stat-card"><div class="stat-card-top"><span class="stat-icon ${color}">${PJ.icon(icon)}</span><span class="stat-delta">Live data</span></div><p class="stat-title">${name}</p><div class="stat-value">${count}</div><p class="stat-note">${note}</p></div>`;}
})();

/* Utilitas tampilan, validasi jadwal, statistik, unggahan foto, dan ekspor. */
(function(){
  const PJ=window.PJ;
  const paths={
    dashboard:'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
    users:'<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
    catalog:'<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
    requests:'<path d="M9 12h6m-6 4h6M5 4h14a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/><path d="M8 2v4M16 2v4"/>',
    returns:'<path d="M3 10h12a6 6 0 0 1 0 12h-2"/><path d="m7 6-4 4 4 4M13 17l3 3-3 3"/><path d="M9 2h10a2 2 0 0 1 2 2v9"/>',
    reports:'<path d="M4 20V10M10 20V4M16 20v-8M22 20v-5"/><path d="M2 20h22"/>',
    menu:'<path d="M4 7h16M4 12h16M4 17h16"/>',bell:'<path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/>',
    'chevron-down':'<path d="m6 9 6 6 6-6"/>','arrow-right':'<path d="M5 12h14m-6-6 6 6-6 6"/>','chevron-right':'<path d="m9 18 6-6-6-6"/>',
    plus:'<path d="M12 5v14M5 12h14"/>',search:'<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
    edit:'<path d="m15 5 4 4M4 20l4-.8L19 8a2.12 2.12 0 0 0-3-3L5 16l-1 4Z"/>',trash:'<path d="M3 6h18M8 6V4h8v2M6 6l1 15h10l1-15M10 10v7M14 10v7"/>',
    eye:'<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
    'check-circle':'<circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/>',x:'<path d="M5 5 19 19M19 5 5 19"/>',
    check:'<path d="m4 12 5 5L20 6"/>','x-circle':'<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',
    box:'<path d="m12 2 9 5v10l-9 5-9-5V7l9-5Z"/><path d="m3 7 9 5 9-5m-9 5v10"/>',
    camera:'<path d="M3 7h4l2-3h6l2 3h4v13H3V7Z"/><circle cx="12" cy="13" r="4"/>',
    laptop:'<rect x="4" y="4" width="16" height="12" rx="1"/><path d="M2 20h20l-2-4H4l-2 4Z"/>',
    building:'<rect x="4" y="2" width="16" height="20" rx="1"/><path d="M9 22v-5h6v5M8 7h2m4 0h2M8 12h2m4 0h2"/>',
    mic:'<rect x="9" y="2" width="6" height="13" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2M12 19v3m-4 0h8"/>',
    volume:'<path d="M3 9h4l5-4v14l-5-4H3V9Zm13 0a5 5 0 0 1 0 6m2-9a9 9 0 0 1 0 12"/>',
    package:'<path d="m12 2 9 5-9 5-9-5 9-5Zm-9 5v10l9 5 9-5V7m-9 5v10"/>',
    calendar:'<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6M17 2v6M3 11h18"/>',
    clock:'<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    trend:'<path d="m3 17 7-7 5 5 6-8M16 7h5v5"/>',
    alert:'<path d="m10 3-8 15a2 2 0 0 0 2 3h16a2 2 0 0 0 2-3L14 3a2 2 0 0 0-4 0ZM12 9v5m0 3h.01"/>',
    sparkles:'<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8L12 3ZM19 16l.9 2.1L22 19l-2.1.9L19 22l-.9-2.1L16 19l2.1-.9L19 16Z"/>',
    info:'<circle cx="12" cy="12" r="9"/><path d="M12 10v6m0-10h.01"/>',
    upload:'<path d="M12 16V3m-5 5 5-5 5 5M4 16v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4"/>',
    download:'<path d="M12 3v13m-5-5 5 5 5-5M4 17v4h16v-4"/>',
    refresh:'<path d="M20 11a8 8 0 1 0-2 6m2 4v-6h-6"/>',
    filter:'<path d="M3 4h18l-7 8v8l-4-2v-6L3 4Z"/>',
    shield:'<path d="m12 2 9 4v6c0 5-4 8-9 10-5-2-9-5-9-10V6l9-4Z"/><path d="m8 12 3 3 5-6"/>',
    file:'<path d="M5 2h9l5 5v15H5V2Z"/><path d="M14 2v6h5M8 13h8m-8 4h8"/>',
    print:'<path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-4a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v4a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v8H7v-8Z"/>',
    logout:'<path d="M9 3H4v18h5M12 16l4-4-4-4m4 4H7"/>',
  };
  PJ.icon=(name)=>`<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths[name]||paths.box}</svg>`;
  PJ.mountIcons=(scope=document)=>{scope.querySelectorAll('[data-icon]').forEach(el=>{el.innerHTML=PJ.icon(el.dataset.icon);});};
  PJ.e=(v)=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  PJ.date=(value,includeTime=true)=>{if(!value)return '—';const d=new Date(value);if(Number.isNaN(+d))return '—';const opts={day:'2-digit',month:'short',year:'numeric',...(includeTime?{hour:'2-digit',minute:'2-digit'}:{})};return new Intl.DateTimeFormat('id-ID',opts).format(d).replace(' pukul',' •');};
  PJ.dateInput=(offset=0,hour=9)=>PJ.day(offset,hour);
  PJ.money=n=>new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0}).format(Number(n)||0);
  PJ.initial=(name)=>String(name||'?').split(' ').slice(0,2).map(s=>s[0]).join('').toUpperCase();
  PJ.user=(id)=>PJ.db.data.users.find(u=>u.id===id);
  PJ.asset=(id)=>PJ.db.data.assets.find(a=>a.id===id);
  PJ.req=(id)=>PJ.db.data.requests.find(r=>r.id===id);
  PJ.overdue=(r)=>r.status==='borrowed'&&new Date(r.due).getTime()<Date.now();
  PJ.status=(r)=>PJ.overdue(r)?'overdue':r.status;
  PJ.statusLabels={pending:'Tertunda',approved:'Disetujui',borrowed:'Dipinjam',returned:'Dikembalikan',rejected:'Ditolak',canceled:'Dibatalkan',overdue:'Terlambat',active:'Aktif',inactive:'Nonaktif',available:'Tersedia',maintenance:'Perawatan',damaged:'Rusak'};
  PJ.badge=(status)=>`<span class="status ${PJ.e(status)}">${PJ.e(PJ.statusLabels[status]||status)}</span>`;
  PJ.assetIcon=a=>a.kind==='ruangan'?'building':a.category==='Multimedia'?(a.name.toLowerCase().includes('kamera')?'camera':'package'):a.category==='Audio'?(a.name.toLowerCase().includes('microphone')?'mic':'volume'):a.name.toLowerCase().includes('laptop')?'laptop':a.category==='Elektronik'?'box':'package';
  PJ.assetColor=a=>a.kind==='ruangan'?'blue':a.category==='Multimedia'?'purple':a.category==='Audio'?'yellow':'';
  PJ.thumb=(a,size='sm')=>{if(!a)return `<span class="asset-thumb">${PJ.icon('package')}</span>`;return `<span class="asset-thumb ${PJ.assetColor(a)}">${a.photo?`<img src="${a.photo}" alt="">`:PJ.icon(PJ.assetIcon(a))}</span>`;};
  PJ.userCell=(u)=>u?`<div class="cell-flex"><span class="user-avatar ${u.role==='Staff'?'blue':u.role==='Admin'?'purple':''}">${PJ.e(PJ.initial(u.name))}</span><div><div class="cell-title">${PJ.e(u.name)}</div><div class="cell-subtitle">${PJ.e(u.npm)}</div></div></div>`:`<span class="muted">Pengguna dihapus</span>`;
  PJ.assetCell=(a)=>a?`<div class="cell-flex">${PJ.thumb(a)}<div><div class="cell-title">${PJ.e(a.name)}</div><div class="cell-subtitle">${PJ.e(a.code)}</div></div></div>`:`<span class="muted">Aset dihapus</span>`;
  PJ.empty=(title='Data tidak ditemukan',desc='Coba ubah filter atau tambahkan data baru.')=>`<div class="empty-state"><span class="empty-icon">${PJ.icon('search')}</span><h4>${PJ.e(title)}</h4><p>${PJ.e(desc)}</p></div>`;
  PJ.availableQty=(asset,start=PJ.day(0,0),end=PJ.day(0,23,59),exceptId='')=>{
    if(!asset||asset.condition!=='baik')return 0;
    const s=+new Date(start),e=+new Date(end);
    const occupied=PJ.db.data.requests.filter(r=>r.id!==exceptId&&r.assetId===asset.id&&['approved','borrowed'].includes(r.status)).filter(r=>{
      const rs=+new Date(r.start), re=r.status==='borrowed'?Math.max(+new Date(r.due),Date.now()+365*86400000):+new Date(r.due);
      return rs<e&&re>s;
    }).reduce((sum,r)=>sum+Number(r.qty||1),0);
    return Math.max(0,Number(asset.stock)-occupied);
  };
  PJ.summary=()=>{
    const requests=PJ.db.data.requests,assets=PJ.db.data.assets;
    return {assetsAvailable:assets.filter(a=>PJ.availableQty(a)>0).length,assetsTotal:assets.length,unitsAvailable:assets.reduce((sum,a)=>sum+PJ.availableQty(a),0),pending:requests.filter(r=>r.status==='pending').length,approved:requests.filter(r=>r.status==='approved').length,borrowed:requests.filter(r=>r.status==='borrowed').length,overdue:requests.filter(r=>PJ.overdue(r)).length,returned:requests.filter(r=>r.status==='returned').length,requestsTotal:requests.length};
  };
  PJ.monthlyData=(months=6,transactions=PJ.db.data.requests)=>{const arr=[];const today=new Date();for(let i=months-1;i>=0;i--){const d=new Date(today.getFullYear(),today.getMonth()-i,1);const m=d.getMonth(),y=d.getFullYear();arr.push({label:new Intl.DateTimeFormat('id-ID',{month:'short'}).format(d),year:y,month:m,count:transactions.filter(r=>{const x=new Date(r.createdAt||r.start);return x.getMonth()===m&&x.getFullYear()===y;}).length});}return arr;};
  PJ.barChart=(values,opts={})=>{
    const width=610,height=220,left=29,right=15,top=20,bottom=30,plotW=width-left-right,plotH=height-top-bottom;
    const max=Math.max(4,Math.ceil(Math.max(...values.map(x=>x.count),1)/4)*4),ticks=4;
    let svg='';for(let i=0;i<=ticks;i++){const n=max*i/ticks,y=top+plotH-n/max*plotH;svg+=`<line class="chart-line" x1="${left}" y1="${y}" x2="${width-right}" y2="${y}"/><text class="chart-label" x="${left-9}" y="${y+4}" text-anchor="end">${Number.isInteger(n)?n:n.toFixed(1)}</text>`;}
    const slot=plotW/Math.max(values.length,1),barW=Math.min(47,slot*.55);
    values.forEach((v,i)=>{const x=left+i*slot+(slot-barW)/2,h=(v.count/max)*plotH,y=top+plotH-h;svg+=`<rect class="chart-bar ${i===values.length-1?'active':''}" x="${x}" y="${y}" width="${barW}" height="${Math.max(0,h)}" rx="5"><title>${PJ.e(v.label)}: ${v.count} pengajuan</title></rect><text class="chart-label bold" x="${x+barW/2}" y="${height-7}" text-anchor="middle">${PJ.e(v.label)}</text>`;});
    return `<svg class="chart-svg" viewBox="0 0 ${width} ${height}" role="img" aria-label="Tren pengajuan: ${values.map(v=>v.label+' '+v.count).join(', ')}">${svg}</svg>`;
  };
  PJ.donut=(entries)=>{
    const sum=Math.max(1,entries.reduce((s,x)=>s+x.value,0)),radius=56,circ=2*Math.PI*radius;let offset=0;
    const circles=entries.map(v=>{const len=v.value/sum*circ,elem=`<circle cx="85" cy="85" r="${radius}" fill="none" stroke="${v.color}" stroke-width="20" stroke-dasharray="${len} ${circ-len}" stroke-dashoffset="${-offset}" transform="rotate(-90 85 85)"/>`;offset+=len;return elem;}).join('');
    return `<svg class="donut" viewBox="0 0 170 170" role="img" aria-label="Komposisi status peminjaman"><circle cx="85" cy="85" r="56" stroke="#edf1ef" stroke-width="20" fill="none"/>${circles}<text x="85" y="84" text-anchor="middle" font-size="27" font-weight="800" fill="#24443c">${entries.reduce((s,x)=>s+x.value,0)}</text><text x="85" y="102" text-anchor="middle" font-size="10" fill="#95aaa4">Total</text></svg>`;
  };
  PJ.photoFromInput=async(input,existing='')=>{
    if(!input?.files?.length)return existing;
    const file=input.files[0];if(!file.type.startsWith('image/'))throw Error('Unggah file gambar JPG, PNG atau WebP.');if(file.size>8*1024*1024)throw Error('Ukuran foto maksimal 8 MB.');
    const raw=await new Promise((resolve,reject)=>{const reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=()=>reject(Error('Gagal membaca gambar.'));reader.readAsDataURL(file);});
    return await new Promise((resolve,reject)=>{const img=new Image();img.onload=()=>{const scale=Math.min(1,800/img.width,800/img.height);const canvas=document.createElement('canvas');canvas.width=Math.max(1,Math.round(img.width*scale));canvas.height=Math.max(1,Math.round(img.height*scale));canvas.getContext('2d').drawImage(img,0,0,canvas.width,canvas.height);resolve(canvas.toDataURL('image/jpeg',.66));};img.onerror=()=>reject(Error('Gambar tidak dapat dibaca.'));img.src=raw;});
  };
  PJ.toCSV=(rows,fileName)=>{if(!rows.length){PJ.toast('Belum ada data untuk diekspor.','error');return;}const q=x=>'"'+String(x??'').replace(/"/g,'""')+'"';const content='\ufeff'+rows.map(row=>row.map(q).join(',')).join('\r\n');const blob=new Blob([content],{type:'text/csv;charset=utf-8;'});const url=URL.createObjectURL(blob);const a=document.createElement('a');a.href=url;a.download=fileName;document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),1000);PJ.toast('File CSV berhasil dibuat.');};
  PJ.timeNowInput=()=>{const d=new Date();const pad=n=>String(n).padStart(2,'0');return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;};
})();

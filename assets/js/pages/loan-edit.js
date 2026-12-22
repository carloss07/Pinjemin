/* Editor informasi peminjaman dari halaman Pengembalian. */
(function(){
  const PJ=window.PJ;
  PJ.forms=PJ.forms||{};
  PJ.handlers=PJ.handlers||{};

  PJ.forms.editReturnLoan=(id)=>{
    const r=PJ.req(id),user=PJ.user(r?.userId),asset=PJ.asset(r?.assetId);
    if(!r||!user||!asset||!['pending','approved','borrowed'].includes(r.status))return PJ.toast('Transaksi tidak dapat diedit pada status ini.','error');
    const locked=r.status==='borrowed';
    const selectable=PJ.db.data.assets.filter(a=>a.condition==='baik'||a.id===r.assetId);
    const photoField=!locked?`<div class="form-group full" id="loanEditAssetPhotoGroup" ${asset.kind==='barang'?'':'hidden'}>
      <label class="form-label">Foto Barang yang Dipinjam <span class="req-star">*</span></label>
      <div class="file-upload">${PJ.icon('camera')}<div style="flex:1"><strong>Foto barang saat pengajuan</strong><small>Wajib untuk barang • opsional tidak berlaku untuk ruangan • maks. 8 MB</small><input type="file" name="assetPhoto" accept="image/png,image/jpeg,image/webp" ${asset.kind==='barang'&&!r.assetPhoto?'required':''}></div></div>
      <div id="loanEditSavedPhoto" ${r.assetPhoto&&asset.kind==='barang'?'':'hidden'}>${r.assetPhoto?`<img src="${r.assetPhoto}" alt="Foto barang tersimpan" class="evidence-preview"/>`:''}<p class="form-hint">Foto tersimpan. Pilih file baru untuk menggantinya.</p></div>
    </div>`:'';
    PJ.openModal('Edit Informasi Peminjaman',`<form id="loanEditForm" data-submit="save-return-loan-edit" data-id="${PJ.e(id)}" data-original-asset="${PJ.e(r.assetId)}" data-has-asset-photo="${r.assetPhoto?'1':'0'}">
      <div class="hint-box"><strong>${PJ.e(r.id)}</strong> · ${PJ.e(user.name)} (${PJ.e(user.npm)})<br>${locked?'Barang sudah diserahkan. Aset, jumlah, dan waktu mulai dikunci; admin dapat memperpanjang batas pengembalian dan memperbarui keperluan.':'Barang belum diserahkan. Admin dapat menyesuaikan aset, jumlah, periode, dan keperluan.'}</div>
      <div class="form-grid mt-20">
        <div class="form-group full"><label class="form-label">Akun Peminjam</label><input class="field-control" value="${PJ.e(user.name)} · ${PJ.e(user.npm)}" readonly></div>
        <div class="form-group full"><label class="form-label">Barang / Ruangan <span class="req-star">*</span></label>${locked?`<input class="field-control" value="${PJ.e(asset.name)}" readonly><input type="hidden" name="assetId" value="${PJ.e(asset.id)}">`:`<select class="field-control" name="assetId" required>${selectable.map(a=>`<option value="${PJ.e(a.id)}" ${a.id===asset.id?'selected':''}>${PJ.e(a.name)} · ${a.kind==='ruangan'?'Ruangan':'Barang'}</option>`).join('')}</select>`}</div>
        <div class="form-group"><label class="form-label">Mulai Pinjam <span class="req-star">*</span></label><input class="field-control" type="datetime-local" name="start" value="${PJ.e(r.start)}" ${locked?'readonly':''} required></div>
        <div class="form-group"><label class="form-label">Batas Pengembalian <span class="req-star">*</span></label><input class="field-control" type="datetime-local" name="due" value="${PJ.e(r.due)}" required></div>
        <div class="form-group full"><label class="form-label">Jumlah <span class="req-star">*</span></label><input class="field-control" type="number" name="qty" value="${r.qty}" min="1" step="1" ${locked?'readonly':''} required></div>
        <div class="form-group full"><div class="hint-box" id="loanEditAvailability">${PJ.availabilityText(r.assetId,r.start,r.due,id)}</div></div>
        <div class="form-group full"><label class="form-label">Keperluan / Catatan Peminjaman</label><textarea class="field-control textarea" name="notes" maxlength="400">${PJ.e(r.notes||'')}</textarea></div>
        ${photoField}
      </div>
      <div class="form-actions"><button type="button" class="btn btn-light" data-action="close-modal">Batal</button><button type="submit" class="btn btn-primary">${PJ.icon('check')} Simpan Perubahan</button></div>
    </form>`,'PEMBARUAN TRANSAKSI');
  };
  PJ.syncLoanEditPhoto=()=>{
    const form=document.getElementById('loanEditForm');if(!form||!form.elements.assetPhoto)return;
    const asset=PJ.asset(form.elements.assetId.value),barang=asset?.kind==='barang';
    const samePhoto=form.dataset.hasAssetPhoto==='1'&&form.dataset.originalAsset===asset?.id;
    document.getElementById('loanEditAssetPhotoGroup').hidden=!barang;
    form.elements.assetPhoto.required=barang&&!samePhoto;
    const preview=document.getElementById('loanEditSavedPhoto');if(preview)preview.hidden=!barang||!samePhoto;
  };
  PJ.updateLoanEditFeedback=()=>{
    const form=document.getElementById('loanEditForm');if(!form)return;
    const a=form.elements.assetId.value,start=form.elements.start.value,due=form.elements.due.value;
    const box=document.getElementById('loanEditAvailability');
    const count=PJ.availableQty(PJ.asset(a),start,due,form.dataset.id);
    box.textContent=PJ.availabilityText(a,start,due,form.dataset.id);
    box.style.color=count>0?'#155a9b':'#c45e39';
  };
  PJ.handlers['save-return-loan-edit']=async(form)=>{
    const r=PJ.req(form.dataset.id);if(!r||!['pending','approved','borrowed'].includes(r.status))throw Error('Status transaksi sudah berubah; pembaruan tidak dapat disimpan.');
    const locked=r.status==='borrowed';
    const asset=PJ.asset(form.elements.assetId.value),start=locked?r.start:form.elements.start.value,due=form.elements.due.value;
    const qty=locked?r.qty:Number(form.elements.qty.value),notes=form.elements.notes.value.trim();
    if(!asset||asset.condition!=='baik')throw Error('Aset tidak tersedia.');
    if(!Number.isFinite(+new Date(start))||!Number.isFinite(+new Date(due))||+new Date(due)<=+new Date(start))throw Error('Batas pengembalian harus setelah waktu mulai pinjam.');
    if(locked&&due!==r.due&&+new Date(due)<=Date.now())throw Error('Batas pengembalian baru harus berada di masa depan.');
    if(!Number.isInteger(qty)||qty<1||qty>asset.stock)throw Error('Jumlah peminjaman tidak valid atau melebihi stok.');
    if(asset.kind==='ruangan'&&qty!==1)throw Error('Peminjaman ruangan harus berjumlah 1.');
    if(PJ.availableQty(asset,start,due,r.id)<qty)throw Error('Aset tidak mencukupi atau berbenturan dengan jadwal peminjaman lain.');
    let assetPhoto=r.assetPhoto||'';
    if(!locked){
      assetPhoto=asset.kind==='barang'?await PJ.photoFromInput(form.elements.assetPhoto,asset.id===r.assetId?assetPhoto:''):'';
      if(asset.kind==='barang'&&!assetPhoto)throw Error('Foto barang yang dipinjam wajib dilampirkan.');
    }
    Object.assign(r,{assetId:locked?r.assetId:asset.id,start,due,qty,notes,assetPhoto});
    PJ.commit('Informasi peminjaman berhasil diperbarui.');
  };
})();

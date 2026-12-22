/* Data dan penyimpanan: demo frontend, bukan database sungguhan. */
(function(){
  const PJ = window.PJ = window.PJ || {};
  const KEY = 'pinjemin_frontend_v1';
  const day = (offset, hour=9, minute=0) => {
    const d = new Date(); d.setDate(d.getDate()+offset); d.setHours(hour,minute,0,0);
    const p=n=>String(n).padStart(2,'0');
    return `${d.getFullYear()}-${p(d.getMonth()+1)}-${p(d.getDate())}T${p(d.getHours())}:${p(d.getMinutes())}`;
  };
  function seed(){
    const users=[
      {id:'U001',name:'Aditya Pratama',npm:'2531001',email:'aditya@mahasiswa.ac.id',phone:'081234560001',role:'Mahasiswa',major:'Sistem Informasi',status:'active'},
      {id:'U002',name:'Carly Oktaviana',npm:'2531134',email:'carly@mahasiswa.ac.id',phone:'081234560002',role:'Mahasiswa',major:'Sistem Informasi',status:'active'},
      {id:'U003',name:'Khelvin Saputra',npm:'2531002',email:'khelvin@mahasiswa.ac.id',phone:'081234560003',role:'Mahasiswa',major:'Sistem Informasi',status:'active'},
      {id:'U004',name:'Nadia Putri',npm:'2531048',email:'nadia@mahasiswa.ac.id',phone:'081234560004',role:'Mahasiswa',major:'Manajemen',status:'active'},
      {id:'U005',name:'Rizky Ramadhan',npm:'2531092',email:'rizky@mahasiswa.ac.id',phone:'081234560005',role:'Mahasiswa',major:'Teknik Informatika',status:'active'},
      {id:'U006',name:'Fira Maharani',npm:'2531060',email:'fira@mahasiswa.ac.id',phone:'081234560006',role:'Mahasiswa',major:'Akuntansi',status:'active'},
      {id:'U007',name:'Dimas Saputra',npm:'2531111',email:'dimas@mahasiswa.ac.id',phone:'081234560007',role:'Mahasiswa',major:'Teknik Informatika',status:'inactive'},
      {id:'U008',name:'Budi Hartono',npm:'STF001',email:'budi@kampus.ac.id',phone:'081234560008',role:'Staff',major:'BAAK',status:'active'},
      {id:'U009',name:'Sinta Amelia',npm:'2531023',email:'sinta@mahasiswa.ac.id',phone:'081234560009',role:'Mahasiswa',major:'Sistem Informasi',status:'active'},
      {id:'U010',name:'Rani Wulandari',npm:'ADM002',email:'rani@kampus.ac.id',phone:'081234560010',role:'Admin',major:'Administrasi',status:'active'}
    ];
    const assets=[
      {id:'A001',code:'AST-001',name:'Proyektor Epson EB-X06',category:'Elektronik',kind:'barang',stock:5,condition:'baik',location:'Gudang Multimedia',description:'Proyektor XGA 3.600 lumens, termasuk kabel HDMI dan remote.',photo:''},
      {id:'A002',code:'AST-002',name:'Kamera Canon EOS 200D',category:'Multimedia',kind:'barang',stock:3,condition:'baik',location:'Laboratorium Multimedia',description:'DSLR dengan lensa kit 18–55 mm dan tas pelindung.',photo:''},
      {id:'A003',code:'AST-003',name:'Laptop ASUS Vivobook',category:'Elektronik',kind:'barang',stock:6,condition:'baik',location:'Laboratorium Komputer',description:'Laptop untuk kegiatan akademik dan presentasi.',photo:''},
      {id:'A004',code:'AST-004',name:'Ruang Meeting A-201',category:'Ruangan',kind:'ruangan',stock:1,condition:'baik',location:'Gedung A Lantai 2',description:'Kapasitas 20 orang, smart TV, AC dan meja rapat.',photo:''},
      {id:'A005',code:'AST-005',name:'Ruang Seminar B-301',category:'Ruangan',kind:'ruangan',stock:1,condition:'baik',location:'Gedung B Lantai 3',description:'Ruang kegiatan dengan kapasitas sekitar 80 orang.',photo:''},
      {id:'A006',code:'AST-006',name:'Microphone Wireless',category:'Audio',kind:'barang',stock:8,condition:'baik',location:'Gudang Multimedia',description:'Mikrofon nirkabel beserta receiver dan baterai.',photo:''},
      {id:'A007',code:'AST-007',name:'Speaker Portable JBL',category:'Audio',kind:'barang',stock:4,condition:'baik',location:'Gudang Multimedia',description:'Speaker aktif untuk presentasi dan acara kecil.',photo:''},
      {id:'A008',code:'AST-008',name:'Tripod Kamera',category:'Multimedia',kind:'barang',stock:7,condition:'baik',location:'Laboratorium Multimedia',description:'Tripod aluminium tinggi maksimal 160 cm.',photo:''},
      {id:'A009',code:'AST-009',name:'Ruang Kelas C-105',category:'Ruangan',kind:'ruangan',stock:1,condition:'baik',location:'Gedung C Lantai 1',description:'Kapasitas 35 peserta dengan layar proyektor.',photo:''},
      {id:'A010',code:'AST-010',name:'Whiteboard Portable',category:'Perlengkapan',kind:'barang',stock:5,condition:'baik',location:'Gudang Umum',description:'Papan tulis portabel dengan roda dan pengunci.',photo:''},
      {id:'A011',code:'AST-011',name:'Lighting Studio LED',category:'Multimedia',kind:'barang',stock:2,condition:'maintenance',location:'Laboratorium Multimedia',description:'Lampu studio dengan pengaturan temperatur warna, dalam perawatan.',photo:''},
      {id:'A012',code:'AST-012',name:'Kursi Lipat Acara',category:'Perlengkapan',kind:'barang',stock:30,condition:'baik',location:'Gudang Umum',description:'Kursi untuk seminar, pelatihan dan kegiatan kampus.',photo:''}
    ];
    const req=(id,userId,assetId,start,due,qty,status,extras={})=>({id,userId,assetId,start:day(start),due:day(due),qty,status,identityPhoto:'',notes:'Kegiatan akademik kampus',rejectionReason:'',handoverPhoto:'',createdAt:day(Math.min(start-2,0)),...extras});
    const requests=[
      req('PJM-1001','U001','A001',-2,2,1,'borrowed',{handoverPhoto:'',createdAt:day(-4)}),
      req('PJM-1002','U002','A004',1,1,1,'approved',{start:day(1,10),due:day(1,13)}),
      req('PJM-1003','U003','A002',-1,3,1,'borrowed',{createdAt:day(-3)}),
      req('PJM-1004','U004','A003',2,4,2,'pending',{createdAt:day(-1)}),
      req('PJM-1005','U005','A005',3,3,1,'pending',{start:day(3,9),due:day(3,15)}),
      req('PJM-1006','U006','A006',-7,-4,2,'returned',{returnInfo:{date:day(-4,11),condition:'baik',fine:0,notes:'Dikembalikan lengkap',photo:''}}),
      req('PJM-1007','U009','A007',-15,-12,1,'returned',{returnInfo:{date:day(-12,14),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1008','U002','A009',-18,-18,1,'rejected',{rejectionReason:'Ruangan sedang digunakan untuk kegiatan fakultas.'}),
      req('PJM-1009','U001','A003',-32,-29,1,'returned',{returnInfo:{date:day(-29,11),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1010','U003','A010',-47,-45,1,'returned',{returnInfo:{date:day(-45,15),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1011','U004','A001',-65,-63,1,'returned',{returnInfo:{date:day(-63,13),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1012','U005','A002',-85,-83,1,'returned',{returnInfo:{date:day(-83,10),condition:'baik',fine:25000,notes:'Terlambat pengembalian',photo:''}}),
      req('PJM-1013','U006','A006',-108,-104,2,'returned',{returnInfo:{date:day(-104,11),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1014','U009','A004',-136,-136,1,'returned',{start:day(-136,8),due:day(-136,12),returnInfo:{date:day(-136,12),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1015','U002','A008',-165,-163,1,'returned',{returnInfo:{date:day(-163,13),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1016','U001','A007',-189,-185,1,'returned',{returnInfo:{date:day(-185,12),condition:'baik',fine:0,notes:'',photo:''}}),
      req('PJM-1017','U005','A010',-4,-1,1,'borrowed',{createdAt:day(-5),handoverPhoto:''}),
      req('PJM-1018','U004','A006',4,5,1,'canceled',{createdAt:day(-1)})
    ];
    return {users,assets,requests,version:1};
  }
  function read(){try{const s=localStorage.getItem(KEY);if(s){const data=JSON.parse(s);if(data&&Array.isArray(data.users)&&Array.isArray(data.assets)&&Array.isArray(data.requests))return data;}}catch(e){console.warn('Storage tidak tersedia',e)}return seed();}
  PJ.db={key:KEY,data:read(),save(){try{localStorage.setItem(KEY,JSON.stringify(this.data));return true;}catch(e){PJ.toast?.('Penyimpanan browser penuh. Kurangi ukuran foto atau hapus data demo.','error');return false;}},reset(){this.data=seed();this.save();},uid(prefix){const list=prefix==='U'?this.data.users:prefix==='A'?this.data.assets:this.data.requests;let max=0;for(const obj of list){const match=(obj.id||'').match(/(\d+)$/);if(match) max=Math.max(max,Number(match[1]));}return prefix==='PJM'?`PJM-${max+1}`:`${prefix}${String(max+1).padStart(3,'0')}`;}};
  PJ.day=day;
})();

/* ===== DATA PRODUK =====
   Ganti isi file ini dengan data dari server/API supplier Anda.
   Untuk menambah kategori baru, tambahkan satu blok di daftar CATS. */
const OPS = ['Telkomsel','Indosat','XL','Axis','Tri','Smartfren'];

const paket = [
  {label:'3 GB / 30 hari',  price:25000}, {label:'8 GB / 30 hari',  price:45000},
  {label:'15 GB / 30 hari', price:70000}, {label:'30 GB / 30 hari', price:110000}
];

// Membuat daftar nominal dari angka, harga = nominal + biaya admin
const nominal = (list, fee = 1500) => list.map(a => ({label: fmt(a), price: a + fee}));

const CATS = [
  {id:'pulsa', name:'Pulsa', icon:'phone', color:'#0f766e', bg:'#e6f4f1',
   provLabel:'Pilih operator', inputLabel:'Nomor HP', ph:'08xx xxxx xxxx', hint:'Contoh: 081234567890', min:10, max:14,
   providers:OPS, items:() => nominal([5000,10000,20000,25000,50000,100000])},

  {id:'data', name:'Paket Data', icon:'wifi', color:'#2563eb', bg:'#e8effd',
   provLabel:'Pilih operator', inputLabel:'Nomor HP', ph:'08xx xxxx xxxx', hint:'Contoh: 081234567890', min:10, max:14,
   providers:OPS, items:() => paket},

  {id:'pln', name:'Token PLN', icon:'lightning-charge-fill', color:'#d97706', bg:'#fdf1dc',
   provLabel:'', inputLabel:'Nomor meter / ID pelanggan', ph:'11-12 digit', hint:'Ada di meteran atau struk token sebelumnya.', min:11, max:12,
   providers:['PLN Prabayar'], items:() => nominal([20000,50000,100000,200000,500000], 2500)},

  {id:'game', name:'Voucher Game', icon:'controller', color:'#7c3aed', bg:'#efe8fc',
   provLabel:'Pilih game', inputLabel:'User ID', ph:'Masukkan User ID', hint:'Cek User ID di profil game Anda.', min:5, max:16,
   providers:['Mobile Legends','Free Fire','PUBG Mobile','Genshin Impact'],
   items: p => ({
     'Mobile Legends':[['86 Diamond',22000],['172 Diamond',44000],['257 Diamond',66000],['344 Diamond',88000]],
     'Free Fire':[['70 Diamond',10500],['140 Diamond',21000],['355 Diamond',52000],['720 Diamond',104000]],
     'PUBG Mobile':[['60 UC',15000],['325 UC',78000],['660 UC',155000],['1800 UC',390000]],
     'Genshin Impact':[['60 Genesis Crystal',16000],['330 Genesis Crystal',79000],['1090 Genesis Crystal',249000]]
   }[p].map(([label, price]) => ({label, price})))},

  {id:'ewallet', name:'E-Wallet', icon:'wallet2', color:'#db2777', bg:'#fce8f1',
   provLabel:'Pilih e-wallet', inputLabel:'Nomor HP e-wallet', ph:'08xx xxxx xxxx', hint:'Nomor yang terdaftar di aplikasi e-wallet.', min:10, max:14,
   providers:['GoPay','OVO','DANA','ShopeePay'], items:() => nominal([20000,50000,100000,200000], 1000)},

  {id:'soon', name:'Tagihan', icon:'receipt', color:'#6b7f7a', bg:'#eef2f1', soon:true}
];

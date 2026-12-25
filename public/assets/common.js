/* ===== FUNGSI BERSAMA: dipakai semua halaman ===== */

// Singkatan untuk mengambil elemen berdasarkan id:  $('btnBayar')
const $ = id => document.getElementById(id);

// Format angka: 21500 -> "21.500"  dan  "Rp 21.500"
const fmt = n => n.toLocaleString('id-ID');
const rp  = n => 'Rp ' + fmt(n);

// Mengamankan teks sebelum dimasukkan ke innerHTML
const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

/* ===== PENYIMPANAN PESANAN =====
   Demo: disimpan di localStorage browser pembeli.
   Di produksi, fungsi-fungsi di bawah ini diganti panggilan ke backend (fetch ke API). */
const KEY = 'isipulsa_orders';
const loadOrders = () => { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
const saveOrders = list => { try { localStorage.setItem(KEY, JSON.stringify(list)); } catch (e) {} };

const newCode = () => 'TRX-' + Array.from({length: 6},
  () => 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'[Math.floor(Math.random() * 32)]).join('');

// Mencari pesanan: kode DAN nomor tujuan harus cocok
function findOrder(code, target){
  return loadOrders().find(o => o.code === String(code).trim().toUpperCase() && o.target === String(target).replace(/\D/g, ''));
}

// Alamat halaman status untuk satu pesanan
const statusUrl = o => 'status.html?kode=' + encodeURIComponent(o.code) + '&nomor=' + encodeURIComponent(o.target);

/* Status simulasi: 'processing' selama 8 detik, lalu 'success'.
   Di produksi, status datang dari server (webhook payment gateway + supplier). */
const statusOf = o => Date.now() - o.time < 8000 ? 'processing' : 'success';

// Warna dan teks badge untuk tiap status
const BADGE = {
  processing: ['text-bg-warning', 'Diproses'],
  success:    ['text-bg-success', 'Berhasil'],
  failed:     ['text-bg-danger',  'Gagal']
};

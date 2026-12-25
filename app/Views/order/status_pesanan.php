<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?> | Status Pesanan
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <div class="sticky-top app-header slim d-flex align-items-center gap-3 pb-3">
      <button class="back" aria-label="Kembali" onclick="history.back()">
         <i class="bi bi-arrow-left"></i>
      </button>
      <div class="fw-bold fs-5" id="prodTitle">Status Pesanan</div>
   </div>

   <div class="card-float" style="margin-top:16px">
      <div class="d-flex justify-content-between align-items-start">
         <div>
            <div class="small text-secondary">Kode transaksi</div>
            <div class="code fs-5" id="stCode">TRX-CHYBZM</div>
         </div>
         <span class="badge text-bg-success" id="stBadge">Berhasil</span>
      </div>
      <hr>
      <div class="fw-bold" id="stDesc">Pulsa Telkomsel - 5.000</div>
      <div class="small text-secondary" id="stTarget">Tujuan: 085342032185</div>
      <div class="fw-bold mt-1" id="stPrice">Rp 6.500</div>
   </div>

   <div class="card-float" style="margin-top:12px">
      <ul class="tl" id="stTimeline">
         <li class="done">
            <span class="dot"><i class="bi bi-check-lg"></i></span>Pesanan dibuat
            <div class="small text-secondary fw-normal">12 Des 2026, 02.02</div>
         </li>
         <li class="done">
            <span class="dot"><i class="bi bi-check-lg"></i></span>Pembayaran QRIS diterima
         </li>
         <li class="done">
            <span class="dot"><i class="bi bi-check-lg"></i></span>Pesanan diproses
         </li>
         <li class="done">
            <span class="dot"><i class="bi bi-check-lg"></i></span>Berhasil dikirim
         </li>
      </ul>
   </div>

   <div class="px-3 mt-3 small text-secondary" id="stNote">Butuh bantuan? Hubungi admin lewat menu Bantuan dan sebutkan kode transaksi Anda.</div>
<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
<?= $this->endSection(); ?>

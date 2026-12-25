<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <div class="app-header">
      <div class="d-flex align-items-center gap-2">
         <i class="bi bi-lightning-charge-fill fs-3"></i>
         <span class="fw-bold fs-4"><?= env('APP_NAME') ?></span>
      </div>
      <div class="small opacity-75 mt-1">Pulsa, token listrik, dan voucher game. Bayar pakai QRIS, tanpa daftar.</div>
   </div>

   <!-- Kategori produk -->
   <div class="card-float">
      <div class="fw-bold fs-6 mb-3">Mau beli apa hari ini?</div>
      <div class="cat-grid" id="catGrid">
         <?php foreach ($categories as $l => $val): ?>
            <a class="cat-btn <?= $val['soon'] ? 'soon' : '' ?>"
               data-id="<?= $val['id'] ?>"
               data-slug="<?= $val['slug'] ?>">
               <?= $val['soon'] ? "<span class='soon-tag'>Segera</span>" : "" ?>
               <div class="ic" style="background:<?= $val['background'] ?>;color:<?= $val['color'] ?>;">
                  <i class="<?= $val['icon'] ?>"></i>
               </div>
               <?= $val['name'] ?>
            </a>
         <?php endforeach; ?>
      </div>
   </div>

   <!-- Cek status pesanan (sengaja dibuat tidak mencolok) -->
   <div class="px-3 mt-4">
      <button class="status-link" data-bs-toggle="collapse" data-bs-target="#boxCek" aria-expanded="false">
         <i class="bi bi-search"></i> Sudah beli? Cek status pesanan <i class="bi bi-chevron-down ms-auto"></i>
      </button>
      <div class="collapse" id="boxCek">
         <div class="status-box">
            <form id="chkForm">
               <input id="chkCode" class="form-control mb-2" placeholder="Kode transaksi, mis. TRX-8F3K29" autocapitalize="characters" autocomplete="off">
               <div class="d-flex gap-2">
                  <input id="chkTarget" class="form-control" inputmode="numeric" placeholder="Nomor tujuan" autocomplete="off">
                  <button id="btnCek" class="btn btn-outline-secondary px-3">Cek</button>
               </div>
               <div id="chkErr" class="text-danger small mt-2" style="display:none"></div>
            </form>
         </div>
      </div>
   </div>
   <script src="<?= base_url() ?>assets/js/home.js"></script>
<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
   <?= view('template/nav_footer',["active"=>"home"]); ?>
<?= $this->endSection(); ?>

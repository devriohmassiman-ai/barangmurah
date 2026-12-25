<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?> | Bantuan
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <div class="sticky-top app-header slim align-items-center gap-3 pb-3">
      <div class="fw-bold fs-5" id="prodTitle">Bantuan</div>
   </div>

   <div class="trx mt-3">
      <div class="ico"><i class="bi bi-whatsapp"></i></div>
      <div>
         <div class="fw-bold">Hubungi admin</div>
         <div class="small text-secondary">Siapkan kode transaksi Anda</div>
      </div>
   </div>
<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
   <?= view('template/nav_footer',["active"=>"bantuan"]); ?>
<?= $this->endSection(); ?>

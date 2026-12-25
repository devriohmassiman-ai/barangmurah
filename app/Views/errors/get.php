<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?> | Product
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <div class="sticky-top app-header slim d-flex align-items-center gap-3 pb-3">
      <button class="back" aria-label="Kembali" onclick="history.back()">
         <i class="bi bi-arrow-left"></i>
      </button>
      <div class="fw-bold fs-5" id="prodTitle">Error</div>
   </div>

   
   <div class="p-3 text-danger text-center">
      <h2 class="bi bi-x-octagon-fill text-danger"></h2>
      <span style="color: #bdbab6 !important;">
         <?=$message?>
      </span>
         
      </div>
   

<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
<?= $this->endSection(); ?>

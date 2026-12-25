<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?> | Product
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <style type="text/css">
      #order_form .element-wrapper{
         position: fixed;
         bottom: 0px;
         width: 100%;
         background: white;
         padding: 10px 10px;
         max-width: 480px;
    }
   </style>
   <div class="sticky-top app-header slim d-flex align-items-center gap-3 pb-3">
      <a href="<?=base_url()?>" class="back" aria-label="Kembali" onclick="">
         <i class="bi bi-arrow-left"></i>
      </a>
      <div class="fw-bold fs-5" id="prodTitle">Beli <?=$category['name']?></div>
   </div>

   <div class="section-title" id="inputLabel">Nomor HP <span class="text-danger">*</span></div>
   <div class="px-3">
      <input id="target" type="number" class="form-control form-control-lg" autocomplete="off" placeholder="Masukkan Nomor Tujuan" maxlength="13" autofocus>
      <div class="small text-secondary mt-1" id="inputHint">Contoh: 081234567890</div>
   </div>

   <div class="section-title">Pilih nominal <span class="text-danger">*</span></div>
   <div class="row g-2 px-3" id="itemList">
      <div class="col-12 text-secondary small">Pilih operator dulu untuk melihat pilihan nominal.</div>
   </div>


   <form id="order_form">   
      <div class="px-3 mt-4 element-wrapper">
         <input type="hidden" id="category_id" name="category_id" value="<?=$category['id']?>">
         <input type="hidden" id="product_id" name="product_id" value="">
         <input type="hidden" id="brand_id" name="brand_id" value="">
         <input type="hidden" id="customerNumber" name="customerNumber" value="">
         <button id="btnBayar" class="btn btn-brand w-100" disabled="">
            <i class="bi bi-qr-code me-1"></i> Bayar dengan QRIS
            <div id="formatted-price"></div>
         </button>
         <div class="text-center small text-secondary mt-2" id="btnHint"></div>
      </div>
   </form>



   <script src ="<?=base_url()?>core/js/product.js"></script>
<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
   

<?= $this->endSection(); ?>

<?= $this->extend("template/layout") ?>

<?= $this->section('title'); ?>
   <?= env('APP_NAME') ?> | Riwayat
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
   <div class="sticky-top app-header slim align-items-center gap-3 pb-3">
      <div class="fw-bold fs-5" id="prodTitle">Riwayat Pesanan</div>
      <div class="small opacity-75">Tersimpan di perangkat ini. Untuk pesanan lama, pakai kode transaksi.</div>
   </div>

   <div id="historyList" class="pt-3">
      <div class="trx tap" data-i="0">
         <div class="ico"><i class="bi bi-wifi"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Paket Data Telkomsel - 3 GB / 30 hari</div>
            <div class="small text-secondary">34242424242424 • <span class="code">TRX-7WEELG</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 25.000</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="1">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">2342424224242 • <span class="code">TRX-Z83B6Y</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="2">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">24242424242 • <span class="code">TRX-85N8E2</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="3">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-XNVRR6</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="4">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-R8UJNK</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="5">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Axis - 5.000</div>
            <div class="small text-secondary">234242424324 • <span class="code">TRX-GF5Y62</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="6">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">0324424242 • <span class="code">TRX-ZYQ2Q3</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="7">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-CHYBZM</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="8">
         <div class="ico"><i class="bi bi-wifi"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Paket Data Telkomsel - 8 GB / 30 hari</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-W7GFV5</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 45.000</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="9">
         <div class="ico"><i class="bi bi-controller"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Voucher Game Mobile Legends - 86 Diamond</div>
            <div class="small text-secondary">13131 • <span class="code">TRX-QQG2QK</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 22.000</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="10">
         <div class="ico"><i class="bi bi-wifi"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Paket Data XL - 3 GB / 30 hari</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-QL8C49</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 25.000</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="11">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-BLYZ8S</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>

      <div class="trx tap" data-i="12">
         <div class="ico"><i class="bi bi-phone"></i></div>
         <div class="flex-grow-1">
            <div class="fw-bold">Pulsa Telkomsel - 5.000</div>
            <div class="small text-secondary">085342032185 • <span class="code">TRX-KUWG3S</span></div>
         </div>
         <div class="text-end">
            <div class="fw-bold text-nowrap">Rp 6.500</div>
            <span class="badge text-bg-success">Berhasil</span>
         </div>
      </div>
   </div>
<?= $this->endSection(); ?>

<?= $this->section('footer'); ?>
   <?= view('template/nav_footer',['active'=>'riwayat']); ?>
<?= $this->endSection(); ?>

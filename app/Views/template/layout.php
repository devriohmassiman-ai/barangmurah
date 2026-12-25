<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#0f766e">
<title>
  <?=$this->renderSection('title');?>
</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="<?=base_url()?>assets/style.css" rel="stylesheet">
<link href="<?=base_url()?>vendor/sweetalert2/sweetalert2.mobile.css" rel="stylesheet" />

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</head>
<body>


<div class="app has-nav">
  <?=$this->renderSection('page_title');?>
  <?=$this->renderSection('content');?>
  


  <?=$this->renderSection('footer')?>
</div>
<script>const base_url = "<?=base_url()?>";</script>
<script src="<?=base_url()?>assets/js/core.js"></script>
<script src="<?=base_url()?>assets/js/layout-ui-sweetalert2.js"></script>
<script src="<?=base_url()?>/vendor/sweetalert2/sweetalert2.all.min.js"></script>
      <!-- <script src="<?=base_url()?>/vendor/sweetalert2/sweetalert2.layout.js"></script> -->
<script src="<?=base_url()?>assets/common.js"></script>
<!-- <script src="<?=base_url()?>assets/data.js"></script> -->


</body>
</html>

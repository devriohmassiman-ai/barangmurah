<nav class="bottom-nav">
    <a 
        href="<?=base_url()?>" 
        class="<?= $active == "home" ? "active" : "" ?>"><i class="bi bi-house-door-fill"></i>Beranda
    </a>
    <a 
        href="<?=base_url()?>riwayat" 
        class="<?= $active=="riwayat" ? "active" : "" ?>"><i class="bi bi-clock-history"></i>Riwayat
    </a>
    <a 
        href="<?=base_url()?>bantuan" 
        class="<?= $active=="bantuan" ? "active" : "" ?>"><i class="bi bi-headset"></i>
        Bantuan
    </a>
</nav>
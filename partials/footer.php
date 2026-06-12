<?php
 $isPemesanan = strpos($_SERVER['PHP_SELF'], '/pemesanan/') !== false;
 $navBase = $isPemesanan ? '../' : '';
?>
<footer class="footer-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <h5>Bus<span style="color:var(--primary)">Station</span></h5>
                <p style="font-size:0.9rem;line-height:1.7;max-width:300px;">
                    Layanan transportasi bus modern di wilayah Jabodetabek. Aman, nyaman, dan terpercaya untuk perjalanan Anda sehari-hari.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#"><i class="bi bi-twitter-x fs-5"></i></a>
                    <a href="#"><i class="bi bi-youtube fs-5"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Navigasi</h5>
                <ul class="list-unstyled" style="font-size:0.9rem;line-height:2.2;">
                    <li><a href="<?= $navBase ?>index.php">Beranda</a></li>
                    <li><a href="<?= $navBase ?>armada.php">Armada</a></li>
                    <li><a href="<?= $navBase ?>layanan.php">Layanan</a></li>
                    <li><a href="<?= $navBase ?>tentang.php">Tentang Kami</a></li>
                    <li><a href="<?= $navBase ?>kontak.php">Kontak</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Rute Populer</h5>
                <ul class="list-unstyled" style="font-size:0.9rem;line-height:2.2;">
                    <li><a href="<?= $navBase ?>tiket.php?asal=Jakarta&tujuan=Bekasi">Jakarta → Bekasi</a></li>
                    <li><a href="<?= $navBase ?>tiket.php?asal=Jakarta&tujuan=Tangerang">Jakarta → Tangerang</a></li>
                    <li><a href="<?= $navBase ?>tiket.php?asal=Jakarta&tujuan=Bogor">Jakarta → Bogor</a></li>
                    <li><a href="<?= $navBase ?>tiket.php?asal=Jakarta&tujuan=Depok">Jakarta → Depok</a></li>
                    <li><a href="<?= $navBase ?>tiket.php?asal=Jakarta&tujuan=Cikarang">Jakarta → Cikarang</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Hubungi Kami</h5>
                <ul class="list-unstyled" style="font-size:0.9rem;line-height:2.2;">
                    <li><i class="bi bi-telephone me-2" style="color:var(--primary)"></i>(021) 1234-5678</li>
                    <li><i class="bi bi-whatsapp me-2" style="color:var(--primary)"></i>0812-3456-7890</li>
                    <li><i class="bi bi-envelope me-2" style="color:var(--primary)"></i>info@busstation.id</li>
                    <li><i class="bi bi-geo-alt me-2" style="color:var(--primary)"></i>Jl. Terminal Utama, Jakarta</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom text-center">
            <p class="mb-0" style="font-size:0.85rem;">&copy; <?= date('Y') ?> BusStation. All rights reserved.</p>
        </div>
    </div>
</footer>
<?php
$current_page = basename($_SERVER['PHP_SELF']);
$hide_footer_mobile = ($current_page === 'track-parcel.php') ? true : false;
?>
<style>
.site-footer { width:100%; background:#333; padding:40px 0; clear:both; position:relative; z-index:1; }
.site-footer a { color:#aaa; text-decoration:none; }
.site-footer a:hover { color:#C8A951; }
@media screen and (max-width:768px){
    body.tracking-page .site-footer { display:none; }
}
</style>
<?php if ($hide_footer_mobile): ?>
<script>document.body.classList.add('tracking-page');</script>
<?php endif; ?>

<footer class="site-footer">
    <div class="container">
        <div class="row">

            <!-- Col 1: Quick Links -->
            <div class="col-md-4 mb-4">
                <h2 class="footer-heading mb-4" style="color:#fff;">Quick Links</h2>
                <ul class="list-unstyled">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#about-section">About Us</a></li>
                    <li><a href="#contact-section">Contact Us</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </div>

            <!-- Col 2: Kenanga Info -->
            <div class="col-md-4 mb-4">
                <h2 class="footer-heading mb-4" style="color:#fff;">Kenanga College, UNIMAS</h2>
                <p style="color:#aaa;">
                    Kolej Kenanga,<br>
                    Jln Datuk Mohammad Musa,<br>
                    94300 Kota Samarahan,<br>
                    Sarawak, Malaysia
                </p>
                <p style="color:#aaa;">
                    Email: kenanga@unimas.my<br>
                    Tel: 082-673 990
                </p>
            </div>

            <!-- Col 3: Follow Us -->
            <div class="col-md-4 mb-4">
                <h2 class="footer-heading mb-4" style="color:#fff;">Follow Us</h2>
                <div style="display:flex;align-items:center;gap:20px;">
                    <a href="https://www.facebook.com/KolejkenangaUnimas" target="_blank" title="Facebook">
                        <span class="icon-facebook" style="font-size:28px;color:#aaa;"></span>
                    </a>
                    <a href="https://www.tiktok.com/@kenangahub" target="_blank" title="TikTok">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="26" height="26"
                            style="fill:#aaa;vertical-align:middle;">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5
                                2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01
                                a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34
                                6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.78 1.52V6.76a4.85 4.85 0 0 1-1.01-.07z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/kenangahub/" target="_blank" title="Instagram">
                        <span class="icon-instagram" style="font-size:28px;color:#aaa;"></span>
                    </a>
                </div>
            </div>

        </div>
        <div class="row pt-4 mt-4 text-center">
            <div class="col-md-12">
                <div class="border-top pt-4">
                    <p style="color:#aaa;">&copy; <?php echo date('Y'); ?> Parline Track &mdash; Kenanga College, UNIMAS</p>
                </div>
            </div>
        </div>
    </div>
</footer>
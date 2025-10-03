<!-- FOOTER -->
<footer id="footer" class="main-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <div class="about-footer">
                    <div class="footer-logo">
                        <figure>
                            <img src="<?= base_url('images/logo-ais-white.png') ?>" alt="Logo AIS">
                        </figure>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-12">
                <!-- Footer Contact Info Box Start -->
                <div class="footer-links footer-contact-box">
                    <h3>Contact Us</h3>

                    <!-- Phone -->
                    <div class="footer-info-box">
                        <div class="icon-box">
                            <img src="<?= base_url('images/icon-phone.svg') ?>" alt="Phone">
                        </div>
                        <p>(+62) 811-2222-1233</p>
                    </div>

                    <!-- Email -->
                    <div class="footer-info-box">
                        <div class="icon-box">
                            <img src="<?= base_url('images/icon-mail.svg') ?>" alt="Email">
                        </div>
                        <p><a href="mailto:info@almashduqi.sch.id">info@almashduqi.sch.id</a></p>
                    </div>

                    <!-- Location -->
                    <div class="footer-info-box">
                        <div class="icon-box">
                            <img src="<?= base_url('images/icon-location.svg') ?>" alt="Location">
                        </div>
                        <p>Al Mashduqi Islamic School - Jalan KH. Mashduqi No. 67, Pananjung, Tarogong Kaler, Kabupaten Garut, Jawa Barat 44151</p>
                    </div>
                </div>
                <!-- Footer Contact Info Box End -->
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-copyright">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-7">
                    <div class="footer-copyright-text">
                        <p>Yayasan Al Masduqiyyah Garut © Copyright 2025. All Rights Reserved.</p>
                    </div>
                </div>

                <div class="col-lg-6 col-md-5">
                    <div class="footer-social-links">
                        <ul>
                            <li><a href="#" target="_blank" title="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="#" target="_blank" title="Tiktok"><i class="fa-brands fa-tiktok"></i></a></li>
                            <li><a href="#" target="_blank" title="Youtube"><i class="fa-brands fa-youtube"></i></a></li>
                            <li><a href="#" target="_blank" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#" target="_blank" title="Linkedin"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- JS FILES -->
<script src="<?= base_url('js/email-decode.min.js') ?>"></script>
<script src="<?= base_url('js/jquery-3.7.1.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('js/validator.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.slicknav.js') ?>"></script>
<script src="<?= base_url('js/swiper-bundle.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.waypoints.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.counterup.min.js') ?>"></script>
<script src="<?= base_url('js/jquery.magnific-popup.min.js') ?>"></script>
<script src="<?= base_url('js/SmoothScroll.js') ?>"></script>
<script src="<?= base_url('js/parallaxie.js') ?>"></script>
<script src="<?= base_url('js/gsap.min.js') ?>"></script>
<script src="<?= base_url('js/magiccursor.js') ?>"></script>
<script src="<?= base_url('js/SplitText.js') ?>"></script>
<script src="<?= base_url('js/ScrollTrigger.min.js') ?>"></script>
<script src="<?= base_url('js/wow.js') ?>"></script>
<script src="<?= base_url('js/function.js') ?>"></script>
<script src="<?= base_url('js/custom.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Navbar animation on scroll
    document.addEventListener("DOMContentLoaded", function() {
        const header = document.querySelector("header.main-header");
        if (header) {
            setTimeout(() => header.classList.add("show"), 100);
            window.addEventListener("scroll", function() {
                if (window.scrollY > 50) {
                    header.classList.add("active");
                } else {
                    header.classList.remove("active");
                }
            });
        }
    });
</script>

</body>

</html>
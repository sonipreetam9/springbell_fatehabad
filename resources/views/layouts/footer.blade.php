<a href="javascript:void(0);" onclick="showWhatsAppOptions()">
    <img src="{{ asset('assets/images/whatsapp.png') }}" title="WhatsApp icon" class="whatsapp-img" alt="WhatsApp icon">
</a>
<a href="tel:9017843361" rel="nofollow">
    <img src="{{ asset('assets/images/telephone.png') }}" title="call icon" class="call-img" alt="telephone icon">
</a>
{{-- <div class="sticky-container">
    <ul class="sticky">
        <li>
            <img src="{{ asset('assets/images/facebook.png') }}" width="32" height="32">
            <p><a href="#" target="_blank">Like Us on<br>Facebook</a></p>
        </li>

        <li>
            <img src="{{ asset('assets/images/youtube.png') }}" width="32" height="32">
            <p><a href="#" target="_blank">Subscribe on<br>YouYube</a></p>
        </li>
        <li>
            <img src="{{ asset('assets/images/instagram.png') }}" width="32" height="32">
            <p><a href="#" target="_blank">Follow Us on<br>Instagram</a></p>
        </li>
    </ul>
</div> --}}

<!-- ==================== Footer Start Here ==================== -->
<footer class="footer bg-neutral-900 position-relative z-1">

    <div class="py-120 ">
        <div class="container container-two">
            <div class="row gy-5">
                <div class="col-lg-3 col-sm-6 col-xs-6">
                    <div class="footer-item">
                        <div class="logo mb-6">
                            <a href="{{ route('index') }}" class="link">
                                <img src="{{ asset('assets/images/logo/logo.png') }}"
                                    style="height: 100px; background-color: white; border-radius: 10px;" alt="Logo">
                            </a>
                        </div>
                        <p class="text-white">MSD Spring Bells Public School, Fatehabad is a leading educational
                            institution dedicated to providing quality education in a safe and nurturing environment. We
                            focus on academic excellence, discipline, and overall personality development of students.
                        </p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-xs-6">
                    <div class="footer-item">
                        <h4 class="footer-item__title fw-medium text-white mb-32">Quick Link</h4>
                        <ul class="footer-menu">
                            <li class="mb-16">
                                <a href="{{ route('about') }}"
                                    class="text-white hover-text-main-600 hover-text-decoration-underline">About
                                    us</a>
                            </li>
                            <li class="mb-16">
                                <a href="{{ route('staff') }}"
                                    class="text-white hover-text-main-600 hover-text-decoration-underline">Teachers</a>
                            </li>
                            <li class="mb-16">
                                <a href="{{ route('blog') }}"
                                    class="text-white hover-text-main-600 hover-text-decoration-underline">Blogs</a>
                            </li>
                            <li class="mb-0">
                                <a href="{{ route('contact') }}"
                                    class="text-white hover-text-main-600 hover-text-decoration-underline">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-xs-6">
                    <div class="footer-item">
                        <h4 class="footer-item__title fw-medium text-white mb-32">Contact Us</h4>
                        <div class="flex-align gap-20 mb-24">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-phone"></i></span>
                            <div class="">
                                <a href="tel:{{ $comp_phone1 }}"
                                    class="text-white d-block hover-text-main-600 mb-4">+91 {{ $comp_phone1 }}</a>
                                <a href="tel:{{ $comp_phone2 }}"
                                    class="text-white d-block hover-text-main-600 mb-0">+91 {{ $comp_phone2 }}</a>
                            </div>
                        </div>
                        <div class="flex-align gap-20 mb-24">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-envelope-open"></i></span>
                            <div class="">
                                <a href="mailto:{{ $comp_email }}"
                                    class="text-white d-block hover-text-main-600 mb-4">{{ $comp_email }}</a>
                            </div>
                        </div>
                        <div class="flex-align gap-20 mb-0">
                            <span class="icon d-flex text-32 text-main-600"><i class="ph ph-map-trifold"></i></span>
                            <div class="">
                                <span class="text-white d-block mb-4">{{ $comp_address }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 col-xs-6">
                    <div class="footer-item">
                        <h4 class="footer-item__title fw-medium text-white mb-32">Location</h4>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3473.1740566931726!2d75.4533562!3d29.4821195!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391164312ad11fd3%3A0x24ef0d039df61cc0!2sM.S.D.%20Springbells%20Public%20School!5e0!3m2!1sen!2sin!4v1770624274877!5m2!1sen!2sin"
                            width="350" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <!-- bottom Footer -->
        <div class="bottom-footer border-top border-dashed border-neutral-600 border-0 py-32">
            <div class="container container-two">
                <div class="bottom-footer__inner flex-between gap-16 flex-wrap">
                    <p class="text-white text-line-1 fw-normal" data-aos="zoom-in"> Copyright &copy; 2026 <span
                            class="fw-semibold">{{ $comp_name }}</span> All Rights Reserved.</p>
                    <div class="footer-item__logo mb-0" data-aos="zoom-in-right">
                        <p class="text-white text-line-2 fw-normal" data-aos="zoom-in"> Design and Created by
                            <span class="fw-semibold"><a href="https://techgeometry.com/" target="_blank">Tech
                                    Geometry Pvt. Ltd</a></span>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dark overlay -->
    <div id="popup-overlay" onclick="closePopup()"></div>

    <!-- Styled WhatsApp Popup -->
    <div id="whatsapp-popup">
        <h3>📩 Quick Contact</h3>
        <p>Select an option below to continue on WhatsApp:</p>

        <button class="popup-btn" onclick="sendMessage(1)">
            👨‍🎓 Enroll my child
        </button>

        <button class="popup-btn" onclick="sendMessage(2)">
            👩‍🏫 Apply for Teaching Job
        </button>

        <button class="popup-cancel" onclick="closePopup()">
            Cancel
        </button>
    </div>

</footer>
<script>
    function showWhatsAppOptions() {
        document.getElementById('whatsapp-popup').style.display = 'block';
        document.getElementById('popup-overlay').style.display = 'block';
    }

    function closePopup() {
        document.getElementById('whatsapp-popup').style.display = 'none';
        document.getElementById('popup-overlay').style.display = 'none';
    }

    function sendMessage(option) {
        let message = "";
        if (option === 1) {
            message = "Hello, I want to enroll my child at M S D Spring Bells Public School. Please guide me.";
        } else if (option === 2) {
            message = "Hello, I want to apply for a teaching job at your school. Please tell me the process.";
        }

        const phone = "919017843361";
        const url = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
        window.open(url, '_blank');

        closePopup();
    }
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('assets/js/boostrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/phosphor-icon.js') }}"></script>
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/counter.min.js') }}"></script>
<script src="{{ asset('assets/js/magnific-popup.min.js') }}"></script>
<script src="{{ asset('assets/js/jquery-ui.js') }}"></script>
<script src="{{ asset('assets/js/marquee.min.js') }}"></script>
<script src="{{ asset('assets/js/apexcharts.js') }}"></script>
<script src="{{ asset('assets/js/plyr.js') }}"></script>
<script src="{{ asset('assets/js/editor-quill.js') }}"></script>
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
<script src="{{ asset('assets/js/vanilla-tilt.min.js') }}"></script>
<script src="{{ asset('assets/js/wow.min.js') }}"></script>
<script src="{{ asset('assets/js/aos.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>


</html>

<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-about">
            @if(optional($appSetting)->logo_path)
                <img class="footer-company-logo" src="{{ asset('storage/' . $appSetting->logo_path) }}"
                    alt="{{ optional($appSetting)->site_name ?: 'Gehna' }}">
            @endif
            <h2>About Gehna</h2>
            <p>At Gehna Store, we bring you an exclusive collection of handcrafted pure 925 silver jewellery
                designed for every occasion — from traditional celebrations to everyday elegance. With a focus on
                quality, authenticity, and timeless style, our pieces are a perfect blend of tradition and trend.</p>
            <div class="footer-app-links" aria-label="Download our app">
                <a href="#" class="app-badge">
                    <span aria-hidden="true"><img src="{{ asset('frontend/images/apple-logo.png') }}" alt=""></span>
                    <span><small>Download on the</small>App Store</span>
                </a>
                <a href="#" class="app-badge">
                    <span aria-hidden="true"><img src="{{ asset('frontend/images/playstore.png') }}" alt=""></span>
                    <span><small>ANDROID APP ON</small>Google Play</span>
                </a>
            </div>
        </div>

        <nav class="footer-links" aria-label="Quick links">
            <h2>Quick Links</h2>
            <a href="#">Contact Us</a>
            <a href="#">Shipping</a>
            <a href="#">Sitemap</a>
            <a href="#">FAQs</a>
            <a href="#">Store Us</a>
            <a href="#">About Us</a>
        </nav>

        <nav class="footer-links" aria-label="Services">
            <h2>Services</h2>
            <a href="#">Order Status</a>
            <a href="#">Terms Conditions</a>
            <a href="#">Policy For Sellers</a>
            <a href="#">Policy For Buyers</a>
            <a href="#">Shipping &amp; Refund</a>
            <a href="#">Wholesale Policy</a>
        </nav>

        <nav class="footer-links" aria-label="Your account">
            <h2>Your Account</h2>
            <a href="#">Product Support</a>
            <a href="#">Checkout</a>
            <a href="#">License Policy</a>
            <a href="#">Affiliate</a>
            <a href="#">Locality</a>
            <a href="#">Order Tracking</a>
        </nav>
    </div>

    <div class="footer-bottom">
        <div class="footer-socials" aria-label="Social media">
            <a href="#" aria-label="Facebook">f</a>
            <a href="#" aria-label="Instagram">
                <svg class="base-svg-icon base-instagram-alt-svg" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M7 1h10a6 6 0 0 1 6 6v10a6 6 0 0 1-6 6H7a6 6 0 0 1-6-6V7a6 6 0 0 1 6-6Zm0 2a4 4 0 0 0-4 4v10a4 4 0 0 0 4 4h10a4 4 0 0 0 4-4V7a4 4 0 0 0-4-4H7Zm5 3a6 6 0 1 1 0 12 6 6 0 0 1 0-12Zm0 2a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm5.5-3a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3Z"></path>
                </svg>
            </a>
            <a href="#" aria-label="Google">G</a>
        </div>
        <p class="footer-copyright">© {{ date('Y') }} gehna <span aria-hidden="true">|</span> Developed By -
            TENETI.COM</p>
        <div class="footer-payments" aria-label="Accepted payment methods">
            <img src="{{ asset('frontend/images/payment.png') }}" alt="Accepted payment methods">
        </div>
    </div>
</footer>

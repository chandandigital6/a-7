<div class="site-footer">

    <div class="quicklink">
        <a href="/privacy-policy">PRIVACY POLICY</a>
        <a href="/terms-conditions">TERMS CONDITION</a>
        <a href="/contact-us">CONTACT US</a>
    </div>

    <div class="footer-content">
        <p>
            © {{ date('Y') }} A7-SATTAFAST — All Rights Reserved |
            a-7sattafast.com
        </p>

        <p>
            This website publishes satta king result information
            for informational purposes only.
            This is a static demo footer section.
        </p>
    </div>

</div>

{{-- Fixed WhatsApp Button --}}
<a href="https://wa.me/917082270272"
   target="_blank"
   rel="noopener noreferrer"
   class="whatsappBtn"
   aria-label="Contact us on WhatsApp">

    <img src="{{ asset('wapp.png') }}"
         alt="WhatsApp Icon"
         width="80"
         height="80">
</a>

{{-- PLAY NOW की जगह Fixed Card --}}
<aside class="satta-ad-card" aria-label="SK Bhai contact">

    <div class="satta-ad-name">SK BHAI</div>

    <div class="satta-ad-subtitle">KHAIWAL</div>

    <div class="satta-ad-divider"></div>

    <div class="satta-ad-label">जोड़ी रेट</div>
    <div class="satta-ad-rate">10 के 970</div>

    <div class="satta-ad-label">हरफ रेट</div>
    <div class="satta-ad-rate">100 के 960</div>

    <a href="https://wa.me/917082270272"
       target="_blank"
       rel="noopener noreferrer"
       class="satta-ad-whatsapp"
       aria-label="Contact SK Bhai on WhatsApp">
        WHATSAPP NOW
    </a>

</aside>

<style>
    .site-footer {
        background: #000;
        border: 3px solid #fff;
        padding: 25px 15px;
        text-align: center;
        color: #fff;
        margin-top: 20px;
        position: relative;
        z-index: 1;
    }

    .site-footer .quicklink {
        margin-bottom: 18px;
    }

    .site-footer .quicklink a {
        display: inline-block;
        background: #fff;
        color: #000 !important;
        padding: 10px 28px;
        margin: 6px 8px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 700;
        font-size: 14px;
    }

    .site-footer .quicklink a:hover {
        background: yellow;
        color: #000 !important;
    }

    .site-footer .footer-content {
        background: #f5f5f5;
        color: #111;
        padding: 18px 10px;
        margin: 0 -15px -25px;
    }

    .site-footer .footer-content p {
        margin: 5px auto;
        font-size: 14px;
        max-width: 900px;
        line-height: 1.5;
        color: #111 !important;
    }

    /* Right side WhatsApp button */
    .whatsappBtn {
        position: fixed;
        bottom: 70px;
        right: 10px;
        z-index: 9999;
        display: block;
    }

    .whatsappBtn img {
        display: block;
        height: 80px;
        width: 80px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, .4));
    }

    /* Left side screenshot-style card */
    .satta-ad-card {
        position: fixed;
        bottom: 12px;
        left: 8px;
        z-index: 9999;
        box-sizing: border-box;
        width: 108px;
        padding: 8px 5px 6px;
        background: #090909;
        border: 2px solid #e71b45;
        border-radius: 9px;
        text-align: center;
        color: #fff;
        font-family: Arial, sans-serif;
        line-height: 1.2;
        box-shadow:
            0 0 0 2px rgba(255, 255, 255, .55),
            0 4px 10px rgba(0, 0, 0, .55);
    }

    .satta-ad-card .satta-ad-name {
        margin: 0;
        color: #ff5774;
        font-size: 14px;
        font-weight: 900;
    }

    .satta-ad-card .satta-ad-subtitle {
        margin-top: 2px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
    }

    .satta-ad-card .satta-ad-divider {
        height: 2px;
        margin: 5px 0;
        background: #df1741;
    }

    .satta-ad-card .satta-ad-label {
        color: #fff0a0;
        font-size: 12px;
        font-weight: 800;
    }

    .satta-ad-card .satta-ad-rate {
        margin: 1px 0 4px;
        color: #fff;
        font-size: 14px;
        font-weight: 900;
    }

    .satta-ad-card .satta-ad-whatsapp {
        display: block;
        margin-top: 7px;
        padding: 6px 1px;
        border-radius: 6px;
        background: #df103e;
        color: #fff !important;
        font-size: 10px;
        font-weight: 900;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(223, 16, 62, .4);
    }

    .satta-ad-card .satta-ad-whatsapp:hover {
        background: #b90931;
    }

    .satta-ad-whatsapp:focus-visible,
    .whatsappBtn:focus-visible,
    .site-footer .quicklink a:focus-visible {
        outline: 3px solid #ffca28;
        outline-offset: 4px;
    }
</style>
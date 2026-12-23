<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow" />
    <title>Terms of Use | NovaLink Computers</title>
    <meta name="description" content="The terms that apply when you use the NovaLink Computers website and buy from us.">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/n_logo_remove_new.png" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="assets/js/tailwind-cdn.js"></script>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/font.awesome.css" />
    <link rel="stylesheet" href="assets/css/pe-icon-7-stroke.css" />
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="assets/css/venobox.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    @include('layouts.legal-styles')
</head>

<body>
    <div class="main-wrapper">
        @include('layouts.nav-2')

        <!-- Banner -->
        <div class="product-area py-[200px] dark-blue-bg relative"
            style="background:url(assets/images/banner/versatility.jpg) no-repeat; background-position:center; background-size:cover; background-attachment: fixed;">
            <div class="absolute inset-0 bg-black opacity-70 z-0"></div>
            <div class="container h-100 relative z-10">
                <div class="row justify-content-center align-items-center h-100">
                    <div class="col-12 text-center">
                        <h2 class="text-xl lg:text-4xl font-light text-white mb-2" style="font-family: 'Orbitron', sans-serif;">
                            Terms of Use
                        </h2>
                        <p class="text-white text-sm" style="font-family: 'Orbitron', sans-serif;">The rules for using our website and buying from us</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="legal-page">
            <p class="legal-updated">Last updated: 23 December 2026</p>

            <p>These Terms of Use apply when you use the NovaLink Computers website or buy products from us. By using the website or placing an order, you agree to these terms. If you do not agree, please do not use the website.</p>

            <h3>1. Your account</h3>
            <ul>
                <li>You must give accurate information when you register and keep it up to date.</li>
                <li>You are responsible for keeping your password safe and for everything done through your account.</li>
                <li>We may suspend or close accounts that break these terms or are used for fraud.</li>
            </ul>

            <h3>2. Products and prices</h3>
            <ul>
                <li>We try to show products, specifications and images accurately, but small differences can happen, and manufacturers may change specifications without notice.</li>
                <li>All prices are in Sri Lankan Rupees (LKR). Prices and stock can change without notice.</li>
                <li>If a product is listed at a clearly wrong price, we may cancel the order and give you a full refund.</li>
            </ul>

            <h3>3. Orders and payment</h3>
            <ul>
                <li>An order is confirmed only when we accept it and send you a confirmation.</li>
                <li>We may refuse or cancel an order, for example if an item is out of stock or the payment cannot be verified. If you have already paid, we will refund you.</li>
                <li>Payments are handled by our payment providers, and their own terms also apply.</li>
            </ul>

            <h3>4. Custom PC builds</h3>
            <p>Our Build My PC tool checks that parts are compatible, but you are responsible for the final choice of parts. Custom builds are made to your order, so they may not be returnable unless they are faulty.</p>

            <h3>5. Delivery</h3>
            <p>Delivery times are estimates and may change because of stock or courier delays. Please check your order when it arrives and tell us about any damage or missing items as soon as possible.</p>

            <h3>6. Warranty and returns</h3>
            <ul>
                <li>Products come with the warranty shown on the product page. Keep your invoice, as you will need it for warranty claims.</li>
                <li>Warranty does not cover physical damage, liquid damage, power surges, misuse, or broken warranty seals.</li>
                <li>Contact us before returning any product so we can guide you through the process.</li>
            </ul>

            <h3>7. Shops in our directory</h3>
            <p>Some products are listed by other sellers through Our Shop. Those sellers are responsible for their own listings, stock and warranty, unless stated otherwise.</p>

            <h3>8. Using the website</h3>
            <p>You agree not to misuse the website. That includes trying to get unauthorised access, interfering with how it works, copying content in bulk, or posting anything unlawful or harmful.</p>

            <h3>9. Intellectual property</h3>
            <p>The NovaLink name, logo and website content belong to NovaLink Computers or its licensors. Product names and brands belong to their respective owners.</p>

            <h3>10. Limitation of liability</h3>
            <p>As far as the law allows, NovaLink Computers is not liable for indirect or consequential losses, such as lost data or lost profits, from using the website or our products. Nothing in these terms limits rights you have as a consumer under Sri Lankan law.</p>

            <h3>11. Changes to these terms</h3>
            <p>We may update these terms from time to time. The version on this page applies from its "Last updated" date.</p>

            <h3>12. Governing law</h3>
            <p>These terms are governed by the laws of Sri Lanka.</p>

            <h3>13. Contact us</h3>
            <p>
                NovaLink Computers, No. 12/B, Galle Road, Matara.<br>
                Phone: 0769417154<br>
                Email: <a href="mailto:novaLinkcomputers@gmail.com">novaLinkcomputers@gmail.com</a><br>
                See also our <a href="{{ route('privacy.policy') }}">Privacy Policy</a>.
            </p>
        </div>

        @include('layouts.footer2')
    </div>

    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-migrate-3.3.2.min.js"></script>
    <script src="assets/js/vendor/modernizr-3.11.2.min.js"></script>
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="assets/js/plugins/swiper-bundle.min.js"></script>
    <script src="assets/js/plugins/scrollUp.js"></script>
    <script src="assets/js/plugins/venobox.min.js"></script>
    <script src="assets/js/plugins/jquery-ui.min.js"></script>
    <script src="assets/js/plugins/mailchimp-ajax.js"></script>
    <script src="assets/js/main.js"></script>
</body>

</html>

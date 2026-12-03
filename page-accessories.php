
<?php
/**
 * Template Name: ModeStudio Accessories
 * Description: ModeStudio accessories boutique with checkout.
 */

get_header();

$images_url = get_template_directory_uri() . '/assets/images/';

$accessories = array(
    array('name' => 'The Silk Scarf', 'category' => 'THE SILK EDIT', 'description' => 'A timeless finishing touch for your favourite outfits.', 'price' => 18, 'image' => 'accessory-01.jpg'),
    array('name' => 'The Blush Belt', 'category' => 'THE DETAIL EDIT', 'description' => 'A delicate statement piece for everyday styling.', 'price' => 22, 'image' => 'accessory-02.jpg'),
    array('name' => 'Classic Sunglasses', 'category' => 'THE SUN EDIT', 'description' => 'An effortlessly chic accessory for every season.', 'price' => 25, 'image' => 'accessory-03.jpg'),
    array('name' => 'Minimalist Rings', 'category' => 'THE JEWELRY EDIT', 'description' => 'Subtle details that make every outfit special.', 'price' => 16, 'image' => 'accessory-04.jpg'),
    array('name' => 'The Elegant Watch', 'category' => 'THE TIMELESS EDIT', 'description' => 'A refined accessory with a timeless feel.', 'price' => 35, 'image' => 'accessory-05.jpg'),
    array('name' => 'The Pearl Necklace', 'category' => 'THE PEARL EDIT', 'description' => 'A delicate pearl-inspired piece for a graceful finish.', 'price' => 28, 'image' => 'accessory-06.jpg'),
    array('name' => 'Boutique Accessory 01', 'category' => 'THE BOUTIQUE SELECTION', 'description' => 'A special piece from our original Boutique collection.', 'price' => 24, 'image' => 'boutique-accessory-01.jpg'),
    array('name' => 'Boutique Accessory 02', 'category' => 'THE BOUTIQUE SELECTION', 'description' => 'A carefully selected piece from ModeStudio.', 'price' => 26, 'image' => 'boutique-accessory-02.jpg'),
);
?>

<style>

/* =========================================
   MODESTUDIO ACCESSORIES
========================================= */

.ms-accessories {
    --rose: #bd858b;
    --dark: #754c53;
    --paper: #fbf7f3;
    --ink: #392e30;
    --muted: #8c7778;

    background: var(--paper);
    color: var(--ink);
    overflow: hidden;
}

.ms-accessories * {
    box-sizing: border-box;
}


/* =========================================
   EDITORIAL PARALLAX HERO
========================================= */

.ms-acc-hero {
    position: relative;
    isolation: isolate;
    width: 100%;
    min-height: 610px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    padding: 55px 8%;
    overflow: hidden;
    color: white;
    background: #a96f78;
}

.ms-acc-hero-background {
    position: absolute;
    inset: 0;
    z-index: -2;
    overflow: hidden;
}

.ms-acc-hero-background img {
    position: absolute;
    top: -8%;
    left: 0;
    width: 100%;
    height: 116%;
    object-fit: cover;
    object-position: center 45%;
    will-change: transform;
}

.ms-acc-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: -1;
    background: linear-gradient(
        90deg,
        rgba(91,43,57,.76) 0%,
        rgba(121,61,76,.53) 48%,
        rgba(121,61,76,.15) 100%
    );
}

.ms-acc-hero:before {
    content: "";
    position: absolute;
    inset: 16px;
    z-index: 3;
    border: 1px solid rgba(255,255,255,.48);
    pointer-events: none;
}

.ms-acc-hero-content {
    position: relative;
    z-index: 2;
    max-width: 700px;
    width: 100%;
}

.ms-acc-kicker {
    font-size: 10px;
    letter-spacing: 4px;
    margin-bottom: 24px;
    color: #ffe8e9;
}

.ms-acc-hero h1 {
    color: white;
    font-family: Georgia, serif;
    font-size: clamp(52px,7vw,82px);
    font-weight: 400;
    line-height: 1.04;
    letter-spacing: -2px;
    margin: 0 0 22px;
}

.ms-acc-hero p {
    max-width: 480px;
    margin: 0;
    font-size: 13px;
    line-height: 2;
    color: rgba(255,255,255,.92);
}

.ms-acc-hero-button {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    margin-top: 30px;
    padding: 15px 25px;
    border: 1px solid rgba(255,255,255,.85);
    background: rgba(255,255,255,.08);
    backdrop-filter: blur(8px);
    color: white;
    text-decoration: none;
    font-size: 10px;
    letter-spacing: 2px;
    transition: .3s ease;
}

.ms-acc-hero-button:hover {
    background: white;
    color: var(--dark);
    transform: translateY(-3px);
}


/* HERO FLOAT IN */

.ms-acc-hero-content > * {
    opacity: 0;
    animation: msAccHeroFloat .9s ease forwards;
}

.ms-acc-hero-content .ms-acc-kicker {
    animation-delay: .1s;
}

.ms-acc-hero-content h1 {
    animation-delay: .25s;
}

.ms-acc-hero-content p {
    animation-delay: .4s;
}

.ms-acc-hero-content .ms-acc-hero-button {
    animation-delay: .55s;
}

@keyframes msAccHeroFloat {
    from {
        opacity: 0;
        transform: translateY(35px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}


/* =========================================
   INTRODUCTION
========================================= */

.ms-acc-intro {
    max-width: 760px;
    margin: auto;
    padding: 80px 22px 45px;
    text-align: center;
}

.ms-acc-intro small,
.ms-acc-note small {
    color: var(--rose);
    font-size: 10px;
    letter-spacing: 4px;
}

.ms-acc-intro h2,
.ms-acc-note h2 {
    font-family: Georgia, serif;
    font-size: clamp(34px,5vw,52px);
    font-weight: 400;
    margin: 15px 0;
}

.ms-acc-divider {
    width: 60px;
    height: 1px;
    background: var(--rose);
    margin: 24px auto;
}

.ms-acc-intro p,
.ms-acc-note p {
    color: var(--muted);
    font-size: 13px;
    line-height: 2;
}


/* =========================================
   ACCESSORIES PRODUCT GRID
========================================= */

.ms-acc-grid {
    max-width: 1240px;
    margin: auto;
    padding: 20px 25px 90px;
    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));
    gap: 32px 23px;
}

.ms-acc-card {
    min-width: 0;
    padding: 10px;
    background: #fffdfb;
    border: 1px solid #ead9d7;
    outline: 1px solid #f1e7e3;
    outline-offset: 4px;
    transition: transform .35s ease, box-shadow .35s ease;
}

.ms-acc-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 18px 35px rgba(117,76,83,.12);
}

.ms-acc-image {
    aspect-ratio: 4/5;
    position: relative;
    overflow: hidden;
    background: #f1e6e3;
}

.ms-acc-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .7s ease;
}

.ms-acc-card:hover .ms-acc-image img {
    transform: scale(1.06);
}

.ms-acc-number {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 7px 10px;
    background: rgba(255,253,251,.92);
    color: var(--dark);
    font-size: 9px;
    letter-spacing: 2px;
}

.ms-acc-card-content {
    text-align: center;
    padding: 20px 10px 15px;
}

.ms-acc-category {
    color: var(--rose);
    font-size: 9px;
    letter-spacing: 2px;
}

.ms-acc-card h3 {
    font: 400 21px Georgia,serif;
    margin: 10px 0 8px;
}

.ms-acc-description {
    min-height: 40px;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.8;
}

.ms-acc-price {
    color: var(--dark);
    font: 21px Georgia,serif;
    margin: 13px 0 17px;
}

.ms-acc-buy {
    width: 100%;
    padding: 13px 10px;
    border: 1px solid var(--dark);
    background: var(--dark);
    color: white;
    cursor: pointer;
    font-size: 10px;
    letter-spacing: 2px;
    transition: .3s;
}

.ms-acc-buy:hover {
    background: transparent;
    color: var(--dark);
}


/* =========================================
   CLOSING NOTE
========================================= */

.ms-acc-note {
    padding: 65px 20px;
    text-align: center;
    background: #f2e6e3;
}

.ms-acc-note p {
    max-width: 570px;
    margin: auto;
}


/* =========================================
   SCROLL FLOAT IN ANIMATIONS
========================================= */

.ms-accessories .ms-acc-reveal {
    opacity: 0;
    transform: translateY(38px);
    transition:
        opacity .85s ease,
        transform .85s cubic-bezier(.22,1,.36,1);
}

.ms-accessories .ms-acc-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

.ms-accessories .ms-acc-card:nth-child(2) {
    transition-delay: .08s;
}

.ms-accessories .ms-acc-card:nth-child(3) {
    transition-delay: .16s;
}

.ms-accessories .ms-acc-card:nth-child(4) {
    transition-delay: .24s;
}

.ms-accessories .ms-acc-card:nth-child(5) {
    transition-delay: .08s;
}

.ms-accessories .ms-acc-card:nth-child(6) {
    transition-delay: .16s;
}

.ms-accessories .ms-acc-card:nth-child(7) {
    transition-delay: .24s;
}

.ms-accessories .ms-acc-card:nth-child(8) {
    transition-delay: .32s;
}


/* =========================================
   CHECKOUT MODAL
========================================= */

.ms-checkout-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(42,29,32,.7);
    align-items: center;
    justify-content: center;
    padding: 18px;
    overflow-y: auto;
}

.ms-checkout-overlay.is-open {
    display: flex;
}

.ms-checkout {
    width: 100%;
    max-width: 590px;
    max-height: 92vh;
    overflow-y: auto;
    position: relative;
    padding: 35px;
    background: #fffaf7;
    border: 1px solid #e6ceca;
    box-shadow: 0 25px 80px rgba(0,0,0,.2);
}

.ms-checkout-close {
    position: absolute;
    top: 10px;
    right: 17px;
    border: 0;
    background: transparent;
    color: var(--dark);
    font-size: 28px;
    cursor: pointer;
}

.ms-checkout-heading {
    text-align: center;
    margin-bottom: 24px;
}

.ms-checkout-heading small {
    color: var(--rose);
    font-size: 9px;
    letter-spacing: 4px;
}

.ms-checkout-heading h2 {
    font: 400 36px Georgia,serif;
    margin: 10px 0;
}

.ms-checkout-heading p {
    color: var(--muted);
    font-size: 11px;
}

.ms-order-preview {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 17px;
    margin-bottom: 20px;
    background: #f4e9e5;
    font-size: 12px;
}

.ms-order-preview strong {
    color: var(--dark);
}

.ms-checkout label.field-label {
    display: block;
    margin: 15px 0 7px;
    color: var(--dark);
    font-size: 10px;
    letter-spacing: 1px;
}

.ms-checkout input[type="text"],
.ms-checkout textarea,
.ms-checkout select {
    width: 100%;
    padding: 12px;
    border: 1px solid #e5d5d1;
    border-radius: 0;
    background: white;
    color: var(--ink);
    font: inherit;
    font-size: 12px;
}

.ms-checkout textarea {
    min-height: 72px;
    resize: vertical;
}

.ms-quantity-input {
    max-width: 110px;
}

.ms-payment-options {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.ms-payment-option {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 13px;
    border: 1px solid #e5d5d1;
    background: white;
    color: var(--dark);
    font-size: 11px;
    cursor: pointer;
}

.ms-payment-option input {
    accent-color: var(--dark);
}


/* CARD PAYMENT DEMO */

.ms-card-demo {
    display: none;
    margin-top: 15px;
    padding: 17px;
    border: 1px solid #e5d5d1;
    background: #f8efec;
}

.ms-card-demo.is-visible {
    display: block;
}

.ms-card-demo-title {
    color: var(--dark);
    font: 20px Georgia,serif;
    margin-bottom: 8px;
}

.ms-card-demo p {
    color: var(--muted);
    font-size: 10px;
    line-height: 1.7;
}


/* TOTAL */

.ms-checkout-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid #e5d5d1;
    font-size: 13px;
}

.ms-checkout-total strong {
    color: var(--dark);
    font: 25px Georgia,serif;
}


/* CONFIRM ORDER BUTTON */

.ms-place-order {
    display: flex !important;
    align-items: center;
    justify-content: center;
    visibility: visible !important;
    opacity: 1 !important;
    width: 100%;
    min-height: 56px;
    margin: 24px 0 12px;
    padding: 16px 20px;
    position: relative;
    z-index: 20;
    border: 2px solid #754c53 !important;
    border-radius: 2px;
    background: #754c53 !important;
    color: #ffffff !important;
    font-family: Arial, sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 2px;
    text-align: center;
    cursor: pointer;
    box-shadow: 0 5px 14px rgba(117,76,83,.22);
    transition: all .3s ease;
}

.ms-place-order:hover {
    background: #a96f78 !important;
    border-color: #a96f78 !important;
    color: #ffffff !important;
    transform: translateY(-2px);
}

.ms-place-order:disabled {
    background: #a96f78 !important;
    color: #ffffff !important;
    opacity: 1 !important;
    cursor: wait;
}


/* ORDER CONFIRMATION */

.ms-confirmation {
    display: none;
    text-align: center;
    padding: 15px 5px;
}

.ms-confirmation.is-visible {
    display: block;
}

.ms-confirmation-icon {
    width: 55px;
    height: 55px;
    display: grid;
    place-items: center;
    margin: 0 auto 20px;
    border: 1px solid var(--rose);
    border-radius: 50%;
    color: var(--rose);
    font-size: 25px;
}

.ms-confirmation h2 {
    font: 400 35px Georgia,serif;
}

.ms-confirmation p {
    color: var(--muted);
    font-size: 12px;
    line-height: 2;
}

.ms-confirmation-summary {
    margin: 22px 0;
    padding: 18px;
    background: #f4e9e5;
    text-align: left;
    font-size: 12px;
    line-height: 2.2;
    overflow-wrap: anywhere;
}

.ms-confirmation-summary strong {
    color: var(--dark);
}

.ms-confirmation button {
    padding: 13px 25px;
    border: 1px solid var(--dark);
    background: var(--dark);
    color: white;
    cursor: pointer;
    font-size: 10px;
    letter-spacing: 2px;
}


/* =========================================
   RESPONSIVE
========================================= */

@media(max-width:950px) {
    .ms-acc-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media(max-width:650px) {

    .ms-acc-hero {
        min-height: 560px;
        padding: 45px 8%;
    }

    .ms-acc-hero h1 {
        font-size: clamp(47px,11vw,65px);
    }

    .ms-acc-hero-overlay {
        background: linear-gradient(
            90deg,
            rgba(91,43,57,.79),
            rgba(121,61,76,.43)
        );
    }

    .ms-acc-kicker {
        font-size: 8px;
        letter-spacing: 2.5px;
    }

    .ms-acc-grid {
        padding: 15px 18px 65px;
        gap: 20px 14px;
    }

    .ms-acc-card {
        padding: 7px;
    }

    .ms-acc-card h3 {
        font-size: 17px;
    }

    .ms-checkout {
        padding: 28px 19px;
    }
}

@media(prefers-reduced-motion:reduce) {

    .ms-accessories .ms-acc-reveal {
        opacity: 1;
        transform: none;
        transition: none;
    }

    .ms-acc-hero-content > * {
        opacity: 1;
        animation: none;
    }

    .ms-acc-card,
    .ms-acc-image img {
        transition: none;
    }
}

</style>


<main class="ms-accessories">

    <!-- =====================================
         PARALLAX HERO
    ====================================== -->

    <section class="ms-acc-hero">

        <div class="ms-acc-hero-background">
            <img
                src="<?php echo esc_url($images_url . 'fashion-hero.jpg'); ?>"
                alt="ModeStudio accessories editorial"
            >
        </div>

        <div class="ms-acc-hero-overlay"></div>

        <div class="ms-acc-hero-content">

            <div class="ms-acc-kicker">
                MODESTUDIO · THE ACCESSORIES COLLECTION
            </div>

            <h1>
                The Art of<br>
                Finishing Touches.
            </h1>

            <p>
                Discover the little details that make a look unforgettable.
                A curated collection of timeless pieces, selected with love.
            </p>

            <a href="#ms-accessories-shop" class="ms-acc-hero-button">
                EXPLORE THE COLLECTION <span>↗</span>
            </a>

        </div>

    </section>


    <!-- =====================================
         INTRODUCTION
    ====================================== -->

    <section class="ms-acc-intro">

        <small>THE MODESTUDIO SELECTION</small>

        <h2>Details make the difference.</h2>

        <div class="ms-acc-divider"></div>

        <p>
            From delicate jewelry to everyday essentials, explore our
            selection of accessories designed to bring a little extra
            elegance to your personal style.
        </p>

    </section>


    <!-- =====================================
         ACCESSORIES COLLECTION
    ====================================== -->

    <section id="ms-accessories-shop" class="ms-acc-grid">

        <?php foreach ($accessories as $index => $item) :

            $image_path = get_template_directory() . '/assets/images/' . $item['image'];

            $image_url = file_exists($image_path)
                ? $images_url . $item['image']
                : $images_url . 'img02.jpg';

        ?>

            <article class="ms-acc-card">

                <div class="ms-acc-image">

                    <img
                        src="<?php echo esc_url($image_url); ?>"
                        alt="<?php echo esc_attr($item['name']); ?>"
                        loading="lazy"
                    >

                    <span class="ms-acc-number">
                        NO. <?php echo esc_html(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>
                    </span>

                </div>

                <div class="ms-acc-card-content">

                    <div class="ms-acc-category">
                        <?php echo esc_html($item['category']); ?>
                    </div>

                    <h3>
                        <?php echo esc_html($item['name']); ?>
                    </h3>

                    <p class="ms-acc-description">
                        <?php echo esc_html($item['description']); ?>
                    </p>

                    <div class="ms-acc-price">
                        €<?php echo number_format($item['price'], 2); ?>
                    </div>

                    <button
                        type="button"
                        class="ms-acc-buy"
                        data-name="<?php echo esc_attr($item['name']); ?>"
                        data-price="<?php echo esc_attr($item['price']); ?>"
                    >
                        BUY NOW
                    </button>

                </div>

            </article>

        <?php endforeach; ?>

    </section>


    <!-- =====================================
         CLOSING NOTE
    ====================================== -->

    <section class="ms-acc-note">

        <small>A LITTLE NOTE FROM MODESTUDIO</small>

        <h2>Your style, your story.</h2>

        <p>
            The perfect accessory is never just an accessory.
            It is the finishing detail that makes your style feel like you.
            Thank you for exploring our little boutique.
        </p>

    </section>

</main>


<!-- =========================================
     CHECKOUT MODAL
========================================= -->

<div class="ms-checkout-overlay" id="msCheckoutOverlay">

    <div
        class="ms-checkout"
        role="dialog"
        aria-modal="true"
        aria-labelledby="msCheckoutTitle"
    >

        <button
            type="button"
            class="ms-checkout-close"
            id="msCheckoutClose"
            aria-label="Close"
        >
            &times;
        </button>


        <!-- CHECKOUT FORM -->

        <div id="msCheckoutFormArea">

            <div class="ms-checkout-heading">

                <small>MODESTUDIO · YOUR ORDER</small>

                <h2 id="msCheckoutTitle">Checkout.</h2>

                <p>Complete your order details below.</p>

            </div>


            <div class="ms-order-preview">

                <span id="msSelectedProduct">
                    Selected product
                </span>

                <strong id="msSelectedPrice">
                    €0.00
                </strong>

            </div>


            <form id="msCheckoutForm">

                <label class="field-label" for="msCustomerName">
                    FULL NAME
                </label>

                <input
                    type="text"
                    id="msCustomerName"
                    maxlength="100"
                    placeholder="Your name"
                    required
                >


                <label class="field-label" for="msCustomerAddress">
                    DELIVERY ADDRESS
                </label>

                <textarea
                    id="msCustomerAddress"
                    maxlength="500"
                    placeholder="Enter your delivery address"
                    required
                ></textarea>


                <label class="field-label" for="msQuantity">
                    QUANTITY (MAXIMUM 3)
                </label>

                <input
                    class="ms-quantity-input"
                    type="number"
                    id="msQuantity"
                    min="1"
                    max="3"
                    value="1"
                    required
                >


                <label class="field-label">
                    PAYMENT METHOD
                </label>

                <div class="ms-payment-options">

                    <label class="ms-payment-option">

                        <input
                            type="radio"
                            name="msPayment"
                            value="Cash"
                            checked
                        >

                        Cash on delivery

                    </label>


                    <label class="ms-payment-option">

                        <input
                            type="radio"
                            name="msPayment"
                            value="Card"
                        >

                        Card

                    </label>

                </div>


                <!-- SCHOOL PROJECT CARD DEMO -->

                <div class="ms-card-demo" id="msCardDemo">

                    <div class="ms-card-demo-title">
                        Card payment name
                    </div>

                   

                    <label class="field-label" for="msCardholder">
                        CARDHOLDER NAME
                    </label>

                    <input
                        type="text"
                        id="msCardholder"
                        maxlength="100"
                        placeholder="Cardholder name"
                    >


                    <label class="field-label" for="msCardType">
                        CARD TYPE
                    </label>

                    <select id="msCardType">

                        <option value="Visa">Visa</option>

                        <option value="Mastercard">Mastercard</option>

                    </select>

                </div>


                <div class="ms-checkout-total">

                    <span>ORDER TOTAL</span>

                    <strong id="msCheckoutTotal">
                        €0.00
                    </strong>

                </div>


                <button
                    type="submit"
                    class="ms-place-order"
                    id="msPlaceOrder"
                >
                    CONFIRM MY ORDER
                </button>

            </form>

        </div>


        <!-- ORDER CONFIRMATION -->

        <div class="ms-confirmation" id="msConfirmation">

            <div class="ms-confirmation-icon">
                ✓
            </div>

            <small style="letter-spacing:3px;color:#bd858b;font-size:9px;">
                MODESTUDIO · ORDER RECEIVED
            </small>

            <h2>Thank you!</h2>

            <p>
                Your order has been saved successfully.
                Here is your order summary.
            </p>

            <div
                class="ms-confirmation-summary"
                id="msConfirmationSummary"
            ></div>

            <button type="button" id="msFinishOrder">
                CONTINUE EXPLORING
            </button>

        </div>

    </div>

</div>


<script>

/* =========================================
   ACCESSORIES CHECKOUT
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const overlay = document.getElementById('msCheckoutOverlay');
    const closeButton = document.getElementById('msCheckoutClose');
    const form = document.getElementById('msCheckoutForm');
    const formArea = document.getElementById('msCheckoutFormArea');
    const confirmation = document.getElementById('msConfirmation');
    const cardDemo = document.getElementById('msCardDemo');
    const cardholder = document.getElementById('msCardholder');

    const productName = document.getElementById('msSelectedProduct');
    const productPrice = document.getElementById('msSelectedPrice');
    const quantityInput = document.getElementById('msQuantity');
    const totalDisplay = document.getElementById('msCheckoutTotal');
    const submitButton = document.getElementById('msPlaceOrder');
    const summary = document.getElementById('msConfirmationSummary');

    let selectedName = '';
    let selectedPrice = 0;


    function money(amount) {
        return '€' + Number(amount).toFixed(2);
    }


    function escapeHTML(value) {

        return String(value).replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }


    function getQuantity() {

        let quantity = parseInt(quantityInput.value, 10);

        if (isNaN(quantity)) {
            quantity = 1;
        }

        quantity = Math.max(1, Math.min(3, quantity));

        quantityInput.value = quantity;

        return quantity;

    }


    function updateTotal() {

        totalDisplay.textContent = money(
            selectedPrice * getQuantity()
        );

    }


    /* OPEN CHECKOUT */

    document.querySelectorAll('.ms-acc-buy').forEach(function (button) {

        button.addEventListener('click', function () {

            selectedName = button.dataset.name;
            selectedPrice = Number(button.dataset.price);

            productName.textContent = selectedName;
            productPrice.textContent = money(selectedPrice);

            form.reset();

            quantityInput.value = 1;

            cardDemo.classList.remove('is-visible');
            cardholder.required = false;

            formArea.style.display = 'block';

            confirmation.classList.remove('is-visible');

            updateTotal();

            overlay.classList.add('is-open');

            document.body.style.overflow = 'hidden';

        });

    });


    /* PAYMENT METHOD */

    document.querySelectorAll('input[name="msPayment"]').forEach(function (radio) {

        radio.addEventListener('change', function () {

            const isCard = this.value === 'Card';

            cardDemo.classList.toggle('is-visible', isCard);

            cardholder.required = isCard;

        });

    });


    /* QUANTITY */

    quantityInput.addEventListener('input', updateTotal);
    quantityInput.addEventListener('change', updateTotal);


    /* CLOSE CHECKOUT */

    function closeCheckout() {

        overlay.classList.remove('is-open');

        document.body.style.overflow = '';

    }


    closeButton.addEventListener('click', closeCheckout);

    document.getElementById('msFinishOrder').addEventListener(
        'click',
        closeCheckout
    );


    overlay.addEventListener('click', function (event) {

        if (event.target === overlay) {
            closeCheckout();
        }

    });


    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            overlay.classList.contains('is-open')
        ) {
            closeCheckout();
        }

    });


    /* SUBMIT ORDER */

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        const name = document.getElementById('msCustomerName').value.trim();

        const address = document.getElementById('msCustomerAddress').value.trim();

        const quantity = getQuantity();

        const payment = document.querySelector(
            'input[name="msPayment"]:checked'
        ).value;


        if (!name || !address || quantity < 1 || quantity > 3) {
            return;
        }


        submitButton.disabled = true;

        submitButton.textContent = 'PLACING ORDER...';


        const data = new FormData();

        data.append('action', 'ms_place_accessory_order');

        data.append('nonce', window.msAccessoryOrder.nonce);

        data.append('name', name);

        data.append('address', address);

        data.append('product', selectedName);

        data.append('quantity', quantity);

        data.append('payment', payment);


        try {

            const response = await fetch(
                window.msAccessoryOrder.ajaxUrl,
                {
                    method: 'POST',
                    body: data,
                    credentials: 'same-origin'
                }
            );


            const result = await response.json();


            if (!result.success) {

                throw new Error(
                    result.data && result.data.message
                        ? result.data.message
                        : 'Could not save the order.'
                );

            }


            const order = result.data;


            summary.innerHTML = `
                <div>
                    <strong>Order number:</strong>
                    #${escapeHTML(order.order_id)}
                </div>

                <div>
                    <strong>Customer:</strong>
                    ${escapeHTML(name)}
                </div>

                <div>
                    <strong>Product:</strong>
                    ${escapeHTML(order.product)}
                </div>

                <div>
                    <strong>Quantity:</strong>
                    ${escapeHTML(order.quantity)} piece(s)
                </div>

                <div>
                    <strong>Payment:</strong>
                    ${escapeHTML(order.payment)}
                </div>

                <div>
                    <strong>Total:</strong>
                    €${escapeHTML(order.total)}
                </div>

                <div>
                    <strong>Status:</strong>
                    Order received
                </div>
            `;


            formArea.style.display = 'none';

            confirmation.classList.add('is-visible');


        } catch (error) {

            alert(
                error.message ||
                'Something went wrong. Please try again.'
            );

        } finally {

            submitButton.disabled = false;

            submitButton.textContent = 'CONFIRM MY ORDER';

        }

    });

});


/* =========================================
   ACCESSORIES — FLOAT IN + PARALLAX
========================================= */

document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.ms-accessories');

    if (!page) return;

    if (
        window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        return;
    }


    /* FLOAT IN ON SCROLL */

    const elements = page.querySelectorAll(`
        .ms-acc-intro,
        .ms-acc-card,
        .ms-acc-note
    `);


    elements.forEach(function (element) {

        element.classList.add('ms-acc-reveal');

    });


    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {

                entry.target.classList.add('is-visible');

                observer.unobserve(entry.target);

            }

        });

    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -40px 0px'
    });


    elements.forEach(function (element) {

        observer.observe(element);

    });


    /* HERO PARALLAX */

    const hero = page.querySelector('.ms-acc-hero');

    const image = page.querySelector(
        '.ms-acc-hero-background img'
    );


    if (!hero || !image) return;


    let ticking = false;


    function updateParallax() {

        const rect = hero.getBoundingClientRect();


        if (
            rect.bottom > 0 &&
            rect.top < window.innerHeight
        ) {

            const movement = Math.min(
                Math.max(-rect.top * 0.15, -40),
                90
            );

            image.style.transform =
                `translate3d(0, ${movement}px, 0)`;

        }

        ticking = false;

    }


    window.addEventListener('scroll', function () {

        if (!ticking) {

            window.requestAnimationFrame(updateParallax);

            ticking = true;

        }

    }, { passive: true });


    updateParallax();

});

</script>


<?php
// Provide the secure WordPress AJAX endpoint and nonce.
?>

<script>

window.msAccessoryOrder = {

    ajaxUrl: <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,

    nonce: <?php echo wp_json_encode(wp_create_nonce('ms_accessory_order_nonce')); ?>

};

</script>


<?php get_footer(); ?>

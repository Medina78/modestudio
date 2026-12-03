
<?php
/* Template Name: Contact — Say Hello */
get_header();

$contact_images = get_template_directory_uri() . '/assets/images/modestudio_magazine_editorial/';
?>

<main class="ms-contact-page" id="top">

    <!-- EDITORIAL PARALLAX HERO -->
    <section class="ms-contact-hero">

        <div class="ms-contact-hero-background">
            <img
                src="<?php echo esc_url( $contact_images . 'mag01-editorial.jpg' ); ?>"
                alt="ModeStudio magazine editorial"
            >
        </div>

        <div class="ms-contact-hero-overlay"></div>

        <div class="ms-contact-hero-frame"></div>

        <div class="ms-contact-hero-inner">

            <span class="ms-kicker">MODESTUDIO · THE EDITORIAL EXPERIENCE</span>

            <span class="ms-contact-hero-number">CHAPTER 04 — GET IN TOUCH</span>

            <h1>
                Let's start a<br>
                <em>conversation.</em>
            </h1>

            <p>
                Have a question, an idea, or something lovely to share?
                We'd be happy to hear from you.
            </p>

            <a href="#contact-form" class="ms-contact-hero-button">
                SEND US A NOTE <span>↗</span>
            </a>

        </div>

        <div class="ms-contact-hero-note">
            <span>MODESTUDIO®</span>
            <span>YOUR NOTE IS ALWAYS WELCOME ♡</span>
            <span>EST. 2026</span>
        </div>

        <span class="ms-contact-hero-side">A LITTLE HELLO GOES A LONG WAY</span>

    </section>


    <!-- CONTACT CONTENT -->
    <section class="ms-contact-section">

        <div class="ms-contact-intro">

            <span class="ms-kicker">THE INBOX IS OPEN</span>

            <h2>
                Every lovely<br>
                idea begins with <em>hello.</em>
            </h2>

            <p>
                Whether it's a question about fashion, a collaboration
                idea, or simply a little message, this is the place
                to reach us.
            </p>

            <div class="ms-contact-small-note">
                <span>♡</span>
                <p>Take your time. We'd love to read your message.</p>
            </div>

            <div class="ms-contact-details">
                <span>GET IN TOUCH</span>
            </div>

            <div class="ms-contact-editorial-stamp">
                <span>MS</span>
                <small>A NOTE FROM YOU<br>MEANS A LOT TO US</small>
            </div>

        </div>


        <!-- CONTACT FORM -->
        <div class="ms-contact-card" id="contact-form">

            <div class="ms-contact-card-heading">
                <span class="ms-kicker">SEND US A NOTE</span>
                <h3>We’re all <em>ears.</em></h3>
                <p>Fill in the little details below.</p>
            </div>

            <?php if ( ! empty( $GLOBALS['modestudio_contact_sent'] ) ) : ?>

                <div class="ms-form-success">
                    Your message has been sent. Thank you for reaching out ♡
                </div>

            <?php elseif ( ! empty( $GLOBALS['modestudio_contact_error'] ) ) : ?>

                <div class="ms-form-error">
                    Please check your details and try again.
                    If it still does not work, contact the site administrator.
                </div>

            <?php endif; ?>


            <form method="post" class="ms-contact-form">

                <?php wp_nonce_field( 'ms_contact', 'ms_contact_nonce' ); ?>

                <label for="ms-name">
                    YOUR NAME
                    <input
                        type="text"
                        id="ms-name"
                        name="ms_name"
                        placeholder="Your name"
                        autocomplete="name"
                        required
                    >
                </label>

                <label for="ms-email">
                    EMAIL ADDRESS
                    <input
                        type="email"
                        id="ms-email"
                        name="ms_email"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required
                    >
                </label>

                <label for="ms-message">
                    YOUR MESSAGE
                    <textarea
                        id="ms-message"
                        name="ms_message"
                        rows="6"
                        placeholder="Write your message here..."
                        required
                    ></textarea>
                </label>

                <button
                    class="ms-button"
                    type="submit"
                    name="ms_contact_submit"
                    value="1"
                >
                    Send your note <span>↗</span>
                </button>

                <p class="ms-contact-privacy">
                    Made with a little love, just for you ♡
                </p>

            </form>

        </div>

    </section>

</main>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const hero = document.querySelector('.ms-contact-hero');
    const heroImage = document.querySelector('.ms-contact-hero-background img');

    if (!hero || !heroImage) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion) return;

    let ticking = false;

    function updateContactParallax() {
        const rect = hero.getBoundingClientRect();
        const windowHeight = window.innerHeight;

        if (rect.bottom > 0 && rect.top < windowHeight) {
            const progress = (windowHeight - rect.top) / (windowHeight + rect.height);
            const movement = (progress - 0.5) * 90;

            heroImage.style.transform = 'translate3d(0, ' + movement + 'px, 0) scale(1.12)';
        }

        ticking = false;
    }

    window.addEventListener('scroll', function () {
        if (!ticking) {
            window.requestAnimationFrame(updateContactParallax);
            ticking = true;
        }
    }, { passive: true });

    updateContactParallax();


    /* FLOAT-IN REVEAL */

    const revealElements = document.querySelectorAll(
        '.ms-contact-intro, .ms-contact-card, .ms-contact-small-note, .ms-contact-editorial-stamp'
    );

    revealElements.forEach(function (element) {
        element.classList.add('ms-contact-reveal');
    });

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12
    });

    revealElements.forEach(function (element) {
        observer.observe(element);
    });

});
</script>

<?php get_footer(); ?>


<?php
/* Template Name: Contact — Say Hello */
get_header();
?>

<main class="ms-contact-page" id="top">

    <!-- CONTACT HERO -->
    <section class="ms-contact-hero">

        <div class="ms-contact-hero-inner">
            <span class="ms-kicker">A LITTLE HELLO GOES A LONG WAY</span>

            <h1>Let's start a<br><em>conversation.</em></h1>

            <p>
                Have a question, an idea, or something lovely to share?
                We'd be happy to hear from you.
            </p>

            <span class="ms-contact-flower">✿</span>
        </div>

        <div class="ms-contact-hero-note">
            <span>MODESTUDIO</span>
            <span>YOUR NOTE IS ALWAYS WELCOME ♡</span>
        </div>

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
                <p>Messages are sent to the site administrator email
                set in WordPress Settings → General.</p>
            </div>

        </div>


        <!-- CONTACT FORM -->
        <div class="ms-contact-card">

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

<?php get_footer(); ?>

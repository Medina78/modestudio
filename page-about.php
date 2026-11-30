
<?php
/* Template Name: About — ModeStudio */
get_header();

$about_images = get_template_directory_uri() . '/assets/images/';
?>

<main class="ms-about-page" id="top">

    <!-- HERO -->
    <section class="ms-about-hero">

        <div class="ms-about-topline">
            <span>MODESTUDIO / OUR STORY</span>
            <span>A CREATIVE FASHION SPACE · EST. 2026</span>
        </div>

        <div class="ms-about-hero-layout">

            <div class="ms-about-hero-copy">
                <span class="ms-about-kicker">WELCOME TO MODESTUDIO</span>

                <h1>
                    More than<br>
                    just <em>fashion.</em>
                </h1>

                <p>
                    A creative space inspired by personal style,
                    beautiful details and the endless possibilities
                    of fashion.
                </p>

                <a href="#our-story" class="ms-about-button">
                    GET TO KNOW US <span>↗</span>
                </a>
            </div>

            <div class="ms-about-hero-visual">
                <div class="ms-about-hero-image">
                    <img
                        src="<?php echo esc_url($about_images . 'about-hero.jpg'); ?>"
                        alt="ModeStudio pink fashion editorial"
                    >
                </div>

                <span class="ms-about-image-caption">
                    AN EXPRESSION OF STYLE
                </span>

                <span class="ms-about-image-star">✳</span>
            </div>

        </div>

        <div class="ms-about-hero-bottom">
            <span>STYLE · CREATIVITY · INDIVIDUALITY</span>
            <span>THE MODESTUDIO STORY</span>
        </div>

    </section>


    <!-- OUR STORY -->
    <section class="ms-about-story" id="our-story">

        <div class="ms-about-story-heading">
            <span class="ms-about-kicker">01 / THE BEGINNING</span>

            <h2>
                A world created<br>
                around <em>style.</em>
            </h2>
        </div>

        <div class="ms-about-story-content">

            <p>
                ModeStudio was created from a love for fashion,
                creativity and the little details that make
                personal style so special.
            </p>

            <p>
                It is a place to explore ideas, discover inspiration
                and appreciate fashion beyond trends. Every story,
                image and detail is part of a bigger creative world.
            </p>

            <span class="ms-about-story-signature">
                THE MODESTUDIO EDITORIAL
            </span>

        </div>

    </section>


    <!-- OUR PHILOSOPHY -->
    <section class="ms-about-philosophy">

        <div class="ms-about-philosophy-image">
            <img
                src="<?php echo esc_url($about_images . 'about-philosophy.jpg'); ?>"
                alt="Fashion and personal style inspiration"
                loading="lazy"
            >
        </div>

        <div class="ms-about-philosophy-copy">

            <span class="ms-about-kicker">02 / OUR PHILOSOPHY</span>

            <h2>
                Style is<br>
                deeply <em>personal.</em>
            </h2>

            <p>
                We believe fashion is a form of expression.
                It is about discovering what inspires you,
                embracing individuality and finding beauty
                in the details.
            </p>

            <span class="ms-about-philosophy-decoration">✳</span>

        </div>

    </section>


    <!-- OUR VALUES -->
    <section class="ms-about-values">

        <div class="ms-about-values-heading">
            <span class="ms-about-kicker">03 / WHAT WE LOVE</span>
            <h2>The little things that <em>matter.</em></h2>
        </div>

        <div class="ms-about-values-grid">

            <article class="ms-about-value">
                <span class="ms-about-value-number">01</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Creativity</h3>
                <p>
                    Celebrating fresh ideas, imagination
                    and creative perspectives.
                </p>
            </article>

            <article class="ms-about-value">
                <span class="ms-about-value-number">02</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Individuality</h3>
                <p>
                    Appreciating the personal touches
                    that make every style unique.
                </p>
            </article>

            <article class="ms-about-value">
                <span class="ms-about-value-number">03</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Inspiration</h3>
                <p>
                    Finding new ideas in fashion,
                    culture and everyday moments.
                </p>
            </article>

        </div>

    </section>


    <!-- A LITTLE NOTE FROM US -->
    <section class="ms-about-note">

        <div class="ms-about-note-image">
            <img
                src="<?php echo esc_url($about_images . 'about-note.jpg'); ?>"
                alt="Fashion editorial inspiration"
                loading="lazy"
            >
            <span class="ms-about-note-image-label">THE ART OF PERSONAL STYLE</span>
        </div>

        <div class="ms-about-note-copy">
            <span class="ms-about-kicker">04 / A LITTLE NOTE FROM US</span>

            <h2>
                Fashion is more<br>
                than what you <em>wear.</em>
            </h2>

            <p>
                It is the mood you create, the details you notice
                and the confidence that comes from expressing
                yourself. We believe inspiration can be found
                everywhere — in a beautiful silhouette, a new
                combination or a simple everyday moment.
            </p>

            <p>
                Here at ModeStudio, we celebrate the freedom
                to experiment, explore and make every look
                your own.
            </p>

            <span class="ms-about-story-signature">
                WITH LOVE, THE MODESTUDIO EDIT
            </span>
        </div>

    </section>


    <!-- OUR WORLD OF FASHION -->
    <section class="ms-about-world">

        <div class="ms-about-world-heading">
            <div>
                <span class="ms-about-kicker">05 / EXPLORE OUR WORLD</span>
                <h2>A world of endless <em>inspiration.</em></h2>
            </div>

            <p>
                Different perspectives. Beautiful details.
                One creative world.
            </p>
        </div>

        <div class="ms-about-world-grid">

            <article class="ms-about-world-card">
                <div class="ms-about-world-image">
                    <img
                        src="<?php echo esc_url($about_images . 'about-trends.jpg'); ?>"
                        alt="Fashion trends editorial"
                        loading="lazy"
                    >
                    <span>01</span>
                </div>

                <div class="ms-about-world-info">
                    <h3>Trends & Discoveries</h3>
                    <p>
                        Exploring fresh ideas, new directions
                        and the details shaping fashion.
                    </p>
                </div>
            </article>

            <article class="ms-about-world-card">
                <div class="ms-about-world-image">
                    <img
                        src="<?php echo esc_url($about_images . 'about-style.jpg'); ?>"
                        alt="Personal style editorial"
                        loading="lazy"
                    >
                    <span>02</span>
                </div>

                <div class="ms-about-world-info">
                    <h3>Personal Style</h3>
                    <p>
                        Finding inspiration in individuality
                        and the little things that make a look yours.
                    </p>
                </div>
            </article>

            <article class="ms-about-world-card">
                <div class="ms-about-world-image">
                    <img
                        src="<?php echo esc_url($about_images . 'about-inspiration.jpg'); ?>"
                        alt="Fashion inspiration moodboard"
                        loading="lazy"
                    >
                    <span>03</span>
                </div>

                <div class="ms-about-world-info">
                    <h3>Everyday Inspiration</h3>
                    <p>
                        Beautiful moments, creative ideas
                        and inspiration beyond the ordinary.
                    </p>
                </div>
            </article>

        </div>

    </section>


    <!-- EDITORIAL QUOTE -->
    <section class="ms-about-quote">

        <span class="ms-about-quote-star">✳</span>

        <span class="ms-about-kicker">A THOUGHT TO REMEMBER</span>

        <h2>
            "Your style is your story.<br>
            Make it <em>uniquely yours.</em>"
        </h2>

        <span class="ms-about-quote-credit">
            THE MODESTUDIO PHILOSOPHY
        </span>

    </section>



    <!-- FINAL SECTION: TWO EQUAL CONTAINERS -->
    <section class="ms-about-final">

        <!-- LEFT: VISION -->
        <div class="ms-about-final-card ms-about-vision-copy">

            <span class="ms-about-kicker">04 / THE VISION</span>

            <h2>
                Always evolving.<br>
                Always <em>inspired.</em>
            </h2>

            <p>
                Our vision is to create a little corner of the
                fashion world where inspiration feels endless
                and personal style has no boundaries.
            </p>

            <a
                href="<?php echo esc_url(home_url('/journal/')); ?>"
                class="ms-about-button"
            >
                EXPLORE OUR JOURNAL <span>↗</span>
            </a>

        </div>


        <!-- RIGHT: CLOSING -->
        <div class="ms-about-final-card ms-about-closing">

            <span class="ms-about-closing-star">✳</span>

            <span class="ms-about-kicker">THIS IS MODESTUDIO</span>

            <h2>
                Find your style.<br>
                Tell your <em>story.</em>
            </h2>

            <p>
                A little inspiration goes a long way.
            </p>

            <a
                href="<?php echo esc_url(home_url('/lookbook/')); ?>"
                class="ms-about-button"
            >
                DISCOVER THE LOOKBOOK <span>↗</span>
            </a>

        </div>

    </section>

</main>

<style>
/* IMAGE ENTRANCE */
@keyframes msImageEntrance {
    from {
        opacity: 0;
        transform: translateY(35px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* IMAGES */
.ms-about-page img {
    opacity: 0;
    animation: msImageEntrance 1s ease forwards;
    transition: scale 0.6s ease, filter 0.6s ease;
}

/* STAGGERED ENTRANCE */
.ms-about-page img:nth-of-type(2) {
    animation-delay: 0.15s;
}

.ms-about-page img:nth-of-type(3) {
    animation-delay: 0.3s;
}

/* HOVER */
.ms-about-page img:hover {
    scale: 1.04;
    filter: brightness(1.05);
}
</style>

<?php get_footer(); ?>

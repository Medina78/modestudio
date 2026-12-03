<?php
/* Template Name: About — ModeStudio */
get_header();

$about_images = get_template_directory_uri() . '/assets/images/';
$about_editorial = $about_images . 'modestudio_magazine_editorial/';
?>

<main class="ms-about-page" id="top">

    <!-- 01 — EDITORIAL HERO -->
    <section class="ms-about-hero">

        <div class="ms-about-topline">
            <span>MODESTUDIO / OUR STORY</span>
            <span>A CREATIVE FASHION SPACE · EST. 2026</span>
        </div>

        <div class="ms-about-hero-layout">

            <div class="ms-about-hero-visual">
                <div class="ms-about-hero-image">
                    <img
                        src="<?php echo esc_url($about_editorial . 'mag08-editorial.jpg'); ?>"
                        alt="ModeStudio editorial fashion cover"
                        fetchpriority="high"
                    >
                </div>
            </div>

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

            <span class="ms-about-image-caption">
                AN EXPRESSION OF STYLE
            </span>

            <span class="ms-about-image-star">✳</span>

        </div>

        <div class="ms-about-hero-bottom">
            <span>STYLE · CREATIVITY · INDIVIDUALITY</span>
            <span>THE MODESTUDIO STORY</span>
        </div>

    </section>


    <!-- 02 — OUR STORY -->
    <section class="ms-about-story" id="our-story">

        <div class="ms-about-story-heading" data-ms-reveal>
            <span class="ms-about-kicker">01 / THE BEGINNING</span>

            <h2>
                A world created<br>
                around <em>style.</em>
            </h2>

            <span class="ms-about-story-small">
                A CREATIVE JOURNEY THROUGH FASHION
            </span>
        </div>

        <div class="ms-about-story-content" data-ms-reveal>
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

            <p>
                From timeless influences to fresh perspectives,
                we celebrate the many ways fashion can inspire
                the way we see the world.
            </p>

            <span class="ms-about-story-signature">
                THE MODESTUDIO EDITORIAL
            </span>
        </div>

    </section>


    <!-- 03 — THE FACE OF THE EDIT: EXISTING WONYoung IMAGE -->
    <section class="ms-about-face">

        <div class="ms-about-face-image" data-ms-reveal>
            <img
                src="<?php echo esc_url($about_images . 'about-hero.jpg'); ?>"
                alt="Fashion editorial portrait featured in the ModeStudio edit"
                loading="lazy"
            >

            <span class="ms-about-face-image-label">
                THE FACE OF THE EDIT · NO. 001
            </span>
        </div>

        <div class="ms-about-face-copy" data-ms-reveal>
            <span class="ms-about-kicker">02 / THE EDITORIAL MUSE</span>

            <h2>
                An appreciation<br>
                for <em>inspiration.</em>
            </h2>

            <p>
                Fashion is filled with creative references,
                memorable visuals and people whose style
                inspires new ideas.
            </p>

            <p>
                This editorial moment is part of our visual
                world — a celebration of styling, aesthetics
                and the art of creating an unforgettable look.
            </p>

            <div class="ms-about-face-signature">
                <span>THE MODESTUDIO VISUAL DIARY</span>
                <span>✳</span>
            </div>
        </div>

    </section>


    <!-- 04 — OUR PHILOSOPHY -->
    <section class="ms-about-philosophy">

        <div class="ms-about-philosophy-image" data-ms-reveal>
            <img
                src="<?php echo esc_url($about_images . 'about-philosophy.jpg'); ?>"
                alt="Fashion and personal style inspiration"
                loading="lazy"
            >
            <span class="ms-about-photo-index">FIG. 01 — PERSONAL STYLE</span>
        </div>

        <div class="ms-about-philosophy-copy" data-ms-reveal>

            <span class="ms-about-kicker">03 / OUR PHILOSOPHY</span>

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

            <p>
                There is no single definition of personal style.
                It changes, grows and becomes a reflection
                of the ideas and moments that shape us.
            </p>

            <span class="ms-about-philosophy-decoration">✳</span>

        </div>

    </section>


    <!-- 05 — OUR VALUES -->
    <section class="ms-about-values">

        <div class="ms-about-values-heading" data-ms-reveal>
            <span class="ms-about-kicker">04 / WHAT WE LOVE</span>
            <h2>The little things that <em>matter.</em></h2>
            <p>
                Three ideas at the heart of everything we create.
            </p>
        </div>

        <div class="ms-about-values-grid">

            <article class="ms-about-value" data-ms-reveal>
                <span class="ms-about-value-number">01</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Creativity</h3>
                <p>
                    Celebrating fresh ideas, imagination
                    and creative perspectives.
                </p>
                <span class="ms-about-value-bottom">THINK BEYOND THE ORDINARY</span>
            </article>

            <article class="ms-about-value" data-ms-reveal>
                <span class="ms-about-value-number">02</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Individuality</h3>
                <p>
                    Appreciating the personal touches
                    that make every style unique.
                </p>
                <span class="ms-about-value-bottom">YOUR STYLE, YOUR STORY</span>
            </article>

            <article class="ms-about-value" data-ms-reveal>
                <span class="ms-about-value-number">03</span>
                <span class="ms-about-value-star">✳</span>
                <h3>Inspiration</h3>
                <p>
                    Finding new ideas in fashion,
                    culture and everyday moments.
                </p>
                <span class="ms-about-value-bottom">ALWAYS FINDING BEAUTY</span>
            </article>

        </div>

    </section>


    <!-- 06 — A LITTLE NOTE FROM US -->
    <section class="ms-about-note">

        <div class="ms-about-note-image" data-ms-reveal>
            <img
                src="<?php echo esc_url($about_images . 'about-note.jpg'); ?>"
                alt="Fashion editorial inspiration"
                loading="lazy"
            >
            <span class="ms-about-note-image-label">
                THE ART OF PERSONAL STYLE
            </span>
        </div>

        <div class="ms-about-note-copy" data-ms-reveal>
            <span class="ms-about-kicker">05 / A LITTLE NOTE FROM US</span>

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


    <!-- 07 — THE MODESTUDIO EDIT -->
    <section class="ms-about-edit">

        <div class="ms-about-edit-heading" data-ms-reveal>
            <span class="ms-about-kicker">06 / THE MODESTUDIO EDIT</span>
            <h2>Curated with a sense of <em>style.</em></h2>
            <p>
                A closer look at the creative corners that make
                ModeStudio what it is.
            </p>
        </div>

        <div class="ms-about-edit-grid">

            <article class="ms-about-edit-item" data-ms-reveal>
                <span class="ms-about-edit-number">01 — READ</span>
                <h3>The Journal</h3>
                <p>
                    Fashion stories, ideas, discoveries
                    and perspectives worth exploring.
                </p>
                <a href="<?php echo esc_url(home_url('/journal/')); ?>">
                    EXPLORE STORIES <span>↗</span>
                </a>
            </article>

            <article class="ms-about-edit-item" data-ms-reveal>
                <span class="ms-about-edit-number">02 — DISCOVER</span>
                <h3>The Lookbook</h3>
                <p>
                    A visual collection of inspiration,
                    style moments and editorial features.
                </p>
                <a href="<?php echo esc_url(home_url('/lookbook/')); ?>">
                    VIEW THE LOOKBOOK <span>↗</span>
                </a>
            </article>

            <article class="ms-about-edit-item" data-ms-reveal>
                <span class="ms-about-edit-number">03 — EXPLORE</span>
                <h3>Style Notes</h3>
                <p>
                    Little details, thoughtful tips
                    and ideas for your own style journey.
                </p>
                <a href="<?php echo esc_url(home_url('/style-notes/')); ?>">
                    READ STYLE NOTES <span>↗</span>
                </a>
            </article>

        </div>

    </section>


    <!-- 08 — OUR WORLD OF FASHION -->
    <section class="ms-about-world">

        <div class="ms-about-world-heading" data-ms-reveal>
            <div>
                <span class="ms-about-kicker">07 / EXPLORE OUR WORLD</span>
                <h2>A world of endless <em>inspiration.</em></h2>
            </div>

            <p>
                Different perspectives. Beautiful details.
                One creative world.
            </p>
        </div>

        <div class="ms-about-world-grid">

            <article class="ms-about-world-card" data-ms-reveal>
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

            <article class="ms-about-world-card" data-ms-reveal>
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

            <article class="ms-about-world-card" data-ms-reveal>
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


    <!-- 09 — EDITORIAL QUOTE -->
    <section class="ms-about-quote">

        <div data-ms-reveal>
            <span class="ms-about-quote-star">✳</span>
            <span class="ms-about-kicker">A THOUGHT TO REMEMBER</span>

            <h2>
                "Your style is your story.<br>
                Make it <em>uniquely yours.</em>"
            </h2>

            <span class="ms-about-quote-credit">
                THE MODESTUDIO PHILOSOPHY
            </span>
        </div>

    </section>


    <!-- 10 — FINAL EDITORIAL CARDS -->
    <section class="ms-about-final">

        <div class="ms-about-final-card ms-about-vision-copy" data-ms-reveal>

            <span class="ms-about-kicker">08 / THE VISION</span>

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


        <div class="ms-about-final-card ms-about-closing" data-ms-reveal>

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

    <div class="ms-about-end-note" data-ms-reveal>
        <span>MODESTUDIO</span>
        <span>AN EDITORIAL WORLD OF STYLE & INSPIRATION</span>
        <span>✳</span>
    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const page = document.querySelector('.ms-about-page');

    if (!page) {
        return;
    }

    const revealItems = page.querySelectorAll('[data-ms-reveal]');

    if (!('IntersectionObserver' in window)) {
        revealItems.forEach(function (item) {
            item.classList.add('is-visible');
        });
        return;
    }

    page.classList.add('ms-about-reveal-ready');

    const revealObserver = new IntersectionObserver(function (entries, observer) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.12,
        rootMargin: '0px 0px -35px 0px'
    });

    revealItems.forEach(function (item, index) {
        item.style.setProperty('--ms-reveal-delay', (index % 4) * 90 + 'ms');
        revealObserver.observe(item);
    });

        // Subtle hero parallax movement
    const hero = page.querySelector('.ms-about-hero');
    const heroImage = page.querySelector('.ms-about-hero-image img');

    if (
        hero &&
        heroImage &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        let ticking = false;

        function updateHeroParallax() {
            const heroPosition = hero.getBoundingClientRect();
            const movement = Math.max(
                -35,
                Math.min(35, heroPosition.top * -0.08)
            );

            heroImage.style.transform =
                'scale(1.12) translate3d(0, ' + movement + 'px, 0)';

            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(updateHeroParallax);
                ticking = true;
            }
        }, { passive: true });

        updateHeroParallax();
    }
});
</script>

<?php get_footer(); ?>
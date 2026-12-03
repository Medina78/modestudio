<?php
/* Template Name: Journal — Editorial Archive */
get_header();

$image_path = get_template_directory_uri() . '/assets/images/';

if ( ! function_exists( 'ms_journal_image' ) ) {
    function ms_journal_image( $filename, $alt, $class = '' ) {
        $url = get_template_directory_uri() . '/assets/images/' . $filename;

        return '<img class="' . esc_attr( $class ) . '" src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
    }
}
?>

<main class="ms-journal-page" id="top">

    <!-- HERO -->
    <section class="ms-journal-hero">

        <div class="ms-journal-hero-background">
            <?php echo ms_journal_image( 'img02.jpg', 'ModeStudio fashion editorial cover', 'ms-journal-hero-background-image' ); ?>
        </div>

        <div class="ms-journal-hero-overlay"></div>

        <div class="ms-journal-hero-inner">

            <div class="ms-journal-topline">
                <span>MODESTUDIO <i>/</i> THE JOURNAL</span>
                <span>ISSUE NO. 001 <i>·</i> THE FASHION EDITION</span>
            </div>

            <div class="ms-journal-hero-content">

                <span class="ms-journal-kicker">
                    <span class="ms-journal-kicker-line"></span>
                    THE WORLD OF MODESTUDIO
                </span>

                <h1>
                    A closer look<br>
                    at the world of<br>
                    <em>fashion.</em>
                </h1>

                <p>
                    Stories, creative minds and timeless moments
                    that shape the way we see fashion.
                </p>

                <div class="ms-journal-hero-actions">
                    <a href="#journal-stories" class="ms-journal-button ms-journal-button-light">
                        EXPLORE THE JOURNAL <span>↗</span>
                    </a>
                    <span class="ms-journal-hero-note">A CREATIVE SPACE FOR THE CURIOUS</span>
                </div>

            </div>

            <div class="ms-journal-hero-side">
                <span class="ms-journal-hero-side-number">01</span>
                <span class="ms-journal-hero-side-line"></span>
                <span>THE ART<br>OF FASHION</span>
            </div>

            <div class="ms-journal-hero-bottom">
                <span>FASHION <i>·</i> CULTURE <i>·</i> CREATIVITY</span>
                <span>CURATED BY MODESTUDIO</span>
                <a href="#journal-stories" aria-label="Scroll to journal stories">SCROLL TO DISCOVER ↓</a>
            </div>

        </div>

        <span class="ms-journal-hero-decoration">✳</span>

    </section>


    <!-- INTRODUCTION -->
    <section class="ms-journal-intro" id="journal-stories">

        <div class="ms-journal-intro-top">
            <span>EST. 2026</span>
            <span class="ms-journal-intro-star">✳</span>
            <span>AN EDITORIAL SPACE</span>
        </div>

        <div class="ms-journal-intro-content">

            <div class="ms-journal-intro-heading">
                <span class="ms-journal-kicker">BEYOND THE OUTFIT</span>

                <h2>
                    Fashion is more than<br>
                    <em>what we wear.</em>
                </h2>
            </div>

            <div class="ms-journal-intro-text">
                <span class="ms-journal-intro-number">01 / THE JOURNAL</span>

                <p>
                    It is history, imagination, craftsmanship and culture.
                    Discover the stories, creative ideas and little details
                    behind the ever-evolving world of fashion.
                </p>

                <a href="#journal-collection" class="ms-journal-text-link">
                    STEP INTO OUR WORLD <span>↗</span>
                </a>
            </div>

        </div>

        <div class="ms-journal-intro-bottom">
            <span>THOUGHTFULLY CURATED</span>
            <span>✳</span>
            <span>ALWAYS INSPIRING</span>
        </div>

    </section>


    <!-- EDITORIAL COLLECTION -->
    <section class="ms-journal-collection" id="journal-collection">

        <div class="ms-journal-section-heading">

            <div>
                <span class="ms-journal-kicker">THE EDITORIAL COLLECTION</span>
                <h2>Explore the <em>stories.</em></h2>
            </div>

            <div class="ms-journal-section-heading-side">
                <span>FOUR EDITORIAL CHAPTERS</span>
                <span class="ms-journal-heading-decoration">✳</span>
            </div>

        </div>


        <div class="ms-journal-story-grid">

            <!-- STORY 01 -->
            <article class="ms-journal-story ms-journal-culture" id="culture">

                <a href="#culture-feature" class="ms-journal-story-image-link" aria-label="Discover Fashion Culture">
                    <div class="ms-journal-story-image">
                        <?php echo ms_journal_image( 'fashion-culture.jpg', 'Fashion culture editorial' ); ?>
                        <span class="ms-journal-image-number">01</span>
                        <span class="ms-journal-image-arrow">↗</span>
                        <span class="ms-journal-image-label">CULTURE</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <div class="ms-journal-story-meta">
                        <span>01 — 04</span>
                        <span>CULTURE & EXPRESSION</span>
                    </div>

                    <h3>Fashion <em>Culture</em></h3>

                    <p>
                        Explore how fashion reflects identity, creativity
                        and the changing world around us.
                    </p>

                    <a href="#culture-feature" class="ms-journal-read-link">
                        DISCOVER THE STORY <span>↗</span>
                    </a>
                </div>

            </article>


            <!-- STORY 02 -->
            <article class="ms-journal-story ms-journal-designer" id="designer">

                <a href="#designer-feature" class="ms-journal-story-image-link" aria-label="Discover Fashion Spotlight">
                    <div class="ms-journal-story-image">
                        <?php echo ms_journal_image( 'fashion-spotlight.jpg', 'Fashion spotlight editorial' ); ?>
                        <span class="ms-journal-image-number">02</span>
                        <span class="ms-journal-image-arrow">↗</span>
                        <span class="ms-journal-image-label">SPOTLIGHT</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <div class="ms-journal-story-meta">
                        <span>02 — 04</span>
                        <span>FASHION IN FOCUS</span>
                    </div>

                    <h3>Fashion <em>Spotlight</em></h3>

                    <p>
                        Discover inspiring looks, creative vision
                        and the details that make fashion unforgettable.
                    </p>

                    <a href="#designer-feature" class="ms-journal-read-link">
                        DISCOVER THE SPOTLIGHT <span>↗</span>
                    </a>
                </div>

            </article>


            <!-- STORY 03 -->
            <article class="ms-journal-story ms-journal-history" id="history">

                <a href="#history-feature" class="ms-journal-story-image-link" aria-label="Explore Fashion History">
                    <div class="ms-journal-story-image">
                        <?php echo ms_journal_image( 'fashion-history.jpg', 'Fashion history editorial' ); ?>
                        <span class="ms-journal-image-number">03</span>
                        <span class="ms-journal-image-arrow">↗</span>
                        <span class="ms-journal-image-label">HISTORY</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <div class="ms-journal-story-meta">
                        <span>03 — 04</span>
                        <span>THROUGH THE DECADES</span>
                    </div>

                    <h3>Fashion <em>History</em></h3>

                    <p>
                        Revisit iconic eras, unforgettable silhouettes
                        and the moments that changed fashion.
                    </p>

                    <a href="#history-feature" class="ms-journal-read-link">
                        EXPLORE THE PAST <span>↗</span>
                    </a>
                </div>

            </article>


            <!-- STORY 04 -->
            <article class="ms-journal-story ms-journal-edit" id="fashion-edit">

                <a href="#edit-feature" class="ms-journal-story-image-link" aria-label="Read The Fashion Edit">
                    <div class="ms-journal-story-image">
                        <?php echo ms_journal_image( 'fashion-edit.jpg', 'Fashion edit editorial photograph' ); ?>
                        <span class="ms-journal-image-number">04</span>
                        <span class="ms-journal-image-arrow">↗</span>
                        <span class="ms-journal-image-label">THE EDIT</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <div class="ms-journal-story-meta">
                        <span>04 — 04</span>
                        <span>THE MODESTUDIO VIEW</span>
                    </div>

                    <h3>The Fashion <em>Edit</em></h3>

                    <p>
                        Thoughtful perspectives, interesting discoveries
                        and conversations from the fashion world.
                    </p>

                    <a href="#edit-feature" class="ms-journal-read-link">
                        READ THE EDIT <span>↗</span>
                    </a>
                </div>

            </article>

        </div>

    </section>


    <!-- CHAPTER NOTES -->
    <section class="ms-journal-chapters">

        <div class="ms-journal-chapters-heading">
            <span class="ms-journal-kicker">A LITTLE MORE TO EXPLORE</span>
            <p>Four perspectives. One endless love for fashion.</p>
        </div>

        <div class="ms-journal-chapter-grid">

            <article class="ms-journal-chapter" id="culture-feature">
                <span class="ms-journal-chapter-number">01</span>
                <span class="ms-journal-chapter-symbol">✳</span>
                <span class="ms-journal-chapter-label">CULTURE & EXPRESSION</span>
                <h3>Style tells<br><em>a story.</em></h3>
                <p>
                    The way we dress can reflect our ideas, influences,
                    creativity and the world we live in.
                </p>
                <a href="#culture">BACK TO CHAPTER ↗</a>
            </article>

            <article class="ms-journal-chapter" id="designer-feature">
                <span class="ms-journal-chapter-number">02</span>
                <span class="ms-journal-chapter-symbol">✳</span>
                <span class="ms-journal-chapter-label">FASHION IN FOCUS</span>
                <h3>Details make<br><em>the difference.</em></h3>
                <p>
                    Discover the thoughtful ideas, artistic choices
                    and inspiration behind memorable fashion moments.
                </p>
                <a href="#designer">BACK TO CHAPTER ↗</a>
            </article>

            <article class="ms-journal-chapter" id="history-feature">
                <span class="ms-journal-chapter-number">03</span>
                <span class="ms-journal-chapter-symbol">✳</span>
                <span class="ms-journal-chapter-label">THROUGH THE DECADES</span>
                <h3>Inspired by<br><em>the past.</em></h3>
                <p>
                    Every decade leaves a mark. Explore the influences
                    that continue to inspire modern fashion.
                </p>
                <a href="#history">BACK TO CHAPTER ↗</a>
            </article>

            <article class="ms-journal-chapter" id="edit-feature">
                <span class="ms-journal-chapter-number">04</span>
                <span class="ms-journal-chapter-symbol">✳</span>
                <span class="ms-journal-chapter-label">THE MODESTUDIO VIEW</span>
                <h3>Curated with<br><em>curiosity.</em></h3>
                <p>
                    A collection of ideas, observations and discoveries
                    selected through the ModeStudio point of view.
                </p>
                <a href="#fashion-edit">BACK TO CHAPTER ↗</a>
            </article>

        </div>

    </section>


    <!-- EDITORIAL FEATURE -->
    <section class="ms-journal-feature">

        <div class="ms-journal-feature-image-wrap">
            <div class="ms-journal-feature-image">
                <?php echo ms_journal_image( 'fashion-era.jpg', 'Vintage fashion magazines and editorial archives' ); ?>
            </div>
            <span class="ms-journal-feature-image-caption">AN ARCHIVE OF INSPIRATION — 2026</span>
        </div>

        <div class="ms-journal-feature-copy">

            <span class="ms-journal-kicker">A NOTE FROM MODESTUDIO</span>

            <span class="ms-journal-feature-index">THE EDITORIAL NOTE / 001</span>

            <h2>
                Every era has<br>
                its own <em>story.</em>
            </h2>

            <p>
                From the elegance of the past to the creativity
                of today, fashion continues to evolve. What makes
                it special is the story behind every idea, every
                detail and every new perspective.
            </p>

            <div class="ms-journal-feature-divider"></div>

            <span class="ms-journal-feature-signature">
                THE MODESTUDIO EDITORIAL
            </span>

            <span class="ms-journal-feature-star">✳</span>

        </div>

    </section>


    <!-- QUOTE STRIP -->
    <section class="ms-journal-quote">

        <span class="ms-journal-quote-mark">“</span>

        <p>
            An appreciation for the details,<br>
            the stories and the art of getting dressed.
        </p>

        <span class="ms-journal-quote-credit">THE MODESTUDIO POINT OF VIEW</span>

    </section>


    <!-- CLOSING -->
    <section class="ms-journal-signoff">

        <div class="ms-journal-signoff-topline">
            <span>THE END OF THIS ISSUE</span>
            <span>✳</span>
            <span>THE BEGINNING OF ANOTHER STORY</span>
        </div>

        <span class="ms-journal-signoff-star">✳</span>

        <span class="ms-journal-kicker">ENDLESSLY INSPIRED</span>

        <h2>
            Stay curious.<br>
            Stay <em>inspired.</em>
        </h2>

        <p>
            A world of ideas, stories and fashion worth discovering.
        </p>

        <a href="<?php echo esc_url( home_url( '/lookbook/' ) ); ?>"
           class="ms-journal-button ms-journal-button-dark">
            EXPLORE THE LOOKBOOK <span>↗</span>
        </a>

        <span class="ms-journal-signoff-footnote">MODESTUDIO — MADE FOR THE LOVE OF FASHION</span>

    </section>

</main>

<?php get_footer(); ?>
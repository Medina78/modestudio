
<?php
/* Template Name: Journal — Editorial Archive */
get_header();

$image_path = get_template_directory_uri() . '/assets/images/';

function ms_journal_image($filename, $alt, $class = '') {
    $url = get_template_directory_uri() . '/assets/images/' . $filename;

    return '<img class="' . esc_attr($class) . '" src="' . esc_url($url) . '" alt="' . esc_attr($alt) . '" loading="lazy">';
}
?>

<main class="ms-journal-page" id="top">

    <!-- JOURNAL HERO -->
    <section class="ms-journal-hero">

        <div class="ms-journal-topline">
            <span>MODESTUDIO / THE JOURNAL</span>
            <span>ISSUE NO. 001 · THE FASHION EDITION</span>
        </div>

        <div class="ms-journal-hero-layout">

            <div class="ms-journal-hero-copy">
                <span class="ms-journal-kicker">THE WORLD OF MODESTUDIO</span>

                <h1>
                    A closer look<br>
                    at the world of<br>
                    <em>fashion.</em>
                </h1>

                <p>
                    Stories, creative minds and timeless moments
                    that shape the way we see fashion.
                </p>

                <a href="#journal-stories" class="ms-journal-button">
                    EXPLORE THE JOURNAL <span>↗</span>
                </a>
            </div>

            <div class="ms-journal-hero-visual">
                <div class="ms-journal-hero-photo">
                    <?php echo ms_journal_image('fashion-hero.jpg', 'ModeStudio fashion editorial'); ?>
                </div>

                <span class="ms-journal-hero-number">01 / 04</span>
                <span class="ms-journal-hero-caption">THE ART OF FASHION</span>
                <span class="ms-journal-hero-star">✳</span>
            </div>

        </div>

        <div class="ms-journal-hero-bottom">
            <span>FASHION · CULTURE · CREATIVITY</span>
            <span>CURATED BY MODESTUDIO</span>
        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="ms-journal-intro" id="journal-stories">

        <span class="ms-journal-kicker">BEYOND THE OUTFIT</span>

        <h2>
            Fashion is more than<br>
            <em>what we wear.</em>
        </h2>

        <p>
            It is history, imagination, craftsmanship and culture.
            Discover the stories and creative ideas behind the world
            of fashion.
        </p>

        <span class="ms-journal-intro-decoration">✳</span>

    </section>


    <!-- EDITORIAL STORIES -->
    <section class="ms-journal-collection">

        <div class="ms-journal-section-heading">
            <div>
                <span class="ms-journal-kicker">THE EDITORIAL COLLECTION</span>
                <h2>Explore the <em>stories.</em></h2>
            </div>
            <span class="ms-journal-section-count">FOUR EDITORIAL CHAPTERS</span>
        </div>

        <div class="ms-journal-story-grid">

            <!-- FASHION CULTURE -->
            <article class="ms-journal-story ms-journal-culture" id="culture">

                <a href="#culture-feature" class="ms-journal-story-image-link">
                    <div class="ms-journal-story-image ms-journal-image-culture">
                        <?php echo ms_journal_image('fashion-culture.jpg', 'Fashion culture editorial'); ?>
                        <span class="ms-journal-image-number">01</span>
                        <span class="ms-journal-image-arrow">↗</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <span class="ms-journal-story-category">CULTURE & EXPRESSION</span>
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


            <!-- FASHION SPOTLIGHT -->
            <article class="ms-journal-story ms-journal-designer" id="designer">

                <a href="#designer-feature" class="ms-journal-story-image-link">
                    <div class="ms-journal-story-image ms-journal-image-designer">
                        <?php echo ms_journal_image('fashion-spotlight.jpg', 'Fashion spotlight editorial'); ?>
                        <span class="ms-journal-image-number">02</span>
                        <span class="ms-journal-image-arrow">↗</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <span class="ms-journal-story-category">FASHION IN FOCUS</span>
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


            <!-- FASHION HISTORY -->
            <article class="ms-journal-story ms-journal-history" id="history">

                <a href="#history-feature" class="ms-journal-story-image-link">
                    <div class="ms-journal-story-image ms-journal-image-history">
                        <?php echo ms_journal_image('fashion-history.jpg', 'Fashion history editorial'); ?>
                        <span class="ms-journal-image-number">03</span>
                        <span class="ms-journal-image-arrow">↗</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <span class="ms-journal-story-category">THROUGH THE DECADES</span>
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


            <!-- THE FASHION EDIT -->
            <article class="ms-journal-story ms-journal-edit" id="fashion-edit">

                <a href="#edit-feature" class="ms-journal-story-image-link">
                    <div class="ms-journal-story-image ms-journal-image-edit">
                        <?php echo ms_journal_image('fashion-edit.jpg', 'Korean model fashion edit editorial'); ?>
                        <span class="ms-journal-image-number">04</span>
                        <span class="ms-journal-image-arrow">↗</span>
                    </div>
                </a>

                <div class="ms-journal-story-info">
                    <span class="ms-journal-story-category">THE MODESTUDIO VIEW</span>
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


    <!-- EDITORIAL FEATURE -->
    <section class="ms-journal-feature">

        <div class="ms-journal-feature-image">
            <?php echo ms_journal_image('fashion-era.jpg', 'Vintage fashion magazines and editorial archives'); ?>
        </div>

        <div class="ms-journal-feature-copy">
            <span class="ms-journal-kicker">A NOTE FROM MODESTUDIO</span>

            <h2>
                Every era has<br>
                its own <em>story.</em>
            </h2>

            <p>
                From the elegance of the past to the creativity
                of today, fashion continues to evolve. What makes
                it special is the story behind every idea.
            </p>

            <span class="ms-journal-feature-signature">
                THE MODESTUDIO EDITORIAL
            </span>
        </div>

    </section>


    <!-- CLOSING -->
    <section class="ms-journal-signoff">

        <span class="ms-journal-signoff-star">✳</span>

        <span class="ms-journal-kicker">ENDLESSLY INSPIRED</span>

        <h2>
            Stay curious.<br>
            Stay <em>inspired.</em>
        </h2>

        <p>
            A world of ideas, stories and fashion worth discovering.
        </p>

        <a href="<?php echo esc_url(home_url('/lookbook/')); ?>"
           class="ms-journal-button">
            EXPLORE THE LOOKBOOK <span>↗</span>
        </a>

    </section>

</main>

<?php get_footer(); ?>

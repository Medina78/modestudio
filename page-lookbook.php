
<?php
/**
 * Template Name: Lookbook — Visual Stories
 */
get_header();
?>

<main class="ms-lookbook-page" id="top">

    <!-- LOOKBOOK HERO -->
    <section class="ms-lookbook-intro">

        <div class="ms-lookbook-intro-top">
            <span class="ms-kicker">A VISUAL PLAYGROUND</span>
            <span class="ms-lookbook-edition">VOL. 01 / THE VISUAL EDIT</span>
        </div>

        <div class="ms-lookbook-hero-layout">

            <div class="ms-lookbook-title-wrap">
                <span class="ms-lookbook-small-note">STYLE • BEAUTY • INSPIRATION</span>

                <h1 class="ms-lookbook-title">
                    The art of<br>
                    getting <em>dressed.</em>
                </h1>

                <p>
                    A collection of outfits, beautiful details and little
                    moments of inspiration from the ModeStudio world.
                </p>

                <a class="ms-lookbook-hero-link" href="#lookbook-collection">
                    EXPLORE THE LOOKBOOK <span>↗</span>
                </a>
            </div>

            <div class="ms-lookbook-hero-image-wrap">

                <div class="ms-lookbook-hero-image">
                    <img
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/img01.jpg'); ?>"
                        alt="ModeStudio fashion editorial"
                    >
                </div>

                <span class="ms-lookbook-image-caption">
                    A LITTLE STYLE INSPIRATION
                </span>

                <span class="ms-lookbook-hero-star">✳</span>

            </div>

        </div>

        <div class="ms-lookbook-hero-bottom">
            <span>CURATED WITH LOVE</span>
            <span>SCROLL TO DISCOVER ↓</span>
        </div>

    </section>


    <!-- EDITORIAL INTRO -->
    <section class="ms-lookbook-editorial">

        <span class="ms-lookbook-editorial-number">01 — 03</span>

        <div class="ms-lookbook-editorial-content">
            <span class="ms-kicker">THE MOODBOARD</span>

            <h2>Collected <em>moments.</em></h2>

            <p>
                Inspiration is everywhere — in the colours we love,
                the pieces we collect and the details that make an outfit special.
            </p>
        </div>

        <span class="ms-lookbook-editorial-decoration">✳</span>

    </section>


    <!-- DYNAMIC LOOKBOOK POSTS -->
    <section class="ms-lookbook-collection" id="lookbook-collection">

        <div class="ms-lookbook-section-heading">

            <div>
                <span class="ms-kicker">THE LATEST EDIT</span>
                <h2>Our visual <em>diary.</em></h2>
            </div>

            <span class="ms-lookbook-count">04 STORIES</span>

        </div>


        <?php
        $lookbook_slugs = array(
    'the-art-of-personal-style',
    'accessories',
    'fashion-style',
    'inspiration',
    'the-beauty-of-little-details',
    'outfits-worth-remembering'
);

        $lookbook_query = new WP_Query(array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => 6,
            'post_name__in'       => $lookbook_slugs,
            'orderby'             => 'post_name__in',
            'ignore_sticky_posts' => true,
        ));
        ?>


        <div class="ms-lookbook-grid">

            <?php if ($lookbook_query->have_posts()) : ?>

                <?php
                $lookbook_number = 1;

                while ($lookbook_query->have_posts()) :
                    $lookbook_query->the_post();
                ?>

                    <article class="ms-lookbook-card">

                        <!-- POST IMAGE -->
                        <a class="ms-lookbook-image-link"
                           href="<?php the_permalink(); ?>">

                            <div class="ms-lookbook-image">

                                <?php if (has_post_thumbnail()) : ?>

                                    <?php
                                    the_post_thumbnail('large', array(
                                        'alt' => get_the_title(),
                                    ));
                                    ?>

                                <?php else : ?>

                                    <div class="ms-lookbook-placeholder">
                                        <span>ADD A FEATURED IMAGE</span>
                                    </div>

                                <?php endif; ?>

                                <span class="ms-lookbook-image-number">
                                    <?php
                                    echo esc_html(
                                        sprintf('%02d', $lookbook_number)
                                    );
                                    ?>
                                </span>

                                <span class="ms-lookbook-image-arrow">↗</span>

                            </div>

                        </a>


                        <!-- POST INFORMATION -->
                        <div class="ms-lookbook-card-info">

                            <div class="ms-lookbook-card-meta">

                                <span class="ms-lookbook-card-category">

                                    <?php
                                    $categories = get_the_category();

                                    if (!empty($categories)) {
                                        echo esc_html($categories[0]->name);
                                    } else {
                                        echo 'THE JOURNAL';
                                    }
                                    ?>

                                </span>

                                <span class="ms-lookbook-card-date">
                                    <?php echo esc_html(get_the_date('M j, Y')); ?>
                                </span>

                            </div>


                            <h3>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>


                            <div class="ms-lookbook-excerpt">
                                <?php echo esc_html(get_the_excerpt()); ?>
                            </div>


                            <a class="ms-lookbook-read-more"
                               href="<?php the_permalink(); ?>">
                                READ THE STORY <span>↗</span>
                            </a>

                        </div>

                    </article>

                <?php
                    $lookbook_number++;
                endwhile;

                wp_reset_postdata();

            else :
            ?>

                <div class="ms-lookbook-empty">

                    <span class="ms-kicker">YOUR STORY STARTS HERE</span>

                    <h3>Something lovely is coming.</h3>

                    <p>
                        Publish your four Lookbook posts and add featured images
                        to see them appear in this collection.
                    </p>

                    <a href="<?php echo esc_url(admin_url('post-new.php')); ?>">
                        CREATE YOUR FIRST POST ↗
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- CLOSING SECTION -->
    <section class="ms-lookbook-closing">

        <span class="ms-kicker">A LITTLE MORE INSPIRATION</span>

        <h2>Keep discovering <em>beautiful things.</em></h2>

        <a href="<?php echo esc_url(home_url('/journal/')); ?>">
            VISIT THE JOURNAL ↗
        </a>

    </section>

</main>

<?php get_footer(); ?>


<?php get_header(); ?>

<main class="ms-search-page">

    <!-- SEARCH HERO -->
    <section class="ms-search-hero">

        <span class="ms-kicker">THE MODESTUDIO SEARCH EDIT</span>

        <h1>
            Your style
            <em>discoveries.</em>
        </h1>

        <p>
            Find inspiration, explore new ideas and discover
            stories that match your style.
        </p>

        <div class="ms-search-form">
            <?php get_search_form(); ?>
        </div>

        <?php if ( get_search_query() ) : ?>
            <span class="ms-search-query">
                SHOWING RESULTS FOR:
                <strong><?php echo esc_html(get_search_query()); ?></strong>
            </span>
        <?php endif; ?>

        <span class="ms-search-decoration">✿</span>

    </section>


    <!-- SEARCH RESULTS -->
    <section class="ms-search-results">

        <?php if ( have_posts() ) : ?>

            <div class="ms-search-results-heading">

                <div>
                    <span class="ms-kicker">A COLLECTION OF STORIES</span>
                    <h2>Explore the <em>edit.</em></h2>
                </div>

                <span class="ms-search-count">
                    <?php
                    global $wp_query;
                    echo esc_html($wp_query->found_posts);
                    ?>
                    STORIES FOUND
                </span>

            </div>


            <div class="ms-post-grid ms-search-grid">

                <?php
                while ( have_posts() ) :
                    the_post();

                    get_template_part(
                        'template-parts/content',
                        'card'
                    );

                endwhile;
                ?>

            </div>


            <div class="ms-pagination">
                <?php the_posts_pagination(); ?>
            </div>


        <?php else : ?>

            <div class="ms-empty-state">

                <span class="ms-empty-flower">♡</span>

                <span class="ms-kicker">A LITTLE DETOUR</span>

                <h2>
                    Nothing found
                    <em>just yet.</em>
                </h2>

                <p>
                    We couldn't find a story matching your search.
                    Try another word or explore something new.
                </p>

                <div class="ms-empty-search">
                    <?php get_search_form(); ?>
                </div>

                <a href="<?php echo esc_url(home_url('/lookbook/')); ?>"
                   class="ms-search-back">
                    Explore Look Book ↗
                </a>

            </div>

        <?php endif; ?>

    </section>

</main>

<?php get_footer(); ?>

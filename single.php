
<?php get_header(); ?>

<main class="ms-single-page">

    <?php while (have_posts()) : the_post(); ?>

        <div class="ms-single-frame">

            <!-- POST HEADER -->
            <header class="ms-single-header">

                <a class="ms-back-link"
                   href="<?php echo esc_url(home_url('/lookbook/')); ?>">
                    ← BACK TO LOOKBOOK
                </a>

                <div class="ms-single-cats">
                    <?php the_category(' / '); ?>
                </div>

                <h1><?php the_title(); ?></h1>

                <div class="ms-single-meta">
                    <?php echo esc_html(get_the_date('F j, Y')); ?>
                    <span>✳</span>
                    BY <?php the_author(); ?>
                </div>

            </header>


            <!-- FEATURED IMAGE -->
            <?php if (has_post_thumbnail()) : ?>

                <div class="ms-single-featured">
                    <?php the_post_thumbnail('modestudio-feature'); ?>
                </div>

            <?php endif; ?>


            <!-- POST CONTENT -->
            <article class="ms-single-content">

                <?php the_content(); ?>

                <?php wp_link_pages(); ?>

            </article>

            <div class="ms-single-frame-signature">
                <span>✳</span>
                A MODESTUDIO STORY
                <span>✳</span>
            </div>

        </div>


        <!-- END OF STORY -->
        <section class="ms-single-bottom">

            <span class="ms-kicker">END OF STORY</span>

            <h2>Keep exploring <em>your style.</em></h2>

            <a class="ms-button ms-button-dark"
               href="<?php echo esc_url(home_url('/journal/')); ?>">
                MORE STORIES <span>↗</span>
            </a>

        </section>


        <?php if (comments_open() || get_comments_number()) : ?>
            <?php comments_template(); ?>
        <?php endif; ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>

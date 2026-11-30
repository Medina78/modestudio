<?php get_header(); ?>
<main class="ms-archive-page ms-section-pad">
    <div class="ms-page-intro">
        <span class="ms-kicker">THE MODESTUDIO JOURNAL</span>
        <h1>Stories for<br><em>your own style.</em></h1>
        <p>Fashion, culture, ideas and inspiration.</p>
    </div>
    <?php if ( have_posts() ) : ?>
        <div class="ms-post-grid">
            <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?>
        </div>
        <div class="ms-pagination"><?php the_posts_pagination(); ?></div>
    <?php else : ?>
        <div class="ms-empty-state"><h3>No stories yet.</h3><p>Publish your first post from the WordPress dashboard.</p></div>
    <?php endif; ?>
</main>
<?php get_footer(); ?>

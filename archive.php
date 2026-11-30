<?php get_header(); ?>
<main class="ms-archive-page ms-section-pad">
    <div class="ms-page-intro">
        <span class="ms-kicker">BROWSE THE EDIT</span>
        <h1><?php the_archive_title(); ?></h1>
        <?php the_archive_description( '<div class="ms-archive-description">', '</div>' ); ?>
    </div>
    <?php if ( have_posts() ) : ?>
        <div class="ms-post-grid">
            <?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'card' ); endwhile; ?>
        </div>
        <div class="ms-pagination"><?php the_posts_pagination(); ?></div>
    <?php else : ?><p>There are no stories here yet.</p><?php endif; ?>
</main>
<?php get_footer(); ?>

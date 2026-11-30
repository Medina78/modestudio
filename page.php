<?php get_header(); ?>
<main class="ms-page-content ms-section-pad">
    <?php while ( have_posts() ) : the_post(); ?>
        <div class="ms-page-intro"><span class="ms-kicker">MODESTUDIO</span><h1><?php the_title(); ?></h1></div>
        <div class="ms-page-prose"><?php the_content(); ?></div>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>

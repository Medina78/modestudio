<article <?php post_class( 'ms-post-card' ); ?>>
    <a class="ms-card-image" href="<?php the_permalink(); ?>">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'modestudio-card' ); ?>
        <?php else : ?>
            <div class="ms-image-placeholder"><span>MODESTUDIO / JOURNAL</span></div>
        <?php endif; ?>
        <span class="ms-card-arrow">↗</span>
    </a>
    <div class="ms-card-meta">
        <span><?php echo esc_html( get_the_date( 'M j, Y' ) ); ?></span>
        <?php
        $cats = get_the_category();
        if ( ! empty( $cats ) ) {
            echo '<span>' . esc_html( $cats[0]->name ) . '</span>';
        }
        ?>
    </div>
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p><?php echo esc_html( get_the_excerpt() ); ?></p>
    <a class="ms-read-link" href="<?php the_permalink(); ?>">Read story <span>↗</span></a>
</article>


<?php
/**
 * ModeStudio — Elegant Comments Template
 */

if ( post_password_required() ) {
    return;
}
?>

<section id="comments" class="ms-comments">

    <div class="ms-comments-heading">
        <span class="ms-comments-kicker">A LITTLE CONVERSATION</span>
        <h2>The <em>Conversation</em></h2>

        <?php if ( have_comments() ) : ?>
            <p>
                <?php
                printf(
                    esc_html(
                        _n(
                            '%s lovely thought',
                            '%s lovely thoughts',
                            get_comments_number(),
                            'modestudio'
                        )
                    ),
                    number_format_i18n( get_comments_number() )
                );
                ?>
            </p>
        <?php else : ?>
            <p>Be the first to share your thoughts.</p>
        <?php endif; ?>
    </div>

    <?php if ( have_comments() ) : ?>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
                'format'      => 'html5',
            ) );
            ?>
        </ol>

        <?php the_comments_navigation(); ?>

    <?php endif; ?>

    <?php
    comment_form( array(
        'title_reply'          => 'Leave a Reply',
        'title_reply_before'   => '<h2 id="reply-title">',
        'title_reply_after'    => '</h2>',
        'label_submit'         => 'Post Your Comment',
        'comment_notes_before' => '<p class="comment-notes">We would love to hear your thoughts.</p>',
        'comment_notes_after'  => '',
        'comment_field'        => '
            <p class="comment-form-comment">
                <label for="comment">YOUR MESSAGE</label>
                <textarea id="comment" name="comment" placeholder="Write your thoughts here..." required></textarea>
            </p>
        ',
        'class_submit'         => 'ms-comment-submit',
    ) );
    ?>

</section>

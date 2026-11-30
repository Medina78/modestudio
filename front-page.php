
<?php
/**
 * Front Page - ModeStudio
 */

get_header();

$hero_title = get_theme_mod(
    'ms_home_title',
    'Style is a way to say who you are.'
);

$hero_text = get_theme_mod(
    'ms_home_text',
    'A little inspiration, a little creativity, and a lot of personal style. Discover ideas, stories and details that make every look your own.'
);

$hero_image = get_theme_mod('ms_home_image');

if (!$hero_image) {
    $hero_image = get_template_directory_uri() . '/assets/images/img02.jpg';
}
?>

<main class="ms-front-page">

    <style>
        .ms-front-page {
            --front-ink: #382d32;
            --front-muted: #82747a;
            --front-rose: #d98fa6;
            --front-pink: #f5e2e8;
            --front-cream: #fffaf7;
            color: var(--front-ink);
            overflow: hidden;
        }

        .ms-front-hero {
            width: 100%;
            min-height: 590px;
            padding: 65px 5.5%;
            background: var(--front-cream);
            display: grid;
            grid-template-columns: 1fr 0.95fr;
            align-items: center;
            gap: 65px;
            position: relative;
            box-sizing: border-box;
            overflow: hidden;
        }

        .ms-front-hero::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: #f8e9ed;
            top: -220px;
            left: -100px;
            opacity: .7;
        }

        .ms-front-copy {
            position: relative;
            z-index: 2;
            max-width: 570px;
            padding: 15px 0;
        }

        .ms-front-kicker {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #b77b90;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .ms-front-kicker::before {
            content: "";
            width: 27px;
            height: 1px;
            background: var(--front-rose);
        }

        .ms-front-title {
            font-family: "Playfair Display", Georgia, serif;
            font-size: clamp(39px, 4.3vw, 59px);
            line-height: 1.12;
            font-weight: 500;
            letter-spacing: -1.8px;
            margin: 0 0 23px;
            max-width: 570px;
            color: var(--front-ink);
        }

        .ms-front-title span {
            color: var(--front-rose);
            font-style: italic;
        }

        .ms-front-description {
            max-width: 440px;
            color: var(--front-muted);
            font-size: 15px;
            line-height: 1.9;
            margin: 0 0 31px;
        }

        .ms-front-actions {
            display: flex;
            align-items: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .ms-front-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 15px 27px;
            background: #d995aa;
            color: white !important;
            border: 1px solid #d995aa;
            border-radius: 3px;
            text-decoration: none !important;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            transition: .3s ease;
        }

        .ms-front-button:hover {
            background: #bd778f;
            border-color: #bd778f;
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(185, 112, 139, .2);
        }

        .ms-front-secondary {
            color: var(--front-ink);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-decoration: none;
            border-bottom: 1px solid #d9a3b3;
            padding-bottom: 5px;
            transition: .3s;
        }

        .ms-front-secondary:hover {
            color: #bd778f;
        }

        .ms-front-visual {
            position: relative;
            width: 100%;
            max-width: 590px;
            height: 455px;
            justify-self: end;
            padding: 13px;
            border: 1px solid #ead2da;
            background: white;
            box-sizing: border-box;
            animation: msFrontAppear .9s ease both;
        }

        .ms-front-visual::before {
            content: "";
            position: absolute;
            inset: 25px -13px -13px 25px;
            border: 1px solid #e5c2ce;
            z-index: 0;
        }

        .ms-front-image {
            width: 100%;
            height: 100%;
            position: relative;
            z-index: 1;
            display: block;
            object-fit: cover;
            object-position: center;
        }

        .ms-front-image-note {
            position: absolute;
            z-index: 2;
            bottom: 31px;
            left: 31px;
            background: rgba(255, 250, 247, .95);
            padding: 16px 21px;
            max-width: 205px;
            box-shadow: 0 8px 25px rgba(70, 40, 50, .08);
        }

        .ms-front-image-note small {
            display: block;
            color: #b77b90;
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .ms-front-image-note strong {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 19px;
            font-weight: 500;
        }

        .ms-front-star {
            position: absolute;
            z-index: 3;
            top: -22px;
            right: 22px;
            color: #d995aa;
            font-size: 38px;
            animation: msFrontFloat 4s ease-in-out infinite;
        }

        .ms-front-intro {
            padding: 65px 7%;
            background: white;
            text-align: center;
        }

        .ms-front-eyebrow {
            color: #bd8295;
            text-transform: uppercase;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 13px;
        }

        .ms-front-intro h2 {
            font-family: "Playfair Display", Georgia, serif;
            font-weight: 500;
            font-size: clamp(29px, 3.3vw, 40px);
            line-height: 1.25;
            margin: 0 auto 15px;
            max-width: 650px;
        }

        .ms-front-intro p {
            color: var(--front-muted);
            max-width: 570px;
            margin: auto;
            line-height: 1.8;
            font-size: 14px;
        }

        .ms-front-posts {
            padding: 65px 6%;
            background: #fff8f8;
        }

        .ms-front-posts-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .ms-front-posts-heading h2 {
            font-family: "Playfair Display", Georgia, serif;
            font-size: 36px;
            font-weight: 500;
            margin: 10px 0;
        }

        .ms-front-post-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 25px;
            max-width: 1250px;
            margin: auto;
        }

        .ms-front-post-card {
            background: white;
            border: 1px solid #f0dfe4;
            padding: 12px;
            transition: .3s ease;
        }

        .ms-front-post-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(100, 60, 75, .08);
        }

        .ms-front-post-image {
            display: block;
            width: 100%;
            height: 245px;
            object-fit: cover;
        }

        .ms-front-post-placeholder {
            height: 245px;
            background: #f3e4e9;
            display: grid;
            place-items: center;
            color: #b77b90;
            font-family: "Playfair Display", Georgia, serif;
            font-size: 25px;
        }

        .ms-front-post-content {
            padding: 19px 12px 13px;
        }

        .ms-front-post-content small {
            color: #b77b90;
            font-size: 10px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .ms-front-post-content h3 {
            font-family: "Playfair Display", Georgia, serif;
            font-weight: 500;
            font-size: 22px;
            line-height: 1.35;
            margin: 10px 0;
        }

        .ms-front-post-content h3 a {
            color: var(--front-ink);
            text-decoration: none;
        }

        .ms-front-post-content p {
            color: var(--front-muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .ms-front-post-link {
            display: inline-block;
            margin-top: 8px;
            color: #bd778f;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        @keyframes msFrontAppear {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes msFrontFloat {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-9px) rotate(12deg); }
        }

        @media (max-width: 900px) {
            .ms-front-hero {
                grid-template-columns: 1fr 0.9fr;
                gap: 30px;
                padding: 55px 4%;
                min-height: 510px;
            }

            .ms-front-title {
                font-size: 43px;
            }

            .ms-front-visual {
                height: 380px;
            }
        }

        @media (max-width: 680px) {
            .ms-front-hero {
                grid-template-columns: 1fr;
                padding: 55px 7%;
                gap: 35px;
            }

            .ms-front-copy {
                max-width: 100%;
            }

            .ms-front-title {
                font-size: 39px;
            }

            .ms-front-description {
                font-size: 14px;
            }

            .ms-front-visual {
                width: calc(100% - 13px);
                height: 350px;
                justify-self: start;
            }

            .ms-front-intro {
                padding: 50px 7%;
            }

            .ms-front-posts {
                padding: 50px 6%;
            }

            .ms-front-post-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .ms-front-visual,
            .ms-front-star {
                animation: none;
            }

            .ms-front-post-card,
            .ms-front-button {
                transition: none;
            }
        }
    </style>

    <!-- HERO -->
    <section class="ms-front-hero">

        <div class="ms-front-copy">

            <div class="ms-front-kicker">
                Welcome to ModeStudio
            </div>

            <h1 class="ms-front-title">
                <?php echo wp_kses_post($hero_title); ?>
            </h1>

            <p class="ms-front-description">
                <?php echo esc_html($hero_text); ?>
            </p>

            <div class="ms-front-actions">

                <a class="ms-front-button"
                   href="<?php echo esc_url(get_permalink(get_option('page_for_posts')) ?: home_url('/journal/')); ?>">
                    Explore Journal
                </a>

                <a class="ms-front-secondary"
                   href="<?php echo esc_url(home_url('/about/')); ?>">
                    Our Story
                </a>

            </div>

        </div>

        <div class="ms-front-visual">

            <span class="ms-front-star">✳</span>

            <img
                class="ms-front-image"
                src="<?php echo esc_url($hero_image); ?>"
                alt="ModeStudio editorial style"
            >

            <div class="ms-front-image-note">
                <small>THE MODE EDIT</small>
                <strong>Find your own style.</strong>
            </div>

        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="ms-front-intro">

        <div class="ms-front-eyebrow">
            A world of inspiration
        </div>

        <h2>
            Little details. Beautiful stories.
        </h2>

        <p>
            Explore a creative space filled with inspiration, personal style,
            thoughtful ideas and stories worth discovering.
        </p>

    </section>


    <!-- LATEST POSTS -->
    <section class="ms-front-posts">

        <div class="ms-front-posts-heading">
            <div class="ms-front-eyebrow">From the journal</div>
            <h2>Latest stories</h2>
        </div>

        <div class="ms-front-post-grid">

            <?php
            $mode_posts = new WP_Query(array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
                'post_status'    => 'publish'
            ));

            if ($mode_posts->have_posts()) :

                while ($mode_posts->have_posts()) :
                    $mode_posts->the_post();
            ?>

                <article class="ms-front-post-card">

                    <a href="<?php the_permalink(); ?>">

                        <?php if (has_post_thumbnail()) : ?>

                            <?php the_post_thumbnail('large', array(
                                'class' => 'ms-front-post-image',
                                'alt'   => the_title_attribute(array('echo' => false))
                            )); ?>

                        <?php else : ?>

                            <div class="ms-front-post-placeholder">
                                ModeStudio
                            </div>

                        <?php endif; ?>

                    </a>

                    <div class="ms-front-post-content">

                        <small>
                            <?php echo esc_html(get_the_date('F j, Y')); ?>
                        </small>

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p>
                            <?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?>
                        </p>

                        <a class="ms-front-post-link"
                           href="<?php the_permalink(); ?>">
                            Read the story →
                        </a>

                    </div>

                </article>

            <?php
                endwhile;

            else :
            ?>

                <p style="grid-column:1/-1;text-align:center;color:#82747a;">
                    Your latest stories will appear here once you publish posts.
                </p>

            <?php
            endif;

            wp_reset_postdata();
            ?>

        </div>

    </section>

</main>

<?php get_footer(); ?>

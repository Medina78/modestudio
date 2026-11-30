
<?php
/* Template Name: Style Notes — Explore Topics */
get_header();

$notes_images = get_template_directory_uri() . '/assets/images/';
?>

<main class="ms-notes-page" id="top">

    <!-- HERO -->
    <section class="notes-hero">
        <div class="notes-hero-content">
            <span class="notes-eyebrow">THE STYLE EDIT · 01</span>

            <h1>
                Find your
                <em>feeling.</em>
            </h1>

            <p>
                A little inspiration, a little creativity,
                and a whole lot of personal style.
                Discover ideas to make every outfit feel like you.
            </p>

            <a href="#notes-rules" class="notes-hero-button">
                Explore the guide <span>↗</span>
            </a>
        </div>

        <div class="notes-hero-image">
            <img
                src="<?php echo esc_url($notes_images . 'notes-hero.jpg'); ?>"
                alt="Soft pink Korean fashion outfit"
            >

            <span class="notes-image-caption">
                A softer kind of style.
            </span>
        </div>

        <div class="notes-hero-side">
            <span>YOUR STYLE JOURNAL</span>
            <span>EST. MMXXVI</span>
        </div>
    </section>


    <!-- INTRO -->
    <section class="notes-intro">
        <span class="notes-eyebrow">A NOTE TO REMEMBER</span>

        <h2>
            Style is not about having more.
            <em>It's about choosing well.</em>
        </h2>

        <p>
            The best outfits are often the simplest ones.
            Explore little details, thoughtful combinations
            and timeless pieces that make getting dressed special.
        </p>

        <span class="notes-intro-flower">✿</span>
    </section>


    <!-- FASHION RULES -->
    <section class="notes-rules" id="notes-rules">

        <div class="notes-section-heading">
            <div>
                <span class="notes-eyebrow">THE LITTLE STYLE GUIDE</span>
                <h2>Four rules to <em>remember.</em></h2>
            </div>

            <span class="notes-heading-number">01 — 04</span>
        </div>

        <div class="notes-rules-grid">

            <article class="notes-rule-card">
                <span class="notes-card-number">01</span>
                <span class="notes-card-icon">✿</span>
                <h3>Keep it balanced</h3>
                <p>
                    Combine relaxed pieces with more structured
                    ones to create a harmonious outfit.
                </p>
                <span class="notes-card-tag">THE FOUNDATION</span>
            </article>

            <article class="notes-rule-card">
                <span class="notes-card-number">02</span>
                <span class="notes-card-icon">♡</span>
                <h3>Choose your palette</h3>
                <p>
                    Start with a few complementary colours
                    and let them guide your outfit.
                </p>
                <span class="notes-card-tag">COLOUR STORY</span>
            </article>

            <article class="notes-rule-card">
                <span class="notes-card-number">03</span>
                <span class="notes-card-icon">✧</span>
                <h3>Notice the details</h3>
                <p>
                    Small details like jewellery, buttons
                    and textures can complete a look.
                </p>
                <span class="notes-card-tag">THE FINISHING TOUCH</span>
            </article>

            <article class="notes-rule-card">
                <span class="notes-card-number">04</span>
                <span class="notes-card-icon">୨୧</span>
                <h3>Stay comfortable</h3>
                <p>
                    Your clothes should feel comfortable
                    and work for your everyday activities.
                </p>
                <span class="notes-card-tag">PERSONAL STYLE</span>
            </article>

        </div>
    </section>


    <!-- OUTFIT FORMULA -->
    <section class="notes-formula">

        <div class="notes-formula-image">
            <img
                src="<?php echo esc_url($notes_images . 'notes-outfit.jpg'); ?>"
                alt="Pink and cream outfit inspiration"
            >

            <span class="notes-photo-label">
                THE EVERYDAY EDIT
            </span>
        </div>

        <div class="notes-formula-content">
            <span class="notes-eyebrow">STYLE NOTES · 02</span>

            <h2>
                The art of a
                <em>simple outfit.</em>
            </h2>

            <p>
                Creating an outfit does not need to be complicated.
                Begin with a few pieces that work beautifully together.
            </p>

            <div class="notes-formula-list">

                <div class="notes-formula-item">
                    <span>01</span>
                    <div>
                        <strong>Start with a basic</strong>
                        <small>A simple top or favourite shirt.</small>
                    </div>
                </div>

                <div class="notes-formula-item">
                    <span>02</span>
                    <div>
                        <strong>Add a second layer</strong>
                        <small>A cardigan, blazer or light jacket.</small>
                    </div>
                </div>

                <div class="notes-formula-item">
                    <span>03</span>
                    <div>
                        <strong>Finish with details</strong>
                        <small>Shoes, a bag and subtle accessories.</small>
                    </div>
                </div>

            </div>

            <span class="notes-handwritten">
                less, but lovely ♡
            </span>
        </div>
    </section>


    <!-- FASHION FACTS -->
    <section class="notes-facts">

        <div class="notes-section-heading">
            <div>
                <span class="notes-eyebrow">A LITTLE FASHION KNOWLEDGE</span>
                <h2>Did you <em>know?</em></h2>
            </div>

            <span class="notes-heading-number">03 — 04</span>
        </div>

        <div class="notes-facts-grid">

            <article class="notes-fact-card">
                <span class="notes-fact-icon">♡</span>
                <span class="notes-fact-label">COLOUR</span>
                <h3>Neutrals are versatile.</h3>
                <p>
                    Cream, beige, grey and navy can work
                    as a foundation for many different looks.
                </p>
            </article>

            <article class="notes-fact-card">
                <span class="notes-fact-icon">✧</span>
                <span class="notes-fact-label">TEXTURE</span>
                <h3>Mixing textures adds interest.</h3>
                <p>
                    Combining cotton, knitwear and denim
                    can make a simple outfit feel more considered.
                </p>
            </article>

            <article class="notes-fact-card">
                <span class="notes-fact-icon">✿</span>
                <span class="notes-fact-label">DETAILS</span>
                <h3>Small touches matter.</h3>
                <p>
                    A thoughtful accessory can bring
                    an outfit together.
                </p>
            </article>

        </div>
    </section>


    <!-- DETAIL EDIT -->
    <section class="notes-detail">

        <div class="notes-detail-heading">
            <span class="notes-eyebrow">THE FINISHING TOUCH</span>
            <h2>It's all in the <em>details.</em></h2>
            <p>
                Three little elements that make an outfit feel complete.
            </p>
        </div>

        <div class="notes-detail-grid">

            <article class="notes-detail-card">
                <div class="notes-detail-image">
                    <img
                        src="<?php echo esc_url($notes_images . 'notes-accessories.jpg'); ?>"
                        alt="Elegant fashion accessories"
                    >
                </div>

                <span>01 / ACCESSORIES</span>
                <h3>The little extras</h3>
                <p>
                    Jewellery, hair accessories and delicate details.
                </p>
            </article>

            <article class="notes-detail-card">
                <div class="notes-detail-image">
                    <img
                        src="<?php echo esc_url($notes_images . 'notes-shoes.jpg'); ?>"
                        alt="Elegant shoes inspiration"
                    >
                </div>

                <span>02 / SHOES</span>
                <h3>Step by step</h3>
                <p>
                    Choose shoes that complement the occasion
                    and your outfit.
                </p>
            </article>

            <article class="notes-detail-card">
                <div class="notes-detail-image">
                    <img
                        src="<?php echo esc_url($notes_images . 'notes-bags.jpg'); ?>"
                        alt="Pink and cream handbag inspiration"
                    >
                </div>

                <span>03 / BAGS</span>
                <h3>A lovely finishing touch</h3>
                <p>
                    A practical bag can also become
                    a beautiful part of your look.
                </p>
            </article>

        </div>
    </section>


    <!-- STYLE CHECKLIST -->
    <section class="notes-checklist">

        <div class="notes-checklist-paper">

            <span class="notes-eyebrow">BEFORE YOU HEAD OUT</span>

            <h2>Your little style <em>checklist.</em></h2>

            <p>
                A few thoughtful reminders before finishing your outfit.
            </p>

            <div class="notes-checklist-items">

                <label class="notes-check">
                    <input type="checkbox">
                    <span class="notes-check-box"></span>
                    <span>Does everything feel comfortable?</span>
                </label>

                <label class="notes-check">
                    <input type="checkbox">
                    <span class="notes-check-box"></span>
                    <span>Do the colours work well together?</span>
                </label>

                <label class="notes-check">
                    <input type="checkbox">
                    <span class="notes-check-box"></span>
                    <span>Have I chosen the right accessories?</span>
                </label>

                <label class="notes-check">
                    <input type="checkbox">
                    <span class="notes-check-box"></span>
                    <span>Is my outfit suitable for the day?</span>
                </label>

            </div>

            <div class="notes-checklist-footer">
                <span>TAKE YOUR TIME.</span>
                <span>♡</span>
            </div>

        </div>
    </section>


    <!-- WEEKLY MOODBOARD -->
    <section class="notes-moodboard">

        <div class="notes-section-heading">
            <div>
                <span class="notes-eyebrow">A COLLECTION OF INSPIRATION</span>
                <h2>This week's <em>moodboard.</em></h2>
            </div>

            <span class="notes-heading-number">04 — 04</span>
        </div>

        <div class="notes-moodboard-grid">

            <div class="notes-mood-image notes-mood-large">
                <img
                    src="<?php echo esc_url($notes_images . 'notes-moodboard-1.jpg'); ?>"
                    alt="Weekly pastel fashion inspiration"
                >
            </div>

            <div class="notes-mood-image">
                <img
                    src="<?php echo esc_url($notes_images . 'notes-moodboard-2.jpg'); ?>"
                    alt="Soft pink fashion moodboard"
                >
            </div>

            <div class="notes-mood-image">
                <img
                    src="<?php echo esc_url($notes_images . 'notes-moodboard-3.jpg'); ?>"
                    alt="Cream and pink editorial moodboard"
                >
            </div>

            <div class="notes-mood-quote">
                <span>✿</span>
                <p>
                    Wear what makes you feel
                    <em>like yourself.</em>
                </p>
                <small>A LITTLE REMINDER</small>
            </div>

        </div>
    </section>


    <!-- EXPLORE CATEGORIES -->
    <section class="notes-categories">

        <div class="notes-section-heading">
            <div>
                <span class="notes-eyebrow">KEEP EXPLORING</span>
                <h2>Choose your <em>chapter.</em></h2>
            </div>
        </div>

        <div class="notes-category-grid">

            <?php
            $categories = get_categories(array(
                'hide_empty' => false,
            ));

            $tones = array(
                'notes-tone-rose',
                'notes-tone-cream',
                'notes-tone-lilac',
                'notes-tone-peach',
                'notes-tone-pink',
                'notes-tone-sand',
            );

            if ( ! empty($categories) ) :
                foreach ( $categories as $i => $category ) :
            ?>

                <a
                    class="notes-category-card <?php echo esc_attr($tones[$i % count($tones)]); ?>"
                    href="<?php echo esc_url(get_category_link($category->term_id)); ?>"
                >
                    <span>
                        CHAPTER / <?php echo esc_html(str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT)); ?>
                    </span>

                    <strong>
                        <?php echo esc_html($category->name); ?>
                    </strong>

                    <small>
                        <?php echo esc_html($category->count); ?> stories
                    </small>

                    <i>↗</i>
                </a>

            <?php
                endforeach;
            else :
            ?>

                <p>
                    Add your fashion categories under
                    Dashboard → Posts → Categories.
                </p>

            <?php endif; ?>

        </div>
    </section>


    <!-- CLOSING -->
    <section class="notes-closing">

        <span class="notes-eyebrow">A FINAL LITTLE NOTE</span>

        <h2>
            Your style.
            <em>Your story.</em>
        </h2>

        <p>
            Let your wardrobe be a collection of things
            you genuinely enjoy wearing.
        </p>

        <a href="#top" class="notes-hero-button">
            Back to the beginning <span>↑</span>
        </a>

        <span class="notes-closing-flower">✿</span>

    </section>

</main>

<?php get_footer(); ?>

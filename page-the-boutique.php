
<?php
/**
 * Template Name: Boutique — ModeStudio Edit
 */

get_header();

$ms_images = get_template_directory_uri() . '/assets/images/';

$magazines_url = get_permalink(get_page_by_path('magazines')) ?: home_url('/magazines/');
$accessories_url = get_permalink(get_page_by_path('accessories')) ?: home_url('/accessories/');

$boutique_items = [
    [
        'number' => '01',
        'type' => 'THE MAGAZINE',
        'name' => 'Pink Elegance',
        'description' => 'A little world of soft luxury, timeless outfits and feminine details.',
        'image' => 'boutique-magazine-01.jpg',
        'category' => 'MAGAZINE 01',
        'link' => $magazines_url,
        'button' => 'Explore magazine',
        'class' => 'magazine'
    ],
    [
        'number' => '02',
        'type' => 'THE MAGAZINE',
        'name' => 'Soft Luxury',
        'description' => 'Discover effortless styling, beautiful textures and modern elegance.',
        'image' => 'boutique-magazine-02.jpg',
        'category' => 'MAGAZINE 02',
        'link' => $magazines_url,
        'button' => 'Explore magazine',
        'class' => 'magazine'
    ],
    [
        'number' => '03',
        'type' => 'THE ACCESSORY EDIT',
        'name' => 'Pearl & Bow',
        'description' => 'Delicate little details that make an outfit feel completely yours.',
        'image' => 'boutique-accessory-01.jpg',
        'category' => 'ACCESSORY EDIT',
        'link' => $accessories_url,
        'button' => 'Discover accessories',
        'class' => 'accessory'
    ],
    [
        'number' => '04',
        'type' => 'THE ACCESSORY EDIT',
        'name' => 'Golden Details',
        'description' => 'A curated touch of shine, inspired by everyday elegance.',
        'image' => 'boutique-accessory-02.jpg',
        'category' => 'ACCESSORY EDIT',
        'link' => $accessories_url,
        'button' => 'Discover accessories',
        'class' => 'accessory'
    ],
];
?>

<main class="ms-boutique">

<style>
.ms-boutique {
    --bt-rose: #c98e91;
    --bt-deep: #8d555d;
    --bt-pink: #f5e4e2;
    --bt-paper: #fcf9f5;
    --bt-ink: #403333;
    --bt-muted: #897979;
    background: var(--bt-paper);
    color: var(--bt-ink);
    overflow: hidden;
    font-family: 'DM Sans', sans-serif;
}

.ms-boutique * { box-sizing: border-box; }

.ms-boutique a { text-decoration: none; }

/* HERO */

.bt-hero {
    min-height: 590px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    overflow: hidden;
    background-image:
        linear-gradient(90deg, rgba(104,48,59,.48), rgba(143,77,86,.30)),
        url('../images/boutique-magazine-01.jpg');
    background-image:
        linear-gradient(90deg, rgba(104,48,59,.48), rgba(143,77,86,.30)),
        url('<?php echo esc_url($ms_images . 'boutique-magazine-01.jpg'); ?>');
    background-size: cover;
    background-position: center 35%;
    background-attachment: fixed;
    color: #fffaf7;
}

.bt-hero::before {
    content: "";
    position: absolute;
    inset: 18px;
    border: 1px solid rgba(255,255,255,.48);
    pointer-events: none;
}

.bt-hero::after {
    content: "✳";
    position: absolute;
    bottom: 45px;
    right: 9%;
    font-size: 38px;
    color: rgba(255,255,255,.75);
    animation: btFloat 5s ease-in-out infinite;
}

.bt-hero-content {
    position: relative;
    z-index: 2;
    width: min(850px, 90%);
    padding: 90px 20px;
    animation: btRise 1s ease both;
}

.bt-hero-kicker {
    font-size: 10px;
    letter-spacing: 5px;
    text-transform: uppercase;
    margin-bottom: 25px;
    color: #fff2ef;
}

.bt-hero h1 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(76px, 12vw, 145px);
    line-height: .82;
    font-weight: 400;
    letter-spacing: -5px;
    margin: 0;
    color: #fffaf7;
    text-shadow: 0 5px 25px rgba(70,30,40,.15);
}

.bt-hero-subtitle {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(19px, 3vw, 27px);
    font-style: italic;
    margin: 27px 0 32px;
    color: #fff4f0;
}

.bt-hero-button {
    display: inline-block;
    padding: 14px 29px;
    border: 1px solid rgba(255,255,255,.85);
    color: #fff !important;
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
    transition: .35s ease;
}

.bt-hero-button:hover {
    background: #fffaf7;
    color: var(--bt-deep) !important;
    transform: translateY(-4px);
}

/* INTRO */

.bt-intro {
    max-width: 1000px;
    margin: auto;
    padding: 100px 25px 75px;
    text-align: center;
}

.bt-small-label {
    font-size: 9px;
    letter-spacing: 4px;
    color: var(--bt-rose);
    text-transform: uppercase;
}

.bt-intro h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-weight: 400;
    font-size: clamp(38px, 5vw, 58px);
    line-height: 1;
    margin: 18px 0;
}

.bt-intro h2 em { color: var(--bt-rose); }

.bt-intro p {
    max-width: 600px;
    margin: auto;
    color: var(--bt-muted);
    font-size: 13px;
    line-height: 2;
}

.bt-intro-divider {
    width: 65px;
    height: 1px;
    background: var(--bt-rose);
    margin: 30px auto 0;
}

/* COLLECTION */

.bt-collection {
    max-width: 1250px;
    margin: auto;
    padding: 20px 35px 100px;
}

.bt-section-heading {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 35px;
    border-bottom: 1px solid #eadbd6;
    padding-bottom: 20px;
}

.bt-section-heading span {
    font-size: 9px;
    letter-spacing: 3px;
    color: var(--bt-rose);
}

.bt-section-heading h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 43px;
    font-weight: 400;
    margin: 8px 0 0;
}

.bt-section-heading small {
    color: var(--bt-muted);
    font-size: 10px;
    letter-spacing: 1px;
}

.bt-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 23px;
}

.bt-card {
    min-width: 0;
    animation: btRise .8s ease both;
}

.bt-card:nth-child(2) { animation-delay: .12s; }
.bt-card:nth-child(3) { animation-delay: .24s; }
.bt-card:nth-child(4) { animation-delay: .36s; }

.bt-image-wrap {
    position: relative;
    overflow: hidden;
    background: #f0e3df;
    aspect-ratio: 3 / 4;
}

.bt-image-wrap img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    transition: transform .8s cubic-bezier(.2,.7,.2,1);
}

.bt-card:hover .bt-image-wrap img {
    transform: scale(1.075);
}

.bt-image-wrap::after {
    content: "";
    position: absolute;
    inset: 10px;
    border: 1px solid rgba(255,255,255,.65);
    pointer-events: none;
    transition: inset .4s ease;
}

.bt-card:hover .bt-image-wrap::after {
    inset: 17px;
}

.bt-number {
    position: absolute;
    z-index: 2;
    top: 15px;
    left: 15px;
    background: rgba(252,249,245,.92);
    color: var(--bt-deep);
    padding: 8px 11px;
    font-size: 9px;
    letter-spacing: 2px;
}

.bt-card-info {
    padding: 19px 3px 0;
}

.bt-card-category {
    color: var(--bt-rose);
    font-size: 8px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.bt-card h3 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 27px;
    font-weight: 500;
    margin: 8px 0;
}

.bt-card p {
    color: var(--bt-muted);
    font-size: 11px;
    line-height: 1.8;
    min-height: 60px;
}

.bt-card-link {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    color: var(--bt-deep) !important;
    font-size: 9px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border-bottom: 1px solid #d8b3ad;
    padding-bottom: 7px;
    margin-top: 9px;
    transition: .3s ease;
}

.bt-card-link span {
    transition: transform .3s ease;
}

.bt-card-link:hover {
    color: var(--bt-rose) !important;
}

.bt-card-link:hover span {
    transform: translateX(5px);
}

/* EDITORIAL STRIP */

.bt-editorial {
    background: #f2e5e1;
    padding: 75px 25px;
    position: relative;
    text-align: center;
}

.bt-editorial::before,
.bt-editorial::after {
    content: "✧";
    position: absolute;
    color: #c38b8d;
    font-size: 30px;
}

.bt-editorial::before { top: 25px; left: 9%; }
.bt-editorial::after { bottom: 25px; right: 9%; }

.bt-editorial h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: clamp(36px, 5vw, 56px);
    font-weight: 400;
    margin: 12px 0;
}

.bt-editorial p {
    max-width: 570px;
    margin: 0 auto 25px;
    color: #806d6b;
    font-size: 12px;
    line-height: 2;
}

/* CTA */

.bt-destinations {
    max-width: 1050px;
    margin: auto;
    padding: 90px 25px 100px;
}

.bt-destinations-heading {
    text-align: center;
    margin-bottom: 35px;
}

.bt-destinations-heading h2 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-weight: 400;
    font-size: 45px;
    margin: 12px 0;
}

.bt-destination-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}

.bt-destination {
    padding: 36px 30px;
    text-align: center;
    background: #fff;
    border: 1px solid #eadbd6;
    position: relative;
    transition: .35s ease;
}

.bt-destination:hover {
    transform: translateY(-6px);
    border-color: #c99494;
    box-shadow: 0 15px 35px rgba(130,85,80,.08);
}

.bt-destination .bt-dest-icon {
    color: var(--bt-rose);
    font-size: 25px;
}

.bt-destination h3 {
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 32px;
    font-weight: 400;
    margin: 12px 0 7px;
}

.bt-destination p {
    color: var(--bt-muted);
    font-size: 11px;
    line-height: 1.8;
    margin-bottom: 22px;
}

.bt-destination a {
    display: inline-block;
    padding: 12px 22px;
    background: var(--bt-deep);
    color: #fff !important;
    font-size: 9px;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    transition: .3s ease;
}

.bt-destination a:hover {
    background: var(--bt-rose);
}

/* FOOT NOTE */

.bt-bottom-note {
    text-align: center;
    padding: 0 20px 35px;
    color: #a58e89;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-size: 19px;
    font-style: italic;
}

@keyframes btRise {
    from { opacity: 0; transform: translateY(22px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes btFloat {
    0%, 100% { transform: translateY(0) rotate(0); }
    50% { transform: translateY(-12px) rotate(15deg); }
}

/* RESPONSIVE */

@media (max-width: 950px) {
    .bt-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .bt-hero { min-height: 510px; }
}

@media (max-width: 600px) {
    .bt-hero {
        min-height: 470px;
        background-attachment: scroll;
    }

    .bt-hero h1 { letter-spacing: -3px; }
    .bt-collection { padding: 15px 18px 70px; }
    .bt-section-heading { align-items: start; flex-direction: column; }
    .bt-grid { gap: 30px 14px; }
    .bt-card h3 { font-size: 23px; }
    .bt-card p { min-height: 85px; }
    .bt-destination-grid { grid-template-columns: 1fr; }
    .bt-intro { padding: 75px 22px 55px; }
}
</style>

<!-- PARALLAX HERO -->
<section class="bt-hero">
    <div class="bt-hero-content">
        <div class="bt-hero-kicker">MODESTUDIO® &nbsp; · &nbsp; THE FASHION DESTINATION</div>
        <h1>The<br> Boutique.</h1>
        <p class="bt-hero-subtitle">A curated little world of style and detail.</p>
        <a href="#bt-collection" class="bt-hero-button">Discover the edit &nbsp; ↓</a>
    </div>
</section>

<!-- INTRO -->
<section class="bt-intro">
    <span class="bt-small-label">A LITTLE SOMETHING SPECIAL</span>
    <h2>Style is in the <em>details.</em></h2>
    <p>
        Welcome to the ModeStudio Boutique — a carefully curated corner
        for fashion lovers. Explore our magazine editions, discover
        beautiful accessories and find inspiration in every little detail.
    </p>
    <div class="bt-intro-divider"></div>
</section>

<!-- FOUR PREVIEW ITEMS -->
<section class="bt-collection" id="bt-collection">

    <div class="bt-section-heading">
        <div>
            <span>THE CURRENT SELECTION</span>
            <h2>The Boutique Edit</h2>
        </div>
        <small>FOUR LITTLE FINDS · NO. 001</small>
    </div>

    <div class="bt-grid">
        <?php foreach ($boutique_items as $item) : ?>
            <article class="bt-card">
                <a href="<?php echo esc_url($item['link']); ?>" aria-label="<?php echo esc_attr($item['button'] . ': ' . $item['name']); ?>">
                    <div class="bt-image-wrap">
                        <span class="bt-number"><?php echo esc_html($item['number']); ?></span>
                        <img
                            src="<?php echo esc_url($ms_images . $item['image']); ?>"
                            alt="<?php echo esc_attr($item['name']); ?>"
                            loading="lazy"
                        >
                    </div>
                </a>

                <div class="bt-card-info">
                    <span class="bt-card-category"><?php echo esc_html($item['category']); ?></span>
                    <h3><?php echo esc_html($item['name']); ?></h3>
                    <p><?php echo esc_html($item['description']); ?></p>
                    <a class="bt-card-link" href="<?php echo esc_url($item['link']); ?>">
                        <?php echo esc_html($item['button']); ?>
                        <span>→</span>
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

</section>

<!-- EDITORIAL MESSAGE -->
<section class="bt-editorial">
    <span class="bt-small-label">THE MODESTUDIO PHILOSOPHY</span>
    <h2>Not just things. Little expressions of style.</h2>
    <p>
        From the pages you turn to the details you wear,
        every piece in our boutique is part of a bigger fashion story.
        Take your time, explore and find your next inspiration.
    </p>
    <span class="bt-small-label">CURATED WITH LOVE · MODESTUDIO</span>
</section>

<!-- FULL COLLECTION LINKS -->
<section class="bt-destinations">
    <div class="bt-destinations-heading">
        <span class="bt-small-label">YOUR NEXT DISCOVERY</span>
        <h2>Want to see more?</h2>
    </div>

    <div class="bt-destination-grid">

        <div class="bt-destination">
            <div class="bt-dest-icon">✧</div>
            <h3>The Magazines</h3>
            <p>Explore all our digital fashion editions, stories and editorial inspiration.</p>
            <a href="<?php echo esc_url($magazines_url); ?>">Explore all magazines →</a>
        </div>

        <div class="bt-destination">
            <div class="bt-dest-icon">♡</div>
            <h3>The Accessories</h3>
            <p>Discover the complete accessory collection and all its little details.</p>
            <a href="<?php echo esc_url($accessories_url); ?>">Explore accessories →</a>
        </div>

    </div>
</section>

<div class="bt-bottom-note">
    “A little detail can tell a beautiful story.”
</div>

</main>

<?php get_footer(); ?>

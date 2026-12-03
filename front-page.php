
<?php
/**
 * Front Page — ModeStudio Editorial Magazine
 */

get_header();

$hero_image = get_theme_mod('ms_home_image');

if (!$hero_image) {
    $hero_image = get_template_directory_uri() . '/assets/images/home-title-hero.png';
}

$journal_url = get_permalink(get_option('page_for_posts'));

if (!$journal_url) {
    $journal_url = home_url('/journal/');
}

$about_url    = home_url('/about/');
$lookbook_url = home_url('/lookbook/');

$slider_posts = get_posts(array(
    'post_type'      => 'ms_gallery',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'orderby'        => array(
        'menu_order' => 'ASC',
        'date'       => 'DESC',
    ),
));
$latest_posts = new WP_Query(array(
    'post_type'      => 'post',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
));
?>

<main class="ms-magazine-home">

<style>
/* =====================================================
   MODESTUDIO — EDITORIAL MAGAZINE HOME
===================================================== */

.ms-magazine-home {
    --ms-pink: #d99aae;
    --ms-rose: #b9798d;
    --ms-dark-rose: #986575;
    --ms-ink: #403139;
    --ms-muted: #897b81;
    --ms-paper: #fffaf8;
    --ms-blush: #f8e9ed;
    --ms-border: #ead6dc;

    color: var(--ms-ink);
    overflow: hidden;
    background: var(--ms-paper);
}

.ms-magazine-home *,
.ms-magazine-home *::before,
.ms-magazine-home *::after {
    box-sizing: border-box;
}

.ms-magazine-home a {
    text-decoration: none;
}

/* =====================================================
   01 — MAGAZINE HERO
===================================================== */

.ms-mag-hero {
    min-height: 650px;
    height: min(760px, 88vh);
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    isolation: isolate;
    background: #c58d9e;
}

.ms-mag-hero-bg {
    position: absolute;
    inset: -7%;
    z-index: -3;
    background-image:
        linear-gradient(
            90deg,
            rgba(111, 48, 72, .48),
            rgba(170, 91, 117, .30),
            rgba(111, 48, 72, .38)
        ),
        linear-gradient(
            0deg,
            rgba(103, 44, 67, .40),
            rgba(218, 151, 172, .12)
        ),
        url('<?php echo esc_url($hero_image); ?>');

    background-size: cover;
    background-position: center 42%;
    transform: scale(1.08);
    will-change: transform;
}

.ms-mag-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -2;
    background:
        radial-gradient(
            circle at 50% 45%,
            rgba(255, 226, 235, .12),
            transparent 55%
        ),
        linear-gradient(
            180deg,
            rgba(112, 55, 76, .13),
            rgba(112, 55, 76, .24)
        );
}

.ms-mag-hero::after {
    content: "";
    position: absolute;
    inset: 16px;
    border: 1px solid rgba(255,255,255,.38);
    pointer-events: none;
}

.ms-mag-topline {
    position: absolute;
    top: 36px;
    left: 5%;
    right: 5%;
    display: flex;
    justify-content: space-between;
    gap: 20px;
    color: white;
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    z-index: 3;
}

.ms-mag-topline span:last-child {
    text-align: right;
}

.ms-mag-content {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: 75px 5%;
    text-align: center;
    color: white;
    animation: msMagEnter 1.2s ease both;
}

.ms-mag-kicker {
    display: inline-flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 22px;
    color: rgba(255,255,255,.95);
    font-size: 10px;
    letter-spacing: 4px;
    text-transform: uppercase;
}

.ms-mag-kicker::before,
.ms-mag-kicker::after {
    content: "";
    width: 32px;
    height: 1px;
    background: rgba(255,255,255,.75);
}

.ms-mag-title {
    margin: 0;
    color: white;
    font-family: "Playfair Display", Georgia, serif;
    font-weight: 400;
    font-size: clamp(76px, 12vw, 158px);
    line-height: .82;
    letter-spacing: -.075em;
    text-shadow:
        0 5px 18px rgba(111, 48, 72, .30),
        0 15px 45px rgba(111, 48, 72, .28);
}

.ms-mag-title span {
    display: block;
    margin-top: 17px;
    font-size: .40em;
    line-height: 1;
    letter-spacing: .25em;
    font-weight: 400;
}

.ms-mag-subtitle {
    max-width: 490px;
    margin: 30px auto 27px;
    color: rgba(255,255,255,.95);
    font-size: 14px;
    line-height: 1.9;
    letter-spacing: .4px;
    text-shadow: 0 2px 12px rgba(111, 48, 72, .25);
}

.ms-mag-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 13px;
    flex-wrap: wrap;
}

.ms-mag-button {
    min-width: 155px;
    min-height: 48px;
    padding: 14px 23px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,.8);
    color: white !important;
    background: rgba(255,255,255,.13);
    backdrop-filter: blur(10px);
    font-size: 9px;
    letter-spacing: 1.7px;
    text-transform: uppercase;
    transition: .35s ease;
}

.ms-mag-button.primary {
    background: rgba(255,245,248,.94);
    color: #966474 !important;
    border-color: rgba(255,245,248,.94);
}

.ms-mag-button:hover {
    transform: translateY(-4px);
    background: white;
    color: #966474 !important;
    box-shadow: 0 12px 30px rgba(92, 41, 60, .19);
}

.ms-mag-bottom-note {
    position: absolute;
    bottom: 35px;
    left: 5%;
    right: 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: rgba(255,255,255,.9);
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
    z-index: 3;
}

.ms-mag-bottom-note a {
    color: white;
    border-bottom: 1px solid rgba(255,255,255,.7);
    padding-bottom: 5px;
}

.ms-mag-star {
    position: absolute;
    color: rgba(255,255,255,.8);
    font-size: 30px;
    animation: msMagFloat 5s ease-in-out infinite;
}

.ms-mag-star.one {
    top: 27%;
    left: 13%;
}

.ms-mag-star.two {
    right: 14%;
    bottom: 25%;
    font-size: 22px;
    animation-delay: 1s;
}

/* =====================================================
   02 — PINK EDITORIAL MARQUEE
===================================================== */

.ms-mag-marquee {
    overflow: hidden;
    background: #f0dce2;
    border-top: 1px solid #e8cbd4;
    border-bottom: 1px solid #e8cbd4;
    padding: 17px 0;
}

.ms-mag-marquee-track {
    display: flex;
    width: max-content;
    animation: msMarquee 32s linear infinite;
}

.ms-mag-marquee-track span {
    white-space: nowrap;
    padding: 0 28px;
    color: #9e6e7e;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 19px;
    font-style: italic;
}

.ms-mag-marquee-track i {
    color: #c68a9d;
    font-style: normal;
}

/* =====================================================
   03 — EDITORIAL INTRO
===================================================== */

.ms-mag-intro {
    padding: 110px 8% 100px;
    background: #fffaf8;
}

.ms-mag-section-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--ms-border);
    color: #a1848d;
    font-size: 9px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.ms-mag-intro-grid {
    display: grid;
    grid-template-columns: 1.15fr .85fr;
    gap: 9%;
    align-items: end;
    padding-top: 55px;
}

.ms-mag-intro h2 {
    max-width: 700px;
    margin: 0;
    font-family: "Playfair Display", Georgia, serif;
    font-weight: 400;
    font-size: clamp(44px, 6vw, 76px);
    line-height: 1.04;
    letter-spacing: -2px;
}

.ms-mag-intro h2 em {
    color: var(--ms-rose);
    font-weight: 400;
}

.ms-mag-intro-copy {
    max-width: 420px;
    color: var(--ms-muted);
    font-size: 14px;
    line-height: 2;
}

.ms-mag-intro-copy p {
    margin: 0 0 20px;
}

.ms-mag-text-link {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--ms-pink);
    color: var(--ms-dark-rose);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
    transition: .3s;
}

.ms-mag-text-link:hover {
    gap: 27px;
    color: var(--ms-ink);
}

/* =====================================================
   04 — THREE CUTE EDITORIAL CONTAINERS
===================================================== */

.ms-mag-world {
    padding: 30px 7% 110px;
    background: #fffaf8;
}

.ms-mag-world-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 45px;
}

.ms-mag-world-heading small {
    color: var(--ms-rose);
    font-size: 9px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.ms-mag-world-heading h2 {
    margin: 13px 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(38px, 5vw, 57px);
    font-weight: 400;
}

.ms-mag-world-heading p {
    color: var(--ms-muted);
    font-size: 13px;
    line-height: 1.9;
}

.ms-mag-world-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
    max-width: 1320px;
    margin: auto;
}

.ms-mag-world-card {
    min-height: 285px;
    padding: 35px 30px;
    position: relative;
    overflow: hidden;
    border: 1px solid var(--ms-border);
    transition: .4s ease;
}

.ms-mag-world-card:nth-child(1) {
    background: #f7e8ec;
}

.ms-mag-world-card:nth-child(2) {
    background: #f1eaf1;
}

.ms-mag-world-card:nth-child(3) {
    background: #f5eee8;
}

.ms-mag-world-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 18px 40px rgba(132, 83, 100, .10);
}

.ms-mag-world-number {
    color: #a67d8b;
    font-size: 9px;
    letter-spacing: 2px;
}

.ms-mag-world-icon {
    display: block;
    margin: 30px 0 17px;
    color: #b47d90;
    font-size: 29px;
}

.ms-mag-world-card h3 {
    margin: 0 0 13px;
    color: var(--ms-ink);
    font-family: "Playfair Display", Georgia, serif;
    font-size: 28px;
    font-weight: 400;
}

.ms-mag-world-card p {
    max-width: 300px;
    margin: 0;
    color: #88777e;
    font-size: 12px;
    line-height: 1.9;
}

.ms-mag-world-card a {
    display: inline-flex;
    gap: 15px;
    margin-top: 23px;
    color: #a36f80;
    font-size: 9px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.ms-mag-world-card::after {
    content: "✳";
    position: absolute;
    right: 22px;
    bottom: 5px;
    color: rgba(183, 126, 145, .14);
    font-size: 95px;
    transition: .4s;
}

.ms-mag-world-card:hover::after {
    transform: rotate(35deg) scale(1.1);
}

/* =====================================================
   05 — QUOTE / STATEMENT
===================================================== */

.ms-mag-quote {
    position: relative;
    padding: 90px 8%;
    text-align: center;
    overflow: hidden;
    background:
        radial-gradient(circle at 10% 10%, #fff9fa 0 5%, transparent 30%),
        linear-gradient(130deg, #f0dce3, #f8e9ed 55%, #eee0eb);
}

.ms-mag-quote::before,
.ms-mag-quote::after {
    content: "✳";
    position: absolute;
    color: rgba(183, 126, 145, .18);
    font-size: 130px;
}

.ms-mag-quote::before {
    left: 4%;
    top: 15%;
}

.ms-mag-quote::after {
    right: 4%;
    bottom: 5%;
}

.ms-mag-quote small {
    color: #a97888;
    font-size: 9px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.ms-mag-quote h2 {
    position: relative;
    z-index: 1;
    max-width: 900px;
    margin: 22px auto;
    color: #6e4d5a;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(37px, 5.5vw, 66px);
    line-height: 1.15;
    font-weight: 400;
}

.ms-mag-quote h2 em {
    color: #b8798d;
}

.ms-mag-quote p {
    max-width: 520px;
    margin: auto;
    color: #917985;
    font-size: 12px;
    line-height: 1.9;
}

/* =====================================================
   06 — REAL IMAGE SLIDESHOW
===================================================== */

.ms-mag-slider-section {
    padding: 105px 7%;
    background: #fffaf8;
}

.ms-mag-slider-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 30px;
    margin-bottom: 38px;
}

.ms-mag-slider-heading small {
    color: var(--ms-rose);
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.ms-mag-slider-heading h2 {
    margin: 13px 0 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(40px, 5vw, 62px);
    font-weight: 400;
}

.ms-mag-slider-heading p {
    max-width: 330px;
    margin: 0;
    color: var(--ms-muted);
    font-size: 12px;
    line-height: 1.8;
}

.ms-mag-slider {
    max-width: 1320px;
    margin: auto;
    position: relative;
}

.ms-mag-slider-window {
    overflow: hidden;
    border: 1px solid var(--ms-border);
    background: #f6e9ed;
}

.ms-mag-slider-track {
    display: flex;
    transition: transform .7s cubic-bezier(.22,.7,.2,1);
    will-change: transform;
}

.ms-mag-slide {
    flex: 0 0 100%;
    min-width: 0;
    display: grid;
    grid-template-columns: 1.05fr .95fr;
    min-height: 470px;
    background: #f7e9ed;
}

.ms-mag-slide-image {
    min-height: 470px;
    overflow: hidden;
    background: #ead5dd;
}

.ms-mag-slide-image img {
    display: block;
    width: 100%;
    height: 100%;
    min-height: 470px;
    object-fit: cover;
    transition: transform 1s ease;
}

.ms-mag-slide:hover .ms-mag-slide-image img {
    transform: scale(1.035);
}

.ms-mag-slide-copy {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    padding: clamp(30px, 6vw, 75px);
}

.ms-mag-slide-copy small {
    color: #aa7b8a;
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.ms-mag-slide-copy h3 {
    margin: 20px 0;
    color: #49363f;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(33px, 4vw, 53px);
    line-height: 1.12;
    font-weight: 400;
}

.ms-mag-slide-copy p {
    max-width: 380px;
    margin: 0 0 27px;
    color: #8a777f;
    font-size: 13px;
    line-height: 1.9;
}

.ms-mag-slide-copy a {
    display: inline-flex;
    align-items: center;
    gap: 18px;
    color: #a66e80;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.6px;
    text-transform: uppercase;
}

.ms-mag-slider-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-top: 25px;
}

.ms-mag-slider-arrows {
    display: flex;
    gap: 10px;
}

.ms-mag-arrow {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border: 1px solid #dfc5ce;
    border-radius: 50%;
    background: transparent;
    color: #986575;
    font-size: 21px;
    cursor: pointer;
    transition: .3s;
}

.ms-mag-arrow:hover {
    background: #d99aae;
    color: white;
    border-color: #d99aae;
    transform: translateY(-3px);
}

.ms-mag-slider-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
}

.ms-mag-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: 0;
    border-radius: 50px;
    background: #e4cbd4;
    cursor: pointer;
    transition: .35s;
}

.ms-mag-dot.active {
    width: 27px;
    background: #b8798d;
}

.ms-mag-slider-count {
    color: #9d828d;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 16px;
    letter-spacing: 2px;
}

.ms-mag-slider-progress {
    height: 2px;
    margin-top: 17px;
    overflow: hidden;
    background: #f0e1e6;
}

.ms-mag-slider-progress span {
    display: block;
    width: 0;
    height: 100%;
    background: #bd8295;
    transition: width .3s;
}

/* =====================================================
   07 — EDITORIAL STORY CARDS
===================================================== */

.ms-mag-stories {
    padding: 100px 7%;
    background: #f8edf0;
}

.ms-mag-stories-heading {
    max-width: 700px;
    margin: 0 auto 45px;
    text-align: center;
}

.ms-mag-stories-heading small {
    color: #a87888;
    font-size: 9px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.ms-mag-stories-heading h2 {
    margin: 14px 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(39px, 5vw, 58px);
    font-weight: 400;
}

.ms-mag-stories-heading p {
    color: var(--ms-muted);
    font-size: 13px;
    line-height: 1.9;
}

.ms-mag-post-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
    max-width: 1320px;
    margin: auto;
}

.ms-mag-post {
    min-width: 0;
    padding: 11px;
    background: #fffdfc;
    border: 1px solid #ead8de;
    transition: .4s ease;
}

.ms-mag-post:hover {
    transform: translateY(-7px);
    box-shadow: 0 17px 35px rgba(112, 69, 84, .10);
}

.ms-mag-post-image {
    display: block;
    height: 330px;
    overflow: hidden;
    background: #f0dfe5;
}

.ms-mag-post-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .7s ease;
}

.ms-mag-post:hover .ms-mag-post-image img {
    transform: scale(1.055);
}

.ms-mag-post-placeholder {
    height: 330px;
    display: grid;
    place-items: center;
    color: #b8798d;
    background: #f0dfe5;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 28px;
}

.ms-mag-post-info {
    padding: 22px 13px 15px;
}

.ms-mag-post-info small {
    color: #b17d8e;
    font-size: 9px;
    letter-spacing: 1.7px;
    text-transform: uppercase;
}

.ms-mag-post-info h3 {
    margin: 12px 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 24px;
    line-height: 1.3;
    font-weight: 400;
}

.ms-mag-post-info h3 a {
    color: #49363f;
}

.ms-mag-post-info p {
    color: #8c7b81;
    font-size: 12px;
    line-height: 1.8;
}

.ms-mag-post-info .ms-mag-read {
    display: inline-block;
    margin-top: 8px;
    color: #a66e80;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

/* =====================================================
   08 — ABOUT MODESTUDIO FEATURE
===================================================== */

.ms-mag-about {
    padding: 110px 8%;
    background: #fffaf8;
}

.ms-mag-about-inner {
    max-width: 1250px;
    margin: auto;
    display: grid;
    grid-template-columns: .8fr 1.2fr;
    gap: 8%;
    align-items: center;
}

.ms-mag-about-art {
    min-height: 410px;
    padding: 28px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    background:
        radial-gradient(circle at 20% 15%, #fff9fa, transparent 30%),
        linear-gradient(145deg, #f4e1e7, #ead7e4);
    border: 1px solid #e7d0d9;
    position: relative;
}

.ms-mag-about-art::before {
    content: "";
    position: absolute;
    inset: 12px;
    border: 1px solid rgba(172, 122, 140, .3);
}

.ms-mag-about-art span {
    position: relative;
    color: #b8798d;
    font-size: 42px;
}

.ms-mag-about-art strong {
    position: relative;
    margin-top: 20px;
    color: #765563;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(35px, 4vw, 49px);
    font-weight: 400;
}

.ms-mag-about-art small {
    position: relative;
    margin-top: 13px;
    color: #a17d8a;
    font-size: 9px;
    letter-spacing: 2.5px;
}

.ms-mag-about-copy small {
    color: #aa7888;
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.ms-mag-about-copy h2 {
    margin: 17px 0;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(42px, 5vw, 64px);
    line-height: 1.08;
    font-weight: 400;
}

.ms-mag-about-copy h2 em {
    color: #b8798d;
}

.ms-mag-about-copy p {
    max-width: 520px;
    color: #887981;
    font-size: 13px;
    line-height: 2;
}

.ms-mag-about-copy .ms-mag-text-link {
    margin-top: 17px;
}

/* =====================================================
   09 — EXPLORE THE MAGAZINE
===================================================== */

.ms-mag-explore {
    padding: 85px 7%;
    background: #f4e5e9;
}

.ms-mag-explore-heading {
    margin-bottom: 35px;
    text-align: center;
}

.ms-mag-explore-heading small {
    color: #a87888;
    font-size: 9px;
    letter-spacing: 2.5px;
    text-transform: uppercase;
}

.ms-mag-explore-heading h2 {
    margin: 12px 0;
    color: #513d46;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(38px, 5vw, 55px);
    font-weight: 400;
}

.ms-mag-explore-grid {
    max-width: 1200px;
    margin: auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 17px;
}

.ms-mag-explore-card {
    padding: 28px;
    min-height: 160px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    background: rgba(255,255,255,.67);
    border: 1px solid #e5ccd5;
    transition: .35s;
}

.ms-mag-explore-card:hover {
    background: white;
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(100, 60, 75, .08);
}

.ms-mag-explore-card small {
    color: #ae8190;
    font-size: 9px;
    letter-spacing: 2px;
}

.ms-mag-explore-card strong {
    margin-top: 23px;
    color: #644b56;
    font-family: "Playfair Display", Georgia, serif;
    font-size: 27px;
    font-weight: 400;
}

.ms-mag-explore-card span {
    margin-top: 12px;
    color: #a87888;
    font-size: 19px;
}

/* =====================================================
   10 — FINAL SIGNATURE
===================================================== */

.ms-mag-signature {
    padding: 75px 7%;
    text-align: center;
    background: #fffaf8;
}

.ms-mag-signature span {
    color: #bd8295;
    font-size: 25px;
}

.ms-mag-signature h2 {
    margin: 17px 0 10px;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(35px, 5vw, 52px);
    font-weight: 400;
}

.ms-mag-signature p {
    margin: 0;
    color: #9a858d;
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
}

/* =====================================================
   ANIMATIONS
===================================================== */

@keyframes msMagEnter {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes msMagFloat {
    0%, 100% {
        transform: translateY(0) rotate(0);
    }
    50% {
        transform: translateY(-12px) rotate(12deg);
    }
}

@keyframes msMarquee {
    from { transform: translateX(0); }
    to { transform: translateX(-50%); }
}

.ms-mag-reveal {
    opacity: 0;
    transform: translateY(25px);
    transition: opacity .8s ease, transform .8s ease;
}

.ms-mag-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 900px) {
    .ms-mag-hero {
        min-height: 600px;
        height: 75vh;
    }

    .ms-mag-intro-grid {
        gap: 35px;
    }

    .ms-mag-world-grid {
        grid-template-columns: 1fr 1fr;
    }

    .ms-mag-slide {
        grid-template-columns: 1fr 1fr;
    }

    .ms-mag-slide,
    .ms-mag-slide-image,
    .ms-mag-slide-image img {
        min-height: 390px;
    }

    .ms-mag-post-image,
    .ms-mag-post-placeholder {
        height: 260px;
    }

    .ms-mag-about-inner {
        gap: 5%;
    }
}

@media (max-width: 650px) {
    .ms-mag-hero {
        min-height: 590px;
        height: 78vh;
    }

    .ms-mag-topline {
        top: 29px;
        font-size: 7px;
        letter-spacing: 1.5px;
    }

    .ms-mag-title {
        font-size: clamp(65px, 16vw, 105px);
    }

    .ms-mag-title span {
        font-size: .36em;
        margin-top: 14px;
    }

    .ms-mag-subtitle {
        max-width: 330px;
        font-size: 12px;
    }

    .ms-mag-bottom-note {
        font-size: 7px;
        letter-spacing: 1px;
    }

    .ms-mag-intro {
        padding: 75px 7%;
    }

    .ms-mag-intro-grid {
        grid-template-columns: 1fr;
        gap: 25px;
        padding-top: 35px;
    }

    .ms-mag-intro h2 {
        font-size: 47px;
    }

    .ms-mag-world {
        padding: 20px 6% 75px;
    }

    .ms-mag-world-grid {
        grid-template-columns: 1fr;
    }

    .ms-mag-world-card {
        min-height: 250px;
    }

    .ms-mag-quote {
        padding: 75px 7%;
    }

    .ms-mag-slider-section {
        padding: 75px 6%;
    }

    .ms-mag-slider-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 14px;
    }

    .ms-mag-slide {
        grid-template-columns: 1fr;
    }

    .ms-mag-slide,
    .ms-mag-slide-image,
    .ms-mag-slide-image img {
        min-height: 0;
    }

    .ms-mag-slide-image {
        height: 350px;
    }

    .ms-mag-slide-image img {
        height: 350px;
    }

    .ms-mag-slide-copy {
        padding: 32px 27px 38px;
    }

    .ms-mag-slide-copy h3 {
        font-size: 37px;
    }

    .ms-mag-slider-controls {
        flex-wrap: wrap;
    }

    .ms-mag-slider-count {
        order: 3;
        width: 100%;
        text-align: center;
    }

    .ms-mag-stories {
        padding: 75px 6%;
    }

    .ms-mag-post-grid {
        grid-template-columns: 1fr;
    }

    .ms-mag-post-image,
    .ms-mag-post-placeholder {
        height: 360px;
    }

    .ms-mag-about {
        padding: 75px 7%;
    }

    .ms-mag-about-inner {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .ms-mag-about-art {
        min-height: 300px;
    }

    .ms-mag-explore-grid {
        grid-template-columns: 1fr;
    }

    .ms-mag-section-label {
        font-size: 7px;
    }
}

@media (prefers-reduced-motion: reduce) {
    .ms-mag-reveal {
        opacity: 1;
        transform: none;
        transition: none;
    }

    .ms-mag-marquee-track {
        animation: none;
    }

    .ms-mag-star {
        animation: none;
    }

    .ms-mag-slider-track {
        transition: none;
    }
}


/* ==========================================
   MODESTUDIO — HOMEPAGE HOVER & SIZE UPGRADE
========================================== */

/* SMALLER, MORE ELEGANT SLIDESHOW */
.ms-mag-slider-section {
    padding: 75px 7%;
}

.ms-mag-slider {
    max-width: 1080px;
}

.ms-mag-slide {
    min-height: 0;
}

.ms-mag-slide-image {
    height: clamp(260px, 32vw, 370px);
    min-height: 0;
}

.ms-mag-slide-image img {
    height: 100%;
    min-height: 0;
    object-fit: cover;
}

.ms-mag-slide-copy {
    padding: clamp(25px, 4vw, 55px);
}

.ms-mag-slide-copy h3 {
    font-size: clamp(29px, 3.2vw, 43px);
}

/* SMOOTH IMAGE HOVER */
.ms-magazine-home img {
    transition: transform .65s ease, filter .65s ease;
}

.ms-mag-slide-image:hover img,
.ms-mag-post-image:hover img {
    transform: scale(1.065);
    filter: saturate(1.08);
}

/* EDITORIAL CARDS */
.ms-mag-world-card,
.ms-mag-post,
.ms-mag-explore-card,
.ms-mag-about-art {
    transition:
        transform .4s ease,
        box-shadow .4s ease,
        border-color .4s ease;
}

.ms-mag-world-card:hover,
.ms-mag-post:hover,
.ms-mag-explore-card:hover,
.ms-mag-about-art:hover {
    transform: translateY(-7px);
    border-color: #d9a3b3;
    box-shadow: 0 18px 38px rgba(153, 99, 119, .15);
}

/* LITTLE DECORATIVE CARD MOVEMENT */
.ms-mag-world-card::after {
    transition: transform .5s ease, opacity .5s ease;
}

.ms-mag-world-card:hover::after {
    transform: rotate(40deg) scale(1.18);
    opacity: .8;
}

/* EXPLORE LINKS */
.ms-mag-explore-card span {
    transition: transform .35s ease;
}

.ms-mag-explore-card:hover span {
    transform: translate(5px, -5px);
}

/* SLIDESHOW ARROWS */
.ms-mag-arrow {
    transition:
        transform .3s ease,
        background .3s ease,
        box-shadow .3s ease;
}

.ms-mag-arrow:hover {
    transform: translateY(-3px) scale(1.08);
    box-shadow: 0 8px 18px rgba(153, 99, 119, .18);
}

/* BUTTON HOVER */
.ms-mag-button {
    transition: all .35s ease;
}

/* ACCESSIBILITY */
.ms-magazine-home a:focus-visible,
.ms-magazine-home button:focus-visible {
    outline: 2px solid #b8798d;
    outline-offset: 4px;
}

/* MOBILE SLIDESHOW */
@media (max-width: 768px) {
    .ms-mag-slider-section {
        padding: 65px 6%;
    }

    .ms-mag-slide {
        grid-template-columns: 1fr;
    }

    .ms-mag-slide-image {
        height: 280px;
    }

    .ms-mag-slide-copy {
        padding: 28px 25px 35px;
    }
}

/* REDUCED MOTION */
@media (prefers-reduced-motion: reduce) {
    .ms-magazine-home *,
    .ms-magazine-home *::before,
    .ms-magazine-home *::after {
        transition-duration: .01ms !important;
    }
}

</style>


<!-- =================================================
     01 — HERO
================================================== -->

<section class="ms-mag-hero">

    <div class="ms-mag-hero-bg" data-mag-parallax></div>

    <div class="ms-mag-topline">
        <span>MODESTUDIO · THE FASHION EDIT</span>
        <span>STYLE / STORIES / INSPIRATION</span>
    </div>

    <span class="ms-mag-star one">✳</span>
    <span class="ms-mag-star two">✧</span>

    <div class="ms-mag-content">

        <div class="ms-mag-kicker">
            A little world of style
        </div>

        <h1 class="ms-mag-title">
            MODE
            <span>MAGAZINE</span>
        </h1>

        <p class="ms-mag-subtitle">
            A creative corner for beautiful details, thoughtful
            inspiration and discovering the little things that
            make your personal style feel like you.
        </p>

        <div class="ms-mag-buttons">

            <a class="ms-mag-button primary"
               href="<?php echo esc_url($lookbook_url); ?>">
                Explore Lookbook
            </a>

            <a class="ms-mag-button"
               href="<?php echo esc_url($journal_url); ?>">
                Read the Journal
            </a>

        </div>

    </div>

    <div class="ms-mag-bottom-note">
        <span>ISSUE NO. 001 · THE STYLE EDITION</span>
        <a href="#ms-mag-discover">Discover the magazine ↓</a>
    </div>

</section>


<!-- =================================================
     02 — MARQUEE
================================================== -->

<div class="ms-mag-marquee">
    <div class="ms-mag-marquee-track">
        <?php for ($i = 0; $i < 2; $i++) : ?>
            <span>Personal style</span>
            <span><i>✳</i></span>
            <span>Fashion stories</span>
            <span><i>✳</i></span>
            <span>Little inspirations</span>
            <span><i>✳</i></span>
            <span>Creative details</span>
            <span><i>✳</i></span>
            <span>Made to inspire</span>
            <span><i>✳</i></span>
        <?php endfor; ?>
    </div>
</div>


<!-- =================================================
     03 — INTRODUCTION
================================================== -->

<section class="ms-mag-intro" id="ms-mag-discover">

    <div class="ms-mag-section-label">
        <span>01 / Welcome to ModeStudio</span>
        <span>A space for inspiration</span>
    </div>

    <div class="ms-mag-intro-grid ms-mag-reveal">

        <h2>
            Little details.
            <em>Beautiful stories.</em>
            A style all your own.
        </h2>

        <div class="ms-mag-intro-copy">

            <p>
                Welcome to ModeStudio — a little editorial world
                where fashion meets creativity, inspiration and
                individuality.
            </p>

            <p>
                Discover thoughtful stories, explore different
                aesthetics, collect ideas and find inspiration
                in the details that make every look special.
            </p>

            <a class="ms-mag-text-link"
               href="<?php echo esc_url($about_url); ?>">
                Get to know us <span>↗</span>
            </a>

        </div>

    </div>

</section>


<!-- =================================================
     04 — THREE EDITORIAL CONTAINERS
================================================== -->

<section class="ms-mag-world">

    <div class="ms-mag-world-heading ms-mag-reveal">
        <small>Explore the ModeStudio world</small>

        <h2>Something lovely to discover.</h2>

        <p>
            Whether you are looking for a fresh idea, a little
            inspiration or a new story to read, there is always
            something waiting for you here.
        </p>
    </div>

    <div class="ms-mag-world-grid">

        <article class="ms-mag-world-card ms-mag-reveal">

            <span class="ms-mag-world-number">01 — THE JOURNAL</span>

            <span class="ms-mag-world-icon">✿</span>

            <h3>Fashion & Stories</h3>

            <p>
                A collection of ideas, conversations and
                little discoveries from the world of fashion.
                Stories made to spark your curiosity.
            </p>

            <a href="<?php echo esc_url($journal_url); ?>">
                Explore stories <span>↗</span>
            </a>

        </article>


        <article class="ms-mag-world-card ms-mag-reveal">

            <span class="ms-mag-world-number">02 — THE LOOKBOOK</span>

            <span class="ms-mag-world-icon">✧</span>

            <h3>Style Inspiration</h3>

            <p>
                Explore visual inspiration, beautiful details
                and different style directions. Save an idea
                and make it your own.
            </p>

            <a href="<?php echo esc_url($lookbook_url); ?>">
                Open lookbook <span>↗</span>
            </a>

        </article>


        <article class="ms-mag-world-card ms-mag-reveal">

            <span class="ms-mag-world-number">03 — OUR WORLD</span>

            <span class="ms-mag-world-icon">♡</span>

            <h3>Meet ModeStudio</h3>

            <p>
                Discover the thought behind this creative space
                and the love for fashion, imagination and
                personal expression.
            </p>

            <a href="<?php echo esc_url($about_url); ?>">
                Discover more <span>↗</span>
            </a>

        </article>

    </div>

</section>


<!-- =================================================
     05 — QUOTE
================================================== -->

<section class="ms-mag-quote ms-mag-reveal">

    <small>A little reminder from ModeStudio</small>

    <h2>
        Style is not about following every trend.
        It is about finding the beauty in
        <em>what feels like you.</em>
    </h2>

    <p>
        Take inspiration, experiment with ideas and let
        your creativity lead the way. The most interesting
        stories are the ones you make your own.
    </p>

</section>


<!-- =================================================
     06 — IMAGE SLIDESHOW
================================================== -->

<section class="ms-mag-slider-section" id="ms-mag-slider">

    <div class="ms-mag-slider-heading ms-mag-reveal">

        <div>
            <small>02 / The visual edit</small>
            <h2>The Inspiration Gallery</h2>
        </div>

        <p>
            A little collection of visual inspiration.
            Move through the gallery and discover a new
            story with every slide.
        </p>

    </div>


    <div class="ms-mag-slider" data-mag-slider>

        <div class="ms-mag-slider-window">

            <div class="ms-mag-slider-track" data-mag-track>

                <?php if (!empty($slider_posts)) : ?>

                    <?php foreach ($slider_posts as $slide_index => $slide_post) : ?>

                        <?php
                        $slide_image = get_the_post_thumbnail_url(
                            $slide_post->ID,
                            'large'
                        );

                        if (!$slide_image) {
                            $slide_image = $hero_image;
                        }
                        ?>

                        <article class="ms-mag-slide">

                            <div class="ms-mag-slide-image">

                                <img
                                    src="<?php echo esc_url($slide_image); ?>"
                                    alt="<?php echo esc_attr(get_the_title($slide_post->ID)); ?>"
                                    loading="<?php echo $slide_index === 0 ? 'eager' : 'lazy'; ?>"
                                >

                            </div>

                            <div class="ms-mag-slide-copy">

                                <small>
                                    The ModeStudio Edit
                                    / <?php echo esc_html(sprintf('%02d', $slide_index + 1)); ?>
                                </small>

                                <h3>
                                    <?php echo esc_html(get_the_title($slide_post->ID)); ?>
                                </h3>

                                <p>
                                    <?php
                                    echo esc_html(
                                        wp_trim_words(
                                            get_the_excerpt($slide_post->ID),
                                            27
                                        )
                                    );
                                    ?>
                                </p>

                                <a href="<?php echo esc_url(get_permalink($slide_post->ID)); ?>">
                                    Discover this story <span>↗</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                <?php else : ?>

                    <article class="ms-mag-slide">

                        <div class="ms-mag-slide-image">
                            <img
                                src="<?php echo esc_url($hero_image); ?>"
                                alt="ModeStudio fashion inspiration"
                            >
                        </div>

                        <div class="ms-mag-slide-copy">

                            <small>The ModeStudio Edit / 01</small>

                            <h3>A little inspiration goes a long way.</h3>

                            <p>
                                Discover the ModeStudio world and
                                explore the ideas, details and stories
                                that make this space special.
                            </p>

                            <a href="<?php echo esc_url($about_url); ?>">
                                Discover ModeStudio <span>↗</span>
                            </a>

                        </div>

                    </article>

                <?php endif; ?>

            </div>

        </div>


        <div class="ms-mag-slider-controls">

            <div class="ms-mag-slider-arrows">

                <button
                    class="ms-mag-arrow"
                    type="button"
                    data-mag-prev
                    aria-label="Previous slide"
                >
                    ←
                </button>

                <button
                    class="ms-mag-arrow"
                    type="button"
                    data-mag-next
                    aria-label="Next slide"
                >
                    →
                </button>

            </div>

            <div class="ms-mag-slider-dots" data-mag-dots></div>

            <div class="ms-mag-slider-count" data-mag-count>
                01 / <?php echo esc_html(sprintf('%02d', max(1, count($slider_posts)))); ?>
            </div>

        </div>

        <div class="ms-mag-slider-progress">
            <span data-mag-progress></span>
        </div>

    </div>

</section>


<!-- =================================================
     07 — LATEST JOURNAL STORIES
================================================== -->

<section class="ms-mag-stories">

    <div class="ms-mag-stories-heading ms-mag-reveal">

        <small>03 / Fresh from the journal</small>

        <h2>Notes from our little world.</h2>

        <p>
            New ideas, thoughtful details and stories
            worth taking a moment to explore.
        </p>

    </div>


    <div class="ms-mag-post-grid">

        <?php if ($latest_posts->have_posts()) : ?>

            <?php while ($latest_posts->have_posts()) : $latest_posts->the_post(); ?>

                <article class="ms-mag-post ms-mag-reveal">

                    <a class="ms-mag-post-image" href="<?php the_permalink(); ?>">

                        <?php if (has_post_thumbnail()) : ?>

                            <?php the_post_thumbnail('large'); ?>

                        <?php else : ?>

                            <div class="ms-mag-post-placeholder">
                                ModeStudio
                            </div>

                        <?php endif; ?>

                    </a>

                    <div class="ms-mag-post-info">

                        <small>
                            <?php echo esc_html(get_the_date('F j, Y')); ?>
                        </small>

                        <h3>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h3>

                        <p>
                            <?php
                            echo esc_html(
                                wp_trim_words(get_the_excerpt(), 20)
                            );
                            ?>
                        </p>

                        <a class="ms-mag-read" href="<?php the_permalink(); ?>">
                            Read the story →
                        </a>

                    </div>

                </article>

            <?php endwhile; ?>

        <?php else : ?>

            <div style="grid-column:1/-1;text-align:center;padding:35px;color:#897b81;">
                <h3 style="font-family:Georgia,serif;font-weight:400;">
                    Your next story starts here.
                </h3>
                <p>Publish a journal post and it will appear in this section.</p>
            </div>

        <?php endif; ?>

        <?php wp_reset_postdata(); ?>

    </div>

</section>


<!-- =================================================
     08 — ABOUT MODESTUDIO
================================================== -->

<section class="ms-mag-about">

    <div class="ms-mag-about-inner">

        <div class="ms-mag-about-art ms-mag-reveal">

            <span>✳</span>

            <strong>
                Made of<br>little details.
            </strong>

            <small>THE MODESTUDIO PHILOSOPHY</small>

        </div>


        <div class="ms-mag-about-copy ms-mag-reveal">

            <small>A little more about us</small>

            <h2>
                More than fashion.
                <em>A feeling.</em>
            </h2>

            <p>
                ModeStudio is a creative destination built around
                the joy of discovering ideas, exploring personal
                style and appreciating the little details.
            </p>

            <p>
                We believe inspiration can come from anywhere —
                a photograph, a colour combination, a beautiful
                story or a small detail you almost missed.
                This is a place to explore those moments.
            </p>

            <a class="ms-mag-text-link"
               href="<?php echo esc_url($about_url); ?>">
                Read our story <span>↗</span>
            </a>

        </div>

    </div>

</section>


<!-- =================================================
     09 — EXPLORE MORE
================================================== -->

<section class="ms-mag-explore">

    <div class="ms-mag-explore-heading ms-mag-reveal">

        <small>Your next little discovery</small>

        <h2>Keep exploring.</h2>

    </div>


    <div class="ms-mag-explore-grid">

        <a class="ms-mag-explore-card ms-mag-reveal"
           href="<?php echo esc_url($about_url); ?>">

            <small>01 / OUR STORY</small>

            <strong>About ModeStudio</strong>

            <span>↗</span>

        </a>


        <a class="ms-mag-explore-card ms-mag-reveal"
           href="<?php echo esc_url($lookbook_url); ?>">

            <small>02 / VISUAL INSPIRATION</small>

            <strong>The Lookbook</strong>

            <span>↗</span>

        </a>


        <a class="ms-mag-explore-card ms-mag-reveal"
           href="<?php echo esc_url($journal_url); ?>">

            <small>03 / STORIES & IDEAS</small>

            <strong>The Journal</strong>

            <span>↗</span>

        </a>

    </div>

</section>


<!-- =================================================
     10 — SIGNATURE
================================================== -->

<section class="ms-mag-signature">

    <span>✿</span>

    <h2>Thank you for being here.</h2>

    <p>ModeStudio · A little world of style and inspiration</p>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ==============================================
       PARALLAX HERO
    ============================================== */

    const heroBg = document.querySelector('[data-mag-parallax]');

    if (heroBg && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {

        let ticking = false;

        window.addEventListener('scroll', function () {

            if (ticking) return;

            ticking = true;

            window.requestAnimationFrame(function () {

                const hero = heroBg.closest('.ms-mag-hero');

                if (hero) {
                    const rect = hero.getBoundingClientRect();

                    if (rect.bottom > 0 && rect.top < window.innerHeight) {
                        const movement = Math.max(-35, Math.min(35, rect.top * -0.045));

                        heroBg.style.transform =
                            'scale(1.08) translateY(' + movement + 'px)';
                    }
                }

                ticking = false;

            });

        }, { passive: true });

    }


    /* ==============================================
       IMAGE SLIDESHOW — ARROWS, DOTS, AUTOPLAY
    ============================================== */

    const slider = document.querySelector('[data-mag-slider]');

    if (slider) {

        const track = slider.querySelector('[data-mag-track]');
        const slides = Array.from(track.children);
        const prevButton = slider.querySelector('[data-mag-prev]');
        const nextButton = slider.querySelector('[data-mag-next]');
        const dotsContainer = slider.querySelector('[data-mag-dots]');
        const count = slider.querySelector('[data-mag-count]');
        const progress = slider.querySelector('[data-mag-progress]');

        let currentIndex = 0;
        let autoplay = null;

        const total = slides.length;

        if (total > 0) {

            /* Create navigation dots */

            slides.forEach(function (_, index) {

                const dot = document.createElement('button');

                dot.type = 'button';
                dot.className = 'ms-mag-dot';
                dot.setAttribute('aria-label', 'Go to slide ' + (index + 1));

                dot.addEventListener('click', function () {
                    goToSlide(index);
                    restartAutoplay();
                });

                dotsContainer.appendChild(dot);

            });

            const dots = Array.from(dotsContainer.children);


            function updateSlider() {

                track.style.transform =
                    'translateX(-' + (currentIndex * 100) + '%)';

                dots.forEach(function (dot, index) {
                    dot.classList.toggle('active', index === currentIndex);
                });

                if (count) {
                    count.textContent =
                        String(currentIndex + 1).padStart(2, '0') +
                        ' / ' +
                        String(total).padStart(2, '0');
                }

                if (progress) {
                    progress.style.width =
                        ((currentIndex + 1) / total * 100) + '%';
                }

            }


            function goToSlide(index) {

                currentIndex = (index + total) % total;

                updateSlider();

            }


            function nextSlide() {
                goToSlide(currentIndex + 1);
            }


            function previousSlide() {
                goToSlide(currentIndex - 1);
            }


            function stopAutoplay() {
                if (autoplay) {
                    clearInterval(autoplay);
                    autoplay = null;
                }
            }


            function startAutoplay() {

                stopAutoplay();

                if (
                    total > 1 &&
                    !window.matchMedia('(prefers-reduced-motion: reduce)').matches
                ) {
                    autoplay = setInterval(nextSlide, 6000);
                }

            }


            function restartAutoplay() {
                startAutoplay();
            }


            prevButton.addEventListener('click', function () {
                previousSlide();
                restartAutoplay();
            });

            nextButton.addEventListener('click', function () {
                nextSlide();
                restartAutoplay();
            });


            /* Pause while the visitor is interacting */

            slider.addEventListener('mouseenter', stopAutoplay);
            slider.addEventListener('mouseleave', startAutoplay);

            slider.addEventListener('focusin', stopAutoplay);
            slider.addEventListener('focusout', startAutoplay);


            /* Keyboard navigation */

            slider.addEventListener('keydown', function (event) {

                if (event.key === 'ArrowLeft') {
                    previousSlide();
                    restartAutoplay();
                }

                if (event.key === 'ArrowRight') {
                    nextSlide();
                    restartAutoplay();
                }

            });


            /* Touch / swipe support */

            let touchStartX = 0;

            slider.addEventListener('touchstart', function (event) {
                touchStartX = event.changedTouches[0].screenX;
            }, { passive: true });

            slider.addEventListener('touchend', function (event) {

                const touchEndX = event.changedTouches[0].screenX;
                const difference = touchStartX - touchEndX;

                if (Math.abs(difference) > 45) {

                    if (difference > 0) {
                        nextSlide();
                    } else {
                        previousSlide();
                    }

                    restartAutoplay();

                }

            }, { passive: true });


            updateSlider();
            startAutoplay();

        }

    }


    /* ==============================================
       SCROLL REVEAL ANIMATIONS
    ============================================== */

    const revealElements = document.querySelectorAll('.ms-mag-reveal');

    if ('IntersectionObserver' in window) {

        const revealObserver = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {

                    entry.target.classList.add('is-visible');

                    revealObserver.unobserve(entry.target);

                }

            });

        }, {
            threshold: 0.12
        });

        revealElements.forEach(function (element) {
            revealObserver.observe(element);
        });

    } else {

        revealElements.forEach(function (element) {
            element.classList.add('is-visible');
        });

    }

});
</script>

</main>

<?php get_footer(); ?>

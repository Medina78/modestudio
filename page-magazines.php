
<?php
/**
 * Template Name: ModeStudio — Magazines
 */
get_header();

$theme_uri = get_template_directory_uri();
$cover_url = $theme_uri . '/assets/images/modestudio_magazine_covers/';
$download_url = $theme_uri . '/assets/downloads/';

$magazines = [
    [
        'number'=>'01','title'=>'Pink Elegance','category'=>'THE PINK EDIT',
        'subtitle'=>'The art of feminine expression',
        'description'=>'A celebration of graceful fashion, soft colours and timeless feminine details.',
        'image'=>$cover_url.'modestudio_magazine_cover_1.png',
        'file'=>'Fashion-Magazine-01-Pink-Elegance.pdf',
        'pages'=>'6 PAGES','tag'=>'EDITOR’S PICK'
    ],
    [
        'number'=>'02','title'=>'Soft Luxury','category'=>'THE LUXURY EDIT',
        'subtitle'=>'Quiet elegance, beautifully told',
        'description'=>'Discover understated luxury, beautiful textures and effortless sophistication.',
        'image'=>$cover_url.'modestudio_magazine_cover_2.png',
        'file'=>'Fashion-Magazine-02-Soft-Luxury.pdf',
        'pages'=>'6 PAGES','tag'=>'TIMELESS STYLE'
    ],
    [
        'number'=>'03','title'=>'Spring Edit','category'=>'THE SEASONAL EDIT',
        'subtitle'=>'A fresh chapter in fashion',
        'description'=>'Fresh inspiration, delicate colours and seasonal fashion stories.',
        'image'=>$cover_url.'modestudio_magazine_cover_3.png',
        'file'=>'Fashion-Magazine-03-Spring-Edit.pdf',
        'pages'=>'6 PAGES','tag'=>'SEASONAL EDIT'
    ],
    [
        'number'=>'04','title'=>'Accessories Edit','category'=>'THE DETAILS EDIT',
        'subtitle'=>'The details make the look',
        'description'=>'A closer look at the finishing touches that transform everyday outfits.',
        'image'=>$cover_url.'modestudio_magazine_cover_4.png',
        'file'=>'Fashion-Magazine-04-Accessories-Edit.pdf',
        'pages'=>'6 PAGES','tag'=>'DETAILS MATTER'
    ],
    [
        'number'=>'05','title'=>'Modern Muse','category'=>'THE STYLE EDIT',
        'subtitle'=>'Style without boundaries',
        'description'=>'An editorial exploration of modern style and individuality.',
        'image'=>$cover_url.'modestudio_magazine_cover_5.png',
        'file'=>'Fashion-Magazine-05-Modern-Muse.pdf',
        'pages'=>'6 PAGES','tag'=>'MODERN CLASSIC'
    ],
    [
        'number'=>'06','title'=>'The Fashion Diary','category'=>'THE JOURNAL EDIT',
        'subtitle'=>'Stories behind every outfit',
        'description'=>'Fashion thoughts, inspiration and everyday style stories.',
        'image'=>$cover_url.'modestudio_magazine_cover_6.png',
        'file'=>'Fashion-Magazine-06-The-Fashion-Diary.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'THE JOURNAL'
    ],
    [
        'number'=>'07','title'=>'Parisian Mood','category'=>'THE CITY EDIT',
        'subtitle'=>'A little French inspiration',
        'description'=>'Classic silhouettes and effortless city style inspiration.',
        'image'=>$cover_url.'modestudio_magazine_cover_7.png',
        'file'=>'Fashion-Magazine-07-Parisian-Mood.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'CITY INSPIRATION'
    ],
    [
        'number'=>'08','title'=>'The Style Archive','category'=>'THE ARCHIVE EDIT',
        'subtitle'=>'Fashion through the years',
        'description'=>'Iconic fashion moments and styles that continue to inspire.',
        'image'=>$cover_url.'modestudio_magazine_cover_8.png',
        'file'=>'Fashion-Magazine-08-The-Style-Archive.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'STYLE ARCHIVE'
    ],
    [
        'number'=>'09','title'=>'Pink Romance','category'=>'THE ROMANCE EDIT',
        'subtitle'=>'A softer kind of statement',
        'description'=>'Dreamy pink inspiration, delicate details and romantic fashion.',
        'image'=>$cover_url.'modestudio_magazine_cover_9.png',
        'file'=>'Fashion-Magazine-09-Pink-Romance.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'SOFT & ROMANTIC'
    ],
    [
        'number'=>'10','title'=>'Beige Elegance','category'=>'THE MINIMAL EDIT',
        'subtitle'=>'Minimalism in every detail',
        'description'=>'Neutral tones, refined styling and modern elegance.',
        'image'=>$cover_url.'modestudio_magazine_cover_10.png',
        'file'=>'Fashion-Magazine-10-Beige-Elegance.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'MINIMAL MOOD'
    ],
    [
        'number'=>'11','title'=>'Blush Collection','category'=>'THE BLUSH EDIT',
        'subtitle'=>'A softer side of fashion',
        'description'=>'Soft pink tones, delicate styling and a dreamy editorial atmosphere.',
        'image'=>$theme_uri.'/assets/images/boutique-magazine-01.jpg',
        'file'=>'Fashion-Magazine-11-Blush-Collection.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'BLUSH MOMENT'
    ],
    [
        'number'=>'12','title'=>'The Beige Edit','category'=>'THE NEUTRAL EDIT',
        'subtitle'=>'Elegance in simplicity',
        'description'=>'A refined collection of neutral tones and beautiful fashion details.',
        'image'=>$theme_uri.'/assets/images/boutique-magazine-02.jpg',
        'file'=>'Fashion-Magazine-12-The-Beige-Edit.pdf',
        'pages'=>'DIGITAL EDITION','tag'=>'NEUTRAL BEAUTY'
    ],
];
?>

<style>
.ms-mag-page {
    --rose:#c18c91;
    --rose-dark:#93666c;
    --ink:#463438;
    --muted:#927d7e;
    --paper:#fbf8f5;
    --line:#ead9d5;
    background:var(--paper);
    color:var(--ink);
    overflow:hidden;
}
.ms-mag-page * {box-sizing:border-box}
.ms-mag-page a {text-decoration:none}

/* HERO */
.ms-mag-hero {
    min-height:590px;
    position:relative;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    isolation:isolate;
    overflow:hidden;
    background:
        linear-gradient(110deg,rgba(91,48,57,.57),rgba(173,112,121,.42)),
        url('<?php echo esc_url($theme_uri . "/assets/images/fashion-hero.jpg"); ?>') center 45%/cover no-repeat;
    background-attachment:fixed;
}
.ms-mag-hero:before {
    content:"";
    position:absolute;
    inset:22px;
    border:1px solid rgba(255,255,255,.38);
    z-index:-1;
    pointer-events:none;
}
.ms-mag-hero:after {
    content:"✳";
    position:absolute;
    right:8%;
    top:12%;
    color:rgba(255,255,255,.65);
    font-size:38px;
}
.ms-mag-hero-inner {
    width:min(1000px,92%);
    padding:100px 20px;
    color:#fffaf7;
    animation:magReveal 1s ease both;
}
.ms-mag-kicker {
    font-size:10px;
    letter-spacing:5px;
    margin-bottom:25px;
    color:#fff0eb;
    text-transform:uppercase;
}
.ms-mag-hero h1 {
    color:#fffaf7;
    font-family:Georgia,serif;
    font-size:clamp(68px,11vw,140px);
    font-weight:400;
    line-height:.85;
    letter-spacing:-7px;
    margin:0;
    text-shadow:0 8px 35px rgba(68,35,40,.25);
}
.ms-mag-hero h1 span {
    display:block;
    font-style:italic;
    font-size:.66em;
    letter-spacing:-3px;
    margin-top:14px;
}
.ms-mag-hero-description {
    max-width:480px;
    margin:32px auto 28px;
    font-size:12px;
    line-height:2;
    color:#fff4f0;
}
.ms-mag-hero-button {
    display:inline-block;
    padding:15px 29px;
    color:#704d52;
    background:#fffaf7;
    border:1px solid rgba(255,255,255,.7);
    font-size:9px;
    letter-spacing:2px;
    text-transform:uppercase;
    transition:.3s;
}
.ms-mag-hero-button:hover {
    background:#704d52;
    color:white;
    transform:translateY(-4px);
}
.ms-mag-hero-bottom {
    position:absolute;
    bottom:27px;
    left:0;
    right:0;
    color:rgba(255,255,255,.85);
    font-size:9px;
    letter-spacing:3px;
    text-transform:uppercase;
}

/* INTRO */
.ms-mag-intro {
    max-width:1000px;
    margin:auto;
    padding:85px 25px 55px;
    text-align:center;
}
.ms-mag-overline {
    color:var(--rose);
    font-size:9px;
    letter-spacing:4px;
    text-transform:uppercase;
}
.ms-mag-intro h2,
.ms-mag-feature h2 {
    font-family:Georgia,serif;
    font-size:clamp(35px,5vw,56px);
    font-weight:400;
    color:#704f53;
    margin:17px 0;
}
.ms-mag-intro h2 em {font-weight:400}
.ms-mag-intro p {
    max-width:620px;
    margin:auto;
    font-size:12px;
    line-height:2.1;
    color:var(--muted);
}
.ms-mag-stats {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    max-width:780px;
    margin:40px auto 0;
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
}
.ms-mag-stat {padding:20px 10px}
.ms-mag-stat + .ms-mag-stat {border-left:1px solid var(--line)}
.ms-mag-stat strong {
    display:block;
    font-family:Georgia,serif;
    font-size:27px;
    font-weight:400;
    color:var(--rose-dark);
}
.ms-mag-stat span {
    display:block;
    margin-top:5px;
    color:#987f81;
    font-size:8px;
    letter-spacing:2px;
    text-transform:uppercase;
}

/* EDITORIAL STRIP */
.ms-mag-strip {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:23px;
    padding:17px 12px;
    margin:0 5%;
    border-top:1px solid var(--line);
    border-bottom:1px solid var(--line);
    color:#97777a;
    font-size:9px;
    letter-spacing:2px;
    text-transform:uppercase;
    flex-wrap:wrap;
}
.ms-mag-strip span {color:#c38e93}

/* COLLECTION */
.ms-mag-grid-section {
    max-width:1300px;
    margin:auto;
    padding:65px 30px 100px;
}
.ms-mag-grid-heading {
    display:flex;
    justify-content:space-between;
    align-items:end;
    gap:20px;
    margin-bottom:38px;
}
.ms-mag-grid-heading h2 {
    font-family:Georgia,serif;
    font-size:clamp(32px,4vw,43px);
    font-weight:400;
    color:#704f53;
    margin:8px 0 0;
}
.ms-mag-grid-heading p {
    font-size:9px;
    color:#987f81;
    letter-spacing:1.5px;
}
.ms-mag-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:30px 23px;
}

/* PREMIUM MAGAZINE CARD */
.ms-mag-card {
    min-width:0;
    position:relative;
    padding:10px;
    background:#fffdfb;
    border:1px solid #e7d2ce;
    outline:1px solid #f0e2de;
    outline-offset:4px;
    box-shadow:0 8px 25px rgba(105,69,73,.055);
    transition:transform .4s,box-shadow .4s;
    animation:magReveal .8s ease both;
}
.ms-mag-card:before,
.ms-mag-card:after {
    content:"✧";
    position:absolute;
    z-index:3;
    color:#bd898e;
    font-size:17px;
    line-height:1;
    background:#fffdfb;
    padding:2px 5px;
}
.ms-mag-card:before {top:4px;left:5px}
.ms-mag-card:after {bottom:4px;right:5px}
.ms-mag-card:hover {
    transform:translateY(-8px);
    box-shadow:0 18px 38px rgba(105,69,73,.15);
}
.ms-mag-image-wrap {
    position:relative;
    overflow:hidden;
    background:#eadbd7;
    aspect-ratio:3/4;
    border:1px solid #ead8d3;
}
.ms-mag-image-wrap:after {
    content:"";
    position:absolute;
    inset:7px;
    border:1px solid rgba(255,255,255,.6);
    pointer-events:none;
}
.ms-mag-image-wrap img {
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:transform .7s;
}
.ms-mag-card:hover .ms-mag-image-wrap img {transform:scale(1.055)}
.ms-mag-number {
    position:absolute;
    z-index:2;
    top:13px;
    left:13px;
    background:rgba(255,250,247,.94);
    padding:8px 11px;
    color:#805d61;
    font-size:9px;
    letter-spacing:1px;
}
.ms-mag-card-info {padding:19px 9px 12px}
.ms-mag-card-topline {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:7px;
    margin-bottom:9px;
}
.ms-mag-category {
    font-size:8px;
    letter-spacing:1.6px;
    color:#b27d83;
    text-transform:uppercase;
}
.ms-mag-tag {
    font-size:7px;
    letter-spacing:1px;
    color:#96777a;
    border:1px solid #ead8d4;
    padding:5px 6px;
    white-space:nowrap;
}
.ms-mag-card-info h3 {
    font-family:Georgia,serif;
    font-weight:400;
    color:#65484b;
    font-size:24px;
    margin:7px 0 5px;
}
.ms-mag-subtitle {
    font-family:Georgia,serif;
    font-size:12px;
    font-style:italic;
    color:#a17e80;
}
.ms-mag-card-info p {
    font-size:10px;
    line-height:1.9;
    color:#8b7b7c;
    min-height:58px;
    margin:13px 0;
}
.ms-mag-card-meta {
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-top:1px solid #f0e5e1;
    padding-top:11px;
    margin-top:10px;
    color:#a08789;
    font-size:8px;
    letter-spacing:1px;
}
.ms-mag-download {
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    width:100%;
    margin-top:15px;
    padding:13px 10px;
    background:#a97980;
    color:#fff;
    border:1px solid #a97980;
    font-size:9px;
    letter-spacing:2px;
    text-transform:uppercase;
    transition:.3s;
}
.ms-mag-download:hover {
    background:#68494e;
    border-color:#68494e;
    color:#fff;
    letter-spacing:2.5px;
}
.ms-mag-download span {font-size:14px}

/* EXTRA EDITORIAL CONTENT */
.ms-mag-quote {
    margin:0 5% 85px;
    padding:55px 25px;
    text-align:center;
    background:#f3e8e4;
    border:1px solid #e7d5d0;
    position:relative;
}
.ms-mag-quote:before {
    content:"✳";
    display:block;
    color:#bd898e;
    font-size:22px;
    margin-bottom:15px;
}
.ms-mag-quote blockquote {
    max-width:740px;
    margin:0 auto;
    color:#76575b;
    font-family:Georgia,serif;
    font-size:clamp(25px,4vw,39px);
    line-height:1.4;
    font-style:italic;
}
.ms-mag-quote p {
    margin:18px 0 0;
    font-size:8px;
    letter-spacing:3px;
    color:#a17e80;
    text-transform:uppercase;
}

/* FINAL FEATURE */
.ms-mag-feature {
    position:relative;
    margin:0 5% 95px;
    padding:65px 30px;
    text-align:center;
    background:#f8efeb;
    border:1px solid #e6d3cf;
    outline:1px solid #f0e2de;
    outline-offset:5px;
}
.ms-mag-feature:before,
.ms-mag-feature:after {
    content:"✧";
    position:absolute;
    color:#c28d91;
    font-size:27px;
}
.ms-mag-feature:before {left:30px;top:22px}
.ms-mag-feature:after {right:30px;bottom:22px}
.ms-mag-feature p {
    max-width:560px;
    margin:0 auto 25px;
    color:#8d7375;
    font-size:11px;
    line-height:2;
}
.ms-mag-feature a {
    display:inline-block;
    padding:14px 25px;
    background:#9e7076;
    color:white;
    font-size:9px;
    letter-spacing:2px;
    text-transform:uppercase;
    transition:.3s;
}
.ms-mag-feature a:hover {
    background:#68494e;
    transform:translateY(-3px);
}

@keyframes magReveal {
    from {opacity:0;transform:translateY(22px)}
    to {opacity:1;transform:translateY(0)}
}

/* RESPONSIVE */
@media(max-width:1000px) {
    .ms-mag-grid {grid-template-columns:repeat(3,minmax(0,1fr))}
}
@media(max-width:700px) {
    .ms-mag-hero {min-height:490px;background-attachment:scroll}
    .ms-mag-hero h1 {letter-spacing:-4px}
    .ms-mag-grid {grid-template-columns:repeat(2,minmax(0,1fr));gap:25px 15px}
    .ms-mag-grid-section {padding:48px 18px 75px}
    .ms-mag-grid-heading {display:block}
    .ms-mag-grid-heading p {margin-top:15px}
    .ms-mag-card-info h3 {font-size:21px}
    .ms-mag-card-info p {min-height:85px}
    .ms-mag-tag {font-size:6px}
    .ms-mag-feature,.ms-mag-quote {margin-left:15px;margin-right:15px}
}
@media(max-width:430px) {
    .ms-mag-grid {grid-template-columns:1fr 1fr;gap:22px 12px}
    .ms-mag-card {padding:7px}
    .ms-mag-card-info {padding:15px 5px 9px}
    .ms-mag-card-info h3 {font-size:18px}
    .ms-mag-category {font-size:7px}
    .ms-mag-card-info p {font-size:9px}
    .ms-mag-card-meta {font-size:7px}
    .ms-mag-download {font-size:8px;letter-spacing:1px}
}
</style>

<main class="ms-mag-page">

    <section class="ms-mag-hero">
        <div class="ms-mag-hero-inner">
            <div class="ms-mag-kicker">MODESTUDIO · THE EDITORIAL COLLECTION</div>
            <h1>THE <span>Magazines</span></h1>
            <p class="ms-mag-hero-description">
                A little world of fashion, inspiration and beautiful stories.
                Discover the editions that celebrate every side of personal style.
            </p>
            <a class="ms-mag-hero-button" href="#magazine-collection">
                Explore the collection
            </a>
        </div>
        <div class="ms-mag-hero-bottom">
            12 EDITIONS · ENDLESS INSPIRATION · MODESTUDIO
        </div>
    </section>

    <section class="ms-mag-intro">
        <span class="ms-mag-overline">A collection made with love</span>
        <h2>Every issue tells <em>a story.</em></h2>
        <p>
            From soft luxury to modern fashion, every ModeStudio edition
            brings together inspiration, ideas and details worth discovering.
            Find the issue that speaks to your style.
        </p>

        <div class="ms-mag-stats">
            <div class="ms-mag-stat">
                <strong>12</strong>
                <span>Editorial editions</span>
            </div>
            <div class="ms-mag-stat">
                <strong>01</strong>
                <span>Creative universe</span>
            </div>
            <div class="ms-mag-stat">
                <strong>∞</strong>
                <span>Style inspiration</span>
            </div>
        </div>
    </section>

    <div class="ms-mag-strip">
        <span>Fashion</span> ✳
        <span>Culture</span> ✳
        <span>Inspiration</span> ✳
        <span>Personal Style</span>
    </div>

    <section class="ms-mag-grid-section" id="magazine-collection">
        <div class="ms-mag-grid-heading">
            <div>
                <span class="ms-mag-overline">The ModeStudio library</span>
                <h2>Explore the editions</h2>
            </div>
            <p>01 — 12 / THE COMPLETE COLLECTION</p>
        </div>

        <div class="ms-mag-grid">
            <?php foreach ($magazines as $magazine) : ?>
                <article class="ms-mag-card">
                    <div class="ms-mag-image-wrap">
                        <span class="ms-mag-number">
                            NO. <?php echo esc_html($magazine['number']); ?>
                        </span>

                        <img
                            src="<?php echo esc_url($magazine['image']); ?>"
                            alt="<?php echo esc_attr($magazine['title']); ?>"
                            loading="lazy"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"
                        >

                        <div class="ms-mag-no-image"
                             style="display:none;width:100%;height:100%;align-items:center;justify-content:center;padding:20px;text-align:center;background:#eadbd7;color:#78575b;font-family:Georgia,serif;font-size:24px;">
                            <?php echo esc_html($magazine['title']); ?>
                        </div>
                    </div>

                    <div class="ms-mag-card-info">
                        <div class="ms-mag-card-topline">
                            <span class="ms-mag-category">
                                <?php echo esc_html($magazine['category']); ?>
                            </span>
                            <span class="ms-mag-tag">
                                <?php echo esc_html($magazine['tag']); ?>
                            </span>
                        </div>

                        <h3><?php echo esc_html($magazine['title']); ?></h3>

                        <div class="ms-mag-subtitle">
                            <?php echo esc_html($magazine['subtitle']); ?>
                        </div>

                        <p><?php echo esc_html($magazine['description']); ?></p>

                        <div class="ms-mag-card-meta">
                            <span>MODESTUDIO DIGITAL</span>
                            <span><?php echo esc_html($magazine['pages']); ?></span>
                        </div>

                        <a
                            class="ms-mag-download"
                            href="<?php echo esc_url($download_url . $magazine['file']); ?>"
                            download
                        >
                            DOWNLOAD <span>↓</span>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="ms-mag-quote">
        <blockquote>
            “Fashion is not only what we wear.
            It is the story we choose to tell.”
        </blockquote>
        <p>A little ModeStudio thought</p>
    </section>

    <section class="ms-mag-feature">
        <span class="ms-mag-overline">Your next inspiration awaits</span>
        <h2>More than a magazine.</h2>
        <p>
            A creative space for fashion lovers, curious minds and anyone
            who finds inspiration in the little details. Explore the collection
            and discover your next favourite edition.
        </p>
        <a href="<?php echo esc_url(home_url('/the-boutique/')); ?>">
            Back to The Boutique
        </a>
    </section>

</main>

<?php get_footer(); ?>

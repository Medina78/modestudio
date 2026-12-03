
<?php
/** ModeStudio — editorial fashion WordPress theme. */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/* =========================================================
   THEME SETUP
   ========================================================= */

function modestudio_setup() {

    load_theme_textdomain(
        'modestudio',
        get_template_directory() . '/languages'
    );

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'align-wide' );
    add_theme_support( 'customize-selective-refresh-widgets' );

    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script'
        )
    );

    add_theme_support(
        'custom-logo',
        array(
            'height'      => 90,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true
        )
    );

    register_nav_menus(
        array(
            'primary' => __( 'Primary Menu', 'modestudio' ),
            'footer'  => __( 'Footer Menu', 'modestudio' )
        )
    );

    add_image_size( 'modestudio-card', 780, 980, true );
    add_image_size( 'modestudio-feature', 1500, 1000, true );
}

add_action( 'after_setup_theme', 'modestudio_setup' );


/* =========================================================
   CSS AND JAVASCRIPT
   ========================================================= */

function modestudio_assets() {

    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();

    // Google Fonts
    wp_enqueue_style(
        'modestudio-fonts',
        'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Cormorant+Garamond:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;1,500;1,600&display=swap',
        array(),
        null
    );

    // Main theme stylesheet
    $style_path = get_stylesheet_directory() . '/style.css';

    $style_version = file_exists( $style_path )
        ? filemtime( $style_path )
        : '2.0.1';

    wp_enqueue_style(
        'modestudio-style',
        get_stylesheet_uri(),
        array( 'modestudio-fonts' ),
        $style_version
    );

    // Main CSS
    $main_path = $theme_path . '/assets/css/main.css';

    $main_version = file_exists( $main_path )
        ? filemtime( $main_path )
        : '2.0.1';

    wp_enqueue_style(
        'modestudio-main',
        $theme_uri . '/assets/css/main.css',
        array( 'modestudio-style' ),
        $main_version
    );


    // ABOUT PAGE CSS
    if (
        is_page( 'about' ) ||
        is_page_template( 'page-about.php' )
    ) {

        $about_path = $theme_path . '/assets/css/about.css';

        $about_version = file_exists( $about_path )
            ? filemtime( $about_path )
            : '2.0.1';

        wp_enqueue_style(
            'modestudio-about',
            $theme_uri . '/assets/css/about.css',
            array( 'modestudio-main' ),
            $about_version
        );
    }


    // STYLE NOTES PAGE CSS
    if (
        is_page( 'style-notes' ) ||
        is_page_template( 'page-style-notes.php' )
    ) {

        $notes_path = $theme_path . '/assets/css/notes.css';

        $notes_version = file_exists( $notes_path )
            ? filemtime( $notes_path )
            : '2.0.1';

        wp_enqueue_style(
            'modestudio-notes',
            $theme_uri . '/assets/css/notes.css',
            array( 'modestudio-main' ),
            $notes_version
        );
    }


    // CONTACT PAGE CSS
    if (
        is_page( 'contact' ) ||
        is_page_template( 'page-contact.php' )
    ) {

        $contact_path = $theme_path . '/assets/css/contact.css';

        $contact_version = file_exists( $contact_path )
            ? filemtime( $contact_path )
            : '2.0.1';

        wp_enqueue_style(
            'modestudio-contact',
            $theme_uri . '/assets/css/contact.css',
            array( 'modestudio-main' ),
            $contact_version
        );
    }

        // JOURNAL PAGE CSS
    if (
        is_page( 'journal' ) ||
        is_page_template( 'page-journal.php' )
    ) {

        $journal_path = $theme_path . '/assets/css/journal.css';

        $journal_version = file_exists( $journal_path )
            ? filemtime( $journal_path )
            : '2.0.1';

        wp_enqueue_style(
            'modestudio-journal',
            $theme_uri . '/assets/css/journal.css',
            array( 'modestudio-main' ),
            $journal_version
        );
    }


    // Main JavaScript
    $script_path = $theme_path . '/assets/js/main.js';

    $script_version = file_exists( $script_path )
        ? filemtime( $script_path )
        : '2.0.1';

    wp_enqueue_script(
        'modestudio-main',
        $theme_uri . '/assets/js/main.js',
        array(),
        $script_version,
        true
    );
}

add_action( 'wp_enqueue_scripts', 'modestudio_assets' );


/* =========================================================
   MENU FALLBACK
   ========================================================= */

function modestudio_menu_fallback() {

    $items = array(
        'Home'       => '/',
        'About'      => '/about/',
        'Journal'    => '/journal/',
        'Lookbook'   => '/lookbook/',
        'Style Notes'=> '/style-notes/',
        'Contact'    => '/contact/'
    );

    echo '<ul class="ms-menu">';

    foreach ( $items as $label => $path ) {

        echo '<li><a href="' .
            esc_url( home_url( $path ) ) .
            '">' .
            esc_html( $label ) .
            '</a></li>';
    }

    echo '</ul>';
}


/* =========================================================
   STARTER PAGES AND NAVIGATION MENU
   ========================================================= */

function modestudio_create_starter_content() {

    if ( get_option( 'modestudio_starter_content_v2' ) ) {
        return;
    }

    $pages = array(
        'about' => array(
            'About',
            'page-about.php'
        ),

        'journal' => array(
            'Journal',
            'page-journal.php'
        ),

        'lookbook' => array(
            'Lookbook',
            'page-lookbook.php'
        ),

        'style-notes' => array(
            'Style Notes',
            'page-style-notes.php'
        ),

        'contact' => array(
            'Contact',
            'page-contact.php'
        ),

        'faq' => array(
            'FAQ',
            'page-faq.php'
        )
    );


    foreach ( $pages as $slug => $data ) {

        $existing = get_page_by_path( $slug );

        if ( ! $existing ) {

            $id = wp_insert_post(
                array(
                    'post_title'  => $data[0],
                    'post_name'   => $slug,
                    'post_status' => 'publish',
                    'post_type'   => 'page'
                )
            );

            if ( $id && ! is_wp_error( $id ) ) {

                update_post_meta(
                    $id,
                    '_wp_page_template',
                    $data[1]
                );
            }

        } else {

            $template = get_page_template_slug( $existing->ID );

            if ( ! $template || 'default' === $template ) {

                update_post_meta(
                    $existing->ID,
                    '_wp_page_template',
                    $data[1]
                );
            }
        }
    }


    // Create the main navigation menu
    $menu_name = 'ModeStudio Main Menu';

    $menu = wp_get_nav_menu_object( $menu_name );

    $menu_id = $menu
        ? $menu->term_id
        : wp_create_nav_menu( $menu_name );


    if ( $menu_id && ! is_wp_error( $menu_id ) ) {

        $locations = get_theme_mod(
            'nav_menu_locations',
            array()
        );

        $locations['primary'] = $menu_id;
        $locations['footer']  = $menu_id;

        set_theme_mod(
            'nav_menu_locations',
            $locations
        );


        if ( ! wp_get_nav_menu_items( $menu_id ) ) {

            $links = array(
                array( 'Home', home_url( '/' ) ),
                array( 'About', home_url( '/about/' ) ),
                array( 'Journal', home_url( '/journal/' ) ),
                array( 'Lookbook', home_url( '/lookbook/' ) ),
                array( 'Style Notes', home_url( '/style-notes/' ) ),
                array( 'Contact', home_url( '/contact/' ) )
            );


            foreach ( $links as $link ) {

                wp_update_nav_menu_item(
                    $menu_id,
                    0,
                    array(
                        'menu-item-title'  => $link[0],
                        'menu-item-url'    => $link[1],
                        'menu-item-status' => 'publish',
                        'menu-item-type'   => 'custom'
                    )
                );
            }
        }
    }


    update_option(
        'modestudio_starter_content_v2',
        '1'
    );
}

add_action(
    'after_switch_theme',
    'modestudio_create_starter_content'
);

add_action(
    'admin_init',
    'modestudio_create_starter_content'
);


/* =========================================================
   EXCERPT SETTINGS
   ========================================================= */

function modestudio_excerpt_length( $length ) {
    return 26;
}

add_filter(
    'excerpt_length',
    'modestudio_excerpt_length',
    99
);


function modestudio_excerpt_more( $more ) {
    return '…';
}

add_filter(
    'excerpt_more',
    'modestudio_excerpt_more'
);


/* =========================================================
   BODY CLASSES
   ========================================================= */

function modestudio_body_classes( $classes ) {

    if ( is_front_page() ) {
        $classes[] = 'ms-is-home';
    }

    if ( is_page_template( 'page-journal.php' ) ) {
        $classes[] = 'ms-is-journal';
    }

    return $classes;
}

add_filter(
    'body_class',
    'modestudio_body_classes'
);


/* =========================================================
   CONTACT FORM HANDLER
   ========================================================= */

function modestudio_handle_contact_form() {

    if ( empty( $_POST['ms_contact_submit'] ) ) {
        return;
    }

    if (
        ! isset( $_POST['ms_contact_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['ms_contact_nonce'] )
            ),
            'ms_contact'
        )
    ) {
        return;
    }


    $name = isset( $_POST['ms_name'] )
        ? sanitize_text_field( wp_unslash( $_POST['ms_name'] ) )
        : '';

    $email = isset( $_POST['ms_email'] )
        ? sanitize_email( wp_unslash( $_POST['ms_email'] ) )
        : '';

    $message = isset( $_POST['ms_message'] )
        ? sanitize_textarea_field( wp_unslash( $_POST['ms_message'] ) )
        : '';


    if ( $name && is_email( $email ) && $message ) {

        $to = get_option( 'admin_email' );

        $subject = sprintf(
            'ModeStudio message from %s',
            $name
        );

        $body = "Name: {$name}\nEmail: {$email}\n\n{$message}";


        if (
            wp_mail(
                $to,
                $subject,
                $body,
                array(
                    'Reply-To: ' . $name . ' <' . $email . '>'
                )
            )
        ) {

            $GLOBALS['modestudio_contact_sent'] = true;

        } else {

            $GLOBALS['modestudio_contact_error'] = true;
        }

    } else {

        $GLOBALS['modestudio_contact_error'] = true;
    }
}

add_action(
    'template_redirect',
    'modestudio_handle_contact_form'
);


/* =========================================================
   DELETE OWN COMMENTS
   ========================================================= */

function modestudio_handle_comment_delete() {

    if ( ! isset( $_GET['ms_delete_comment'] ) ) {
        return;
    }


    if ( ! is_user_logged_in() ) {
        wp_die( 'You must be logged in to delete your comment.' );
    }


    $comment_id = absint( $_GET['ms_delete_comment'] );

    if ( ! $comment_id ) {
        wp_die( 'Invalid comment.' );
    }


    $comment = get_comment( $comment_id );

    if ( ! $comment ) {
        wp_die( 'Comment not found.' );
    }


    $user_id = get_current_user_id();

    if ( (int) $comment->user_id !== $user_id ) {
        wp_die( 'You can only delete your own comments.' );
    }


    if (
        ! isset( $_GET['_wpnonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_GET['_wpnonce'] )
            ),
            'ms_delete_comment_' . $comment_id
        )
    ) {
        wp_die( 'Security verification failed.' );
    }


    if ( ! current_user_can( 'edit_comment', $comment_id ) ) {
        wp_die( 'You do not have permission to delete this comment.' );
    }


    wp_trash_comment( $comment_id );


    wp_safe_redirect(
        get_permalink( $comment->comment_post_ID ) . '#comments'
    );

    exit;
}

add_action(
    'template_redirect',
    'modestudio_handle_comment_delete'
);


/* =====================================================
   MODESTUDIO — CUSTOM FASHION GALLERY
===================================================== */

function modestudio_register_gallery() {

    $labels = array(
        'name'               => 'ModeStudio Gallery',
        'singular_name'      => 'Gallery Image',
        'menu_name'          => 'ModeStudio Gallery',
        'add_new'            => 'Add New Image',
        'add_new_item'       => 'Add New Gallery Image',
        'edit_item'          => 'Edit Gallery Image',
        'new_item'           => 'New Gallery Image',
        'view_item'          => 'View Gallery Image',
        'search_items'       => 'Search Gallery',
        'not_found'          => 'No gallery images found',
        'not_found_in_trash' => 'No gallery images in trash',
        'featured_image'     => 'Gallery Photograph',
        'set_featured_image' => 'Choose Gallery Photograph',
        'remove_featured_image' => 'Remove Photograph',
        'use_featured_image' => 'Use as Gallery Photograph',
    );

    register_post_type('ms_gallery', array(
        'labels'             => $labels,
        'public'             => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_admin_bar'  => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-format-gallery',
        'supports'           => array(
            'title',
            'thumbnail',
            'excerpt',
            'page-attributes'
        ),
        'has_archive'        => false,
        'publicly_queryable' => false,
        'exclude_from_search'=> true,
    ));

}

add_action('init', 'modestudio_register_gallery');


/* =========================================
   MODESTUDIO ACCESSORIES ORDERS
========================================= */

add_action('init', function () {

    register_post_type('ms_accessory_order', array(
        'labels' => array(
            'name' => 'Accessories Orders',
            'singular_name' => 'Accessory Order',
            'menu_name' => 'Accessories Orders',
        ),
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-cart',
        'supports' => array('title'),
        'capability_type' => 'post',
        'map_meta_cap' => true,
    ));

});

add_action('wp_ajax_ms_place_accessory_order', 'ms_place_accessory_order');
add_action('wp_ajax_nopriv_ms_place_accessory_order', 'ms_place_accessory_order');

function ms_place_accessory_order() {

    check_ajax_referer('ms_accessory_order_nonce', 'nonce');

    $name = sanitize_text_field($_POST['name'] ?? '');
    $address = sanitize_textarea_field($_POST['address'] ?? '');
    $product = sanitize_text_field($_POST['product'] ?? '');
    $quantity = absint($_POST['quantity'] ?? 0);
    $payment = sanitize_text_field($_POST['payment'] ?? '');

    $prices = array(
        'The Silk Scarf' => 18,
        'The Blush Belt' => 22,
        'Classic Sunglasses' => 25,
        'Minimalist Rings' => 16,
        'The Elegant Watch' => 35,
        'The Pearl Necklace' => 28,
        'Boutique Accessory 01' => 24,
        'Boutique Accessory 02' => 26,
    );

    if (
        !$name ||
        !$address ||
        !$quantity ||
        $quantity > 3 ||
        !isset($prices[$product]) ||
        !in_array($payment, array('Cash', 'Card'), true)
    ) {
        wp_send_json_error(array(
            'message' => 'Please check your order details.'
        ));
    }

    $total = $prices[$product] * $quantity;

    $order_id = wp_insert_post(array(
        'post_type' => 'ms_accessory_order',
        'post_status' => 'private',
        'post_title' => 'Order - ' . $product . ' - ' . $name,
    ));

    if (is_wp_error($order_id) || !$order_id) {
        wp_send_json_error(array(
            'message' => 'Could not save the order.'
        ));
    }

    update_post_meta($order_id, 'ms_customer_name', $name);
    update_post_meta($order_id, 'ms_customer_address', $address);
    update_post_meta($order_id, 'ms_order_product', $product);
    update_post_meta($order_id, 'ms_order_quantity', $quantity);
    update_post_meta($order_id, 'ms_order_payment', $payment);
    update_post_meta($order_id, 'ms_order_total', $total);
    update_post_meta($order_id, 'ms_order_status', 'Received');

    wp_send_json_success(array(
        'order_id' => $order_id,
        'product' => $product,
        'quantity' => $quantity,
        'total' => number_format($total, 2),
        'payment' => $payment,
    ));
}

add_action('wp_head', function () {
    if (!is_page()) {
        return;
    }
    ?>
    <script>
        window.msAccessoryOrder = {
            ajaxUrl: <?php echo wp_json_encode(admin_url('admin-ajax.php')); ?>,
            nonce: <?php echo wp_json_encode(wp_create_nonce('ms_accessory_order_nonce')); ?>
        };
    </script>
    <?php
});

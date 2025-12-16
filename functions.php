<?php 
function add_style() {
        wp_enqueue_style('base-style',  get_template_directory_uri() . '/style.css',array(),wp_get_theme()->get('Version')); 
        wp_enqueue_script(
            'tim-animation',
            get_stylesheet_directory_uri() . '/animation.js',
            array(),
            filemtime(get_stylesheet_directory() . '/animation.js'),
            true
        );
        wp_enqueue_script(
            'tim-carousel',
            get_stylesheet_directory_uri() . '/carousel.js',
            array(),
            filemtime(get_stylesheet_directory() . '/carousel.js'),
            true
        );
        wp_enqueue_script(
            'tim-menu',
            get_template_directory_uri() . '/MenuBurger.js',
            array(),
            false,
            true
        );
}
add_action('wp_enqueue_scripts', 'add_style');


function enqueue_scroll_animations() {
    wp_enqueue_script('scroll-animations', get_template_directory_uri() . '/js/scroll-animations.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'enqueue_scroll_animations');

function hide_editor_on_gallery_template() {
    if (isset($_GET['post'])) {
        $post_id = $_GET['post'];
    } elseif (isset($_POST['post_ID'])) {
        $post_id = $_POST['post_ID'];
    } else {
        return;
    }
    $template_file = get_post_meta($post_id, '_wp_page_template', true);

    if($template_file == 'galerie.php'){
        remove_post_type_support('page', 'editor');
    }
}
add_action( 'admin_init', 'hide_editor_on_gallery_template' );


// Menu
function enregistrer_header_footer() {
    register_nav_menus( array(
        'header-menu' => 'Menu Principal',
        'footer-menu' => 'Menu Pied de page'
    ) );
    
    add_theme_support( 'html5', array( 
        'comment-list', 
        'comment-form', 
        'search-form', 
        'gallery', 
        'caption', 
        'style', 
        'script' 
    ) );

    add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'enregistrer_header_footer' );

//Generaux
add_filter( 'wp_speculation_rules_configuration', '__return_null' );
add_filter( 'wp_img_tag_add_auto_sizes', '__return_false' );
add_filter('show_admin_bar', '__return_false');




/**
 * Extend WordPress Search to include ACF fields
 */
function my_advanced_custom_search( $where, $wp_query ) {
    global $wpdb;

    if ( is_search() && ! is_admin() && $wp_query->is_main_query() ) {
        $search_term = $wp_query->get( 's' );

        // 1. List the ACF field names you want to search
        $acf_fields = array('projet_description', 'projet_owner');

        // 2. Build the query to search postmeta
        $where .= " OR (
            {$wpdb->posts}.ID IN (
                SELECT post_id FROM {$wpdb->postmeta}
                WHERE meta_key IN ('" . implode("','", $acf_fields) . "')
                AND meta_value LIKE '%{$wpdb->esc_like($search_term)}%'
            )
        )";
    }

    return $where;
}
add_filter( 'posts_where', 'my_advanced_custom_search', 10, 2 );

/**
 * Prevent duplicates in search results
 * (Searching meta sometimes returns the same post twice)
 */
function my_search_distinct( $where ) {
    global $wp_query;
    if ( is_search() && !is_admin() && $wp_query->is_main_query() ) {
        return "DISTINCT";
    }
    return $where;
}
add_filter( 'posts_distinct', 'my_search_distinct' );
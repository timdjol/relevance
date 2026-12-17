<?php
/**
 * Theme Functions
 *
 * Website: relevance.kg
 * WordPress + WooCommerce + ACF
 *
 * Target: PHP 8.3 / PHP 8.4
 */

defined('ABSPATH') || exit;


/**
 * ========================================
 * 1. THEME SETUP
 * ========================================
 */

function relevance_theme_setup() {

    add_theme_support('post-thumbnails');

    // Сохранено для совместимости с темой.
    add_theme_support('do_shortcode');
    add_theme_support('widgets');

    // Поддержка WooCommerce.
    add_theme_support('woocommerce');

    register_nav_menus([
        'main-menu'   => __('Main Menu', 'relevance'),
        'cat-menu'    => __('Cat Menu', 'relevance'),
        'footer-menu' => __('Footer Menu', 'relevance'),
    ]);
}

add_action('after_setup_theme', 'relevance_theme_setup');


/**
 * ========================================
 * 2. ASSET VERSIONING
 * ========================================
 *
 * Автоматическое обновление кеша CSS/JS
 * после изменения файлов.
 */

function relevance_asset_version($relative_path, $fallback = '1.0') {

    $file = get_template_directory() . $relative_path;

    if (is_file($file)) {
        return (string) filemtime($file);
    }

    return $fallback;
}


/**
 * ========================================
 * 3. CSS / JAVASCRIPT
 * ========================================
 */

function custom_scripts() {

    $theme_uri = get_template_directory_uri();

    wp_enqueue_style(
        'intl_css',
        $theme_uri . '/css/intl.css',
        [],
        relevance_asset_version('/css/intl.css')
    );

    wp_enqueue_style(
        'main',
        $theme_uri . '/css/main.min.css',
        ['intl_css'],
        relevance_asset_version('/css/main.min.css')
    );

    wp_enqueue_style(
        'style',
        $theme_uri . '/style.css',
        ['main'],
        relevance_asset_version('/style.css')
    );

    wp_enqueue_script(
        'scripts',
        $theme_uri . '/js/scripts.min.js',
        [],
        relevance_asset_version('/js/scripts.min.js'),
        [
            'in_footer' => true,
        ]
    );
}

add_action('wp_enqueue_scripts', 'custom_scripts');


/**
 * ========================================
 * 4. WIDGETS
 * ========================================
 */

function relevance_register_sidebars() {

    register_sidebar([
        'name'          => 'Категории',
        'id'            => 'catmenu',
        'description'   => 'Виджеты категорий',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget'  => '</li>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);
}

add_action('widgets_init', 'relevance_register_sidebars');


/**
 * ========================================
 * 5. EXCERPTS
 * ========================================
 */

function custom_excerpt_length($length) {
    return 30;
}

add_filter('excerpt_length', 'custom_excerpt_length', 999);


function relevance_excerpt_more($more) {
    return ' ...';
}

add_filter('excerpt_more', 'relevance_excerpt_more');


/**
 * ========================================
 * 6. ACF OPTIONS PAGE
 * ========================================
 */

function relevance_acf_options_page() {

    if (!function_exists('acf_add_options_page')) {
        return;
    }

    acf_add_options_page([
        'page_title' => 'Контактные данные',
        'menu_title' => 'Контактные данные',
        'menu_slug'  => 'theme-general-settings',

        // Только администраторы.
        'capability' => 'manage_options',

        'redirect' => false,
    ]);
}

add_action('acf/init', 'relevance_acf_options_page');


/**
 * ========================================
 * 7. CLEAN WORDPRESS HEAD
 * ========================================
 */

function relevance_clean_head() {

    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'wp_shortlink_wp_head', 10);
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
}

add_action('after_setup_theme', 'relevance_clean_head');


/**
 * ========================================
 * 8. USER ROLES
 * ========================================
 */

function relevance_is_editor() {

    $user = wp_get_current_user();

    return in_array(
        'editor',
        (array) $user->roles,
        true
    );
}


/**
 * ========================================
 * 9. ADMIN MENU
 * ========================================
 */

function my_remove_menu_pages() {

    if (!relevance_is_editor()) {
        return;
    }

    remove_menu_page('tools.php');
    remove_menu_page('edit-comments.php');
    remove_menu_page('profile.php');
    remove_menu_page('themes.php');
    remove_menu_page('users.php');

    remove_submenu_page(
        'edit.php',
        'edit-tags.php?taxonomy=post_tag'
    );
}

add_action('admin_menu', 'my_remove_menu_pages', 999);


/**
 * ========================================
 * 10. ADMIN BAR
 * ========================================
 */

function pss_remove_wp_logo($wp_admin_bar) {

    $wp_admin_bar->remove_node('wp-logo');
}

add_action('admin_bar_menu', 'pss_remove_wp_logo', 999);


/**
 * ========================================
 * 11. ADMIN FOOTER
 * ========================================
 */

function wph_admin_footer_text($text) {

    return '<i>Relevance</i>';
}

add_filter('admin_footer_text', 'wph_admin_footer_text');


/**
 * ========================================
 * 12. CUSTOM LOGIN LOGO
 * ========================================
 */

function my_login_logo() {

    $logo_url = get_template_directory_uri()
        . '/img/logoform.svg';

    ?>
    <style>
        #login h1 a {
            background-image: url('<?php echo esc_url($logo_url); ?>');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            width: 240px;
            margin-bottom: 0;
        }

        .login form {
            margin-top: 0;
        }
    </style>
    <?php
}

add_action('login_head', 'my_login_logo');


/**
 * ========================================
 * 13. WOOCOMMERCE CUSTOM TEMPLATE
 * ========================================
 */

function custom_single_product_template_include($template) {

    if (!class_exists('WooCommerce')) {
        return $template;
    }

    if (!is_singular('product')) {
        return $template;
    }

    if (!has_term('probnyj-set', 'product_cat')) {
        return $template;
    }

    $custom_template = get_stylesheet_directory()
        . '/woocommerce/single-product-promo.php';

    if (is_file($custom_template)) {
        return $custom_template;
    }

    return $template;
}

add_filter(
    'template_include',
    'custom_single_product_template_include',
    50
);


/**
 * ========================================
 * 14. NEWS POST TYPE
 * ========================================
 */

function custom_type_news() {

    register_post_type('news', [
        'labels' => [
            'name'          => 'Новости',
            'singular_name' => 'Новость',
        ],

        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,

        'menu_icon' => 'dashicons-media-text',

        'query_var' => true,

        'rewrite' => [
            'slug' => 'news',
        ],

        'capability_type' => 'post',

        'has_archive'  => true,
        'hierarchical' => true,

        'supports' => [
            'title',
            'editor',
            'thumbnail',
        ],

        'taxonomies' => [
            'news',
            'category',
        ],
    ]);
}

add_action('init', 'custom_type_news');


/**
 * ========================================
 * 15. BLOG POST TYPE
 * ========================================
 */

function custom_type_blog() {

    register_post_type('blog', [
        'labels' => [
            'name'          => 'Блог',
            'singular_name' => 'Блог',
        ],

        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,

        'menu_icon' => 'dashicons-media-text',

        'query_var' => true,

        'rewrite' => [
            'slug' => 'blog',
        ],

        'capability_type' => 'post',

        'has_archive'  => true,
        'hierarchical' => true,

        'supports' => [
            'title',
            'editor',
            'thumbnail',
        ],

        'taxonomies' => [
            'blog',
            'category',
        ],
    ]);
}

add_action('init', 'custom_type_blog');


/**
 * ========================================
 * 16. SEARCH FORM
 * ========================================
 *
 * Сохранена для совместимости с шаблонами.
 */

function my_get_search_form() {

    $form = sprintf(
        '<form id="searchform" role="search" method="get" action="%s">
            <img class="icon" src="%s" alt="">
            <div class="form-group">
                <input
                    name="s"
                    id="s"
                    placeholder="Поиск..."
                    type="search"
                    value="%s"
                >
            </div>
            <button
                class="btn"
                type="submit"
                id="searchsubmit"
            >
                Искать
            </button>
        </form>',

        esc_url(home_url('/')),

        esc_url(
            get_stylesheet_directory_uri() . '/img/search.svg'
        ),

        esc_attr(get_search_query())
    );

    echo apply_filters('get_search_form', $form);
}


/**
 * ========================================
 * 17. SEARCH CATEGORY FILTER
 * ========================================
 */

function search_by_cat($query) {

    if (
        is_admin() ||
        !$query->is_main_query() ||
        !$query->is_search()
    ) {
        return;
    }

    if (
        !isset($_GET['cat']) ||
        !is_scalar($_GET['cat'])
    ) {
        return;
    }

    $cat = absint(
        wp_unslash($_GET['cat'])
    );

    if ($cat > 0) {
        $query->set('cat', $cat);
    }
}

add_action('pre_get_posts', 'search_by_cat');


/**
 * ========================================
 * 18. ADMIN STYLES
 * ========================================
 */

function my_custom_fonts() {

    echo '<style>
        .toplevel_page_wpseo_workouts {
            display: none;
        }
    </style>';
}

add_action('admin_head', 'my_custom_fonts');


/**
 * ========================================
 * 19. DISABLE WORDPRESS SEARCH
 * ========================================
 *
 * Сохранено существующее поведение.
 */

function disable_search_query() {

    if (!is_search()) {
        return;
    }

    wp_safe_redirect(home_url('/'), 302);
    exit;
}

add_action('template_redirect', 'disable_search_query');


/**
 * ========================================
 * 20. SCHEMA.ORG
 * ========================================
 */

function relevance_output_schema() {

    if (is_admin()) {
        return;
    }

    $site_name = get_bloginfo('name');
    $site_url  = home_url('/');
    $logo      = get_site_icon_url();

    $organization_id = home_url('/#organization');
    $website_id      = home_url('/#website');

    $schema = [];


    /**
     * ORGANIZATION
     */

    if (is_front_page()) {

        $organization = [
            '@type' => 'Organization',
            '@id'   => $organization_id,
            'name'  => $site_name,
            'url'   => $site_url,
        ];

        if (!empty($logo)) {
            $organization['logo'] = [
                '@type' => 'ImageObject',
                'url'   => $logo,
            ];
        }

        $schema[] = $organization;


        /**
         * WEBSITE
         */

        $schema[] = [
            '@type' => 'WebSite',
            '@id'   => $website_id,
            'url'   => $site_url,
            'name'  => $site_name,
            'publisher' => [
                '@id' => $organization_id,
            ],
        ];
    }


    /**
     * WEBPAGE
     */

    if (is_page()) {

        $schema[] = [
            '@type' => 'WebPage',
            '@id'   => get_permalink() . '#webpage',
            'name'  => get_the_title(),
            'url'   => get_permalink(),
            'isPartOf' => [
                '@id' => $website_id,
            ],
        ];
    }


    /**
     * SERVICE
     */

    if (is_singular('service')) {

        $schema[] = [
            '@type' => 'Service',
            '@id'   => get_permalink() . '#service',
            'name'  => get_the_title(),
            'description' => wp_strip_all_tags(
                get_the_excerpt()
            ),
            'provider' => [
                '@id' => $organization_id,
            ],
        ];
    }


    /**
     * ARTICLE
     *
     * Только новости, блог и обычные записи.
     * Товары WooCommerce исключены.
     */

    if (is_singular(['post', 'news', 'blog'])) {

        $schema[] = [
            '@type' => 'Article',
            '@id'   => get_permalink() . '#article',

            'headline' => get_the_title(),

            'datePublished' => get_the_date('c'),
            'dateModified'  => get_the_modified_date('c'),

            'author' => [
                '@type' => 'Person',
                'name'  => get_the_author(),
            ],

            'publisher' => [
                '@id' => $organization_id,
            ],

            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id'   => get_permalink(),
            ],
        ];
    }


    /**
     * BREADCRUMBS
     */

    if (is_singular() && !is_front_page()) {

        $schema[] = [
            '@type' => 'BreadcrumbList',
            '@id'   => get_permalink() . '#breadcrumb',

            'itemListElement' => [
                [
                    '@type'     => 'ListItem',
                    'position'  => 1,
                    'name'      => 'Главная',
                    'item'      => $site_url,
                ],
                [
                    '@type'     => 'ListItem',
                    'position'  => 2,
                    'name'      => get_the_title(),
                    'item'      => get_permalink(),
                ],
            ],
        ];
    }


    /**
     * OUTPUT
     */

    if (empty($schema)) {
        return;
    }

    $json = wp_json_encode(
        [
            '@context' => 'https://schema.org',
            '@graph'   => $schema,
        ],
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES |
        JSON_HEX_TAG |
        JSON_HEX_AMP |
        JSON_HEX_APOS |
        JSON_HEX_QUOT
    );

    if ($json === false) {
        return;
    }

    echo '<script type="application/ld+json">'
        . $json
        . '</script>';
}

add_action('wp_head', 'relevance_output_schema');
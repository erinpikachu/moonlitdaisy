<?php
/**
 * moonlitdaisy functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package moonlitdaisy
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function moonlitdaisy_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on moonlitdaisy, use a find and replace
		* to change 'moonlitdaisy' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'moonlitdaisy', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__( 'Primary', 'moonlitdaisy' ),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'moonlitdaisy_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'moonlitdaisy_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function moonlitdaisy_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'moonlitdaisy_content_width', 640 );
}
add_action( 'after_setup_theme', 'moonlitdaisy_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function moonlitdaisy_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'moonlitdaisy' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'moonlitdaisy' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'moonlitdaisy_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function moonlitdaisy_scripts() {
	wp_enqueue_style( 'moonlitdaisy-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'moonlitdaisy-style', 'rtl', 'replace' );

  if ( !is_page( 'signals' ) ) {
	  wp_enqueue_script( 'moonlitdaisy-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );
	  //wp_enqueue_script( 'moonlitdaisy-custom', get_template_directory_uri() . '/js/custom.js', array(), _S_VERSION, true );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
	if ( is_page( 'signals' ) ) {
		wp_enqueue_script( 'moonlitdaisy-signals', get_template_directory_uri() . '/js/signals.js', array(), _S_VERSION, true );
	}
}
add_action( 'wp_enqueue_scripts', 'moonlitdaisy_scripts' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}


add_action( 'wp_print_styles', 'wps_deregister_styles', 100 );
function wps_deregister_styles() {
    wp_dequeue_style( 'wp-block-library-css' );
    wp_deregister_style( 'wp-block-library-css' );
}

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_filter('the_content_feed', 'wp_staticize_emoji');
remove_filter('comment_text_rss', 'wp_staticize_emoji');
remove_filter('wp_mail', 'wp_staticize_emoji_for_email');

/**
 * Moonlit Daisy — Signal API
 *
 * Provides an abstract "signal state" derived from external conditions.
 * Designed to power the Observatory / Signal page.
 *
 * Endpoint:
 *   GET /wp-json/moonlit/v1/signal
 *
 * Characteristics:
 * - Read-only
 * - Cached
 * - No authentication required
 * - Abstracted (does not expose raw weather data by default)
 */

/**
 * Register the Signal API endpoint.
 */
add_action('rest_api_init', function () {
  register_rest_route('moonlit/v1', '/signal', [
    'methods'  => 'GET',
    'callback' => 'moonlit_get_signal',
    'permission_callback' => '__return_true',
  ]);
});

/**
 * Main Signal endpoint handler.
 *
 * Fetches external data (weather), translates it into an abstract state,
 * caches the result, and returns a stable payload for frontend use.
 *
 * @param WP_REST_Request $request
 * @return WP_REST_Response
 */
function moonlit_get_signal(WP_REST_Request $request) {

  /* --------------------------------------------------
   * Configuration
   * -------------------------------------------------- */

  // Fixed location to keep the signal consistent (not visitor-based)
  // Replace with your preferred coordinates.
  $latitude  = 42.9996267478327;
  $longitude = -81.17625313580423;

  // Cache configuration
  $cache_key = 'moonlit_signal_v1';
  $cache_ttl = 15 * MINUTE_IN_SECONDS;

  // Allow cache bypass for debugging: ?fresh=1
  $force_refresh = (int) $request->get_param('fresh') === 1;

  /* --------------------------------------------------
   * Cache check
   * -------------------------------------------------- */

  if (!$force_refresh) {
    $cached = get_transient($cache_key);
    if ($cached) {
      return rest_ensure_response($cached);
    }
  }

  /* --------------------------------------------------
   * External fetch (Open-Meteo, no API key required)
   * -------------------------------------------------- */

  $api_url = add_query_arg([
    'latitude'  => $latitude,
    'longitude' => $longitude,
    'current'   => 'weather_code,wind_speed_10m,temperature_2m,is_day',
    'timezone'  => 'auto',
  ], 'https://api.open-meteo.com/v1/forecast');

  $response = wp_remote_get($api_url, [
    'timeout' => 8,
    'headers' => [ 'Accept' => 'application/json' ],
  ]);

  // Hard fallback if the API request fails
  if (is_wp_error($response) || wp_remote_retrieve_response_code($response) !== 200) {
    return moonlit_return_fallback($cache_key, $cache_ttl, 'api_unreachable');
  }

  $body = json_decode(wp_remote_retrieve_body($response), true);

  if (!isset($body['current'])) {
    return moonlit_return_fallback($cache_key, $cache_ttl, 'invalid_payload');
  }

  /* --------------------------------------------------
   * Extract + translate signal
   * -------------------------------------------------- */

  $weather_code = (int) ($body['current']['weather_code'] ?? 0);
  $wind_speed   = (float) ($body['current']['wind_speed_10m'] ?? 0);
  $is_day       = (int) ($body['current']['is_day'] ?? 0);
  $temp_c = isset($body['current']['temperature_2m']) ? (float) $body['current']['temperature_2m'] : null;

  $state = moonlit_translate_signal($weather_code, $wind_speed, $is_day);

  /* --------------------------------------------------
   * Maintain a short rolling signal log
   * -------------------------------------------------- */

  $log = get_option('moonlit_signal_log', []);
  if (!is_array($log)) {
    $log = [];
  }

  $now_iso = gmdate('c');
  $now_hm  = gmdate('H:i');

  // Only log if state changes or enough time has passed
  $should_log = true;
  if (!empty($log[0]) && !empty($log[0]['s']) && !empty($log[0]['at'])) {
    $last_state = $log[0]['s'];
    $last_time  = strtotime($log[0]['at']);
    $should_log = ($last_state !== $state) || (time() - $last_time > 55 * MINUTE_IN_SECONDS);
  }

  if ($should_log) {
    array_unshift($log, [
      't'  => $now_hm,
      's'  => $state,
      'at' => $now_iso,
    ]);
    update_option('moonlit_signal_log', array_slice($log, 0, 12), false);
  }

  /* --------------------------------------------------
   * Build response payload
   * -------------------------------------------------- */

  $payload = [
    'state'     => $state,
    'conditions' => moonlit_signal_conditions_label($weather_code, $wind_speed),
    'temperature' => [
      'c' => $temp_c,
      'f' => ($temp_c !== null) ? round(($temp_c * 9/5) + 32, 1) : null,
    ],
    'raw' => [
      'weatherCode' => $weather_code,
      'windKmh'     => $wind_speed,
      'isDay'       => $is_day,
      'tempC'       => $temp_c,
    ],
    'updatedAt'=> $now_iso,
    'source'   => 'external_signals',
    'cache'    => [
      'key' => $cache_key,
      'ttl' => $cache_ttl,
    ],
    'log'      => array_map(function ($row) {
      return [
        't' => $row['t'] ?? '',
        's' => $row['s'] ?? '',
      ];
    }, $log),
  ];


  set_transient($cache_key, $payload, $cache_ttl);
  return rest_ensure_response($payload);
}

/**
 * Translate raw weather conditions into an abstract Signal state.
 *
 * This is intentionally opinionated and non-literal.
 *
 * @param int   $code     Weather condition code
 * @param float $wind     Wind speed (km/h)
 * @param int   $is_day   Day/night flag
 * @return string         Signal state
 */
 /**
 * Translate raw weather conditions into an abstract Signal state.
 *
 * @param int   $code     Weather condition code
 * @param float $wind     Wind speed (km/h)
 * @param int   $is_day   Day/night flag
 * @return string
 */
function moonlit_translate_signal(int $code, float $wind, int $is_day): string {

  $is_clear   = ($code === 0);
  $is_cloud   = ($code >= 1 && $code <= 3);
  $is_fog     = ($code >= 45 && $code <= 48);
  $is_rain    = ($code >= 51 && $code <= 67) || ($code >= 80 && $code <= 82);
  $is_snow    = ($code >= 71 && $code <= 77);
  $is_storm  = ($code >= 95);
  $is_windy  = ($wind >= 28);
  $is_calm   = ($wind < 10);
  $is_night  = ($is_day === 0);

  // Storms and extreme energy
  if ($is_storm) return 'CHARGED';

  // Wind-dominant states
  if ($is_windy && !$is_rain) return 'STATIC';

  // Snow has its own mood
  if ($is_snow) return $is_night ? 'DORMANT' : 'FROSTED';

  // Rain + fog reduce visibility
  if ($is_rain || $is_fog) return 'VEILED';

  // Heavy clouds
  if ($is_cloud && !$is_calm) return 'OVERCAST';

  // Clear conditions
  if ($is_clear) return $is_night ? 'DORMANT' : 'RADIANT';

  // Default transitional state
  return 'DRIFTING';
}
/**
 * Generate a subtle, human-readable condition label.
 * This hints at weather without being literal.
 */
function moonlit_signal_conditions_label(int $code, float $wind): string {

  if ($code >= 95) return 'Atmospheric disturbance detected';
  if ($code >= 71) return 'Cold particulate presence';
  if ($code >= 51 && $code <= 67) return 'Precipitation active';
  if ($code >= 80) return 'Intermittent precipitation';
  if ($code >= 45) return 'Low-visibility conditions';
  if ($code >= 1 && $code <= 3) return 'Dense cloud cover';
  if ($wind >= 28) return 'High wind activity';

  return 'Clear external conditions';
}

/**
 * Return a safe fallback payload when external data is unavailable.
 *
 * @param string $cache_key
 * @param int    $cache_ttl
 * @param string $reason
 * @return WP_REST_Response
 */
function moonlit_return_fallback(string $cache_key, int $cache_ttl, string $reason) {

  $payload = [
    'state'     => 'VEILED',
    'updatedAt'=> gmdate('c'),
    'source'   => 'external_signals',
    'log'      => [],
    'fallback' => true,
  ];

  set_transient($cache_key, $payload, $cache_ttl);
  return rest_ensure_response($payload);
}
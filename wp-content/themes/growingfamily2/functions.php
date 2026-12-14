<?php
/**
 * Twenty Twenty functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

add_filter( 'wpseo_og_locale', 'cambiar_og_locale_yoast' );
function cambiar_og_locale_yoast( $locale ) {
    return 'es_CO';
}

function get_first_category_single() {
    $categories = get_the_category();
    if ( ! empty( $categories ) ) {
        return esc_html( $categories[0]->name );
    }
    return '';
}
add_shortcode('first_category', 'get_first_category_single');

function ver_archivos_cargados(){
    global $wp_styles;
    global $wp_scripts;
    echo 'STYLES:';
    echo '<pre>';
    var_dump($wp_styles->queue);
    echo '</pre>';
    echo 'SCRIPTS:';
    echo '<pre>';
    var_dump($wp_scripts->queue);
    echo '</pre>';
}
//add_action("wp_footer", "ver_archivos_cargados");

function remove_every_style_webheroe(){
    wp_dequeue_style("wp-block-library");
    wp_deregister_style("wp-block-library");
    wp_dequeue_style("all");
    wp_deregister_style("all");
    wp_dequeue_style("popup-maker-site");
    wp_deregister_style("popup-maker-site");
}
add_action("wp_print_styles", "remove_every_style_webheroe");

/*
 * No cargar CSS/JS de plugins en las páginas que no los usan (las páginas usan plantillas propias
 * con el contenido escrito en el tema). Los artículos del blog y archivos no se tocan.
 */
function gwf_page_uses_ulike() {
	// Plantillas de página que imprimen el botón de WP ULike
	return is_page_template( array( 'templates/template-ancho-completo.php', 'templates/template-cientifico.php', 'templates/template-tipo-carta.php' ) );
}

/**
 * Aviso de cookies (Complianz) en español de España. La traducción es_CO de Complianz (el idioma del sitio) está incompleta,
 * trata de «usted» y tiene erratas; la es_ES está completa y de tú. Siempre que el sitio esté en es_CO se carga la es_ES
 * (instalada con `wp language plugin install complianz-gdpr es_ES`), exista o no la es_CO.
 */
function gwf_complianz_es_file( $file, $domain ) {
	if ( 'complianz-gdpr' !== $domain || ! is_string( $file ) || false === strpos( $file, 'complianz-gdpr-es_CO' ) ) {
		return $file;
	}
	$es = str_replace( 'complianz-gdpr-es_CO', 'complianz-gdpr-es_ES', $file );
	return file_exists( $es ) ? $es : $file;
}
add_filter( 'load_translation_file', 'gwf_complianz_es_file', 10, 2 ); // WordPress 6.5+ (.l10n.php y .mo).
add_filter( 'load_textdomain_mofile', 'gwf_complianz_es_file', 10, 2 );

/** Si no hay es_CO, el textdomain no se cargaría solo: se carga la es_ES. */
function gwf_complianz_es_fallback() {
	if ( 'es_CO' !== determine_locale() ) {
		return;
	}
	$base = WP_LANG_DIR . '/plugins/complianz-gdpr-';
	if ( ! file_exists( $base . 'es_CO.mo' ) && file_exists( $base . 'es_ES.mo' ) ) {
		load_textdomain( 'complianz-gdpr', $base . 'es_ES.mo', 'es_CO' );
	}
}
add_action( 'init', 'gwf_complianz_es_fallback', 1 );

/**
 * Lista de espera (formulario 673 de Mailchimp for WP), revisión legal de 2026-12-09: dos casillas sin marcar.
 * «_gwf_privacidad» (obligatoria) acepta la Política de privacidad; «_gwf_novedades» (opcional) autoriza correos de novedades:
 * quien la marca llega a Mailchimp con la etiqueta «acepta-novedades» (solo a esa etiqueta se envían boletines).
 * Los campos con «_» delante no se mandan a Mailchimp como campos de la audiencia.
 */
function gwf_waitlist_privacy_required( $errors, $form ) {
	if ( 673 === (int) $form->ID && empty( $form->raw_data['_gwf_privacidad'] ) ) {
		$errors[] = 'required_field_missing';
	}
	return $errors;
}
add_filter( 'mc4wp_form_errors', 'gwf_waitlist_privacy_required', 10, 2 );

function gwf_waitlist_newsletter_tag( $subscriber ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- formulario público de Mailchimp for WP (lleva su propia protección).
	if ( ! empty( $_POST['_gwf_novedades'] ) && isset( $_POST['_mc4wp_form_id'] ) && 673 === (int) $_POST['_mc4wp_form_id'] ) {
		$subscriber->tags[] = 'acepta-novedades';
	}
	return $subscriber;
}
add_filter( 'mc4wp_form_subscriber_data', 'gwf_waitlist_newsletter_tag' );

/**
 * Formulario de contacto (Contact Form 7) contra spam, 2026-12-14: campo trampa (honeypot) propio, sin plugin.
 * El campo «gwf_web» está oculto a la vista y a los lectores de pantalla; un humano no lo rellena, un robot suele rellenarlo.
 * Si llega con valor, CF7 trata el envío como spam (no se envía el correo). Se suma a Cloudflare Turnstile (módulo de CF7).
 */
function gwf_cf7_honeypot_field( $content ) {
	$field = '<span class="gwf-hp" aria-hidden="true"><label>Deja este campo vacío <input type="text" name="gwf_web" value="" tabindex="-1" autocomplete="off"></label></span>';
	return $content . $field;
}
add_filter( 'wpcf7_form_elements', 'gwf_cf7_honeypot_field', 20 );

function gwf_cf7_honeypot_check( $spam, $submission ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- CF7 ya valida el envío.
	if ( ! $spam && ! empty( $_POST['gwf_web'] ) ) {
		$submission->add_spam_log( array( 'agent' => 'gwf-honeypot', 'reason' => 'Campo trampa rellenado.' ) );
		return true;
	}
	return $spam;
}
add_filter( 'wpcf7_spam', 'gwf_cf7_honeypot_check', 8, 2 );

/** «Configurar cookies» (pie y política de cookies): vuelve a abrir el aviso de Complianz; sin Complianz, lleva a la política. */
function gwf_cookie_settings_link_script() {
	?>
	<script>
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('.gwf-cookie-settings');
		if (!a || typeof window.cmplz_set_banner_status !== 'function') return;
		e.preventDefault();
		window.cmplz_set_banner_status('show');
	});
	</script>
	<?php
}
add_action( 'wp_footer', 'gwf_cookie_settings_link_script', 99 );

/** Página «Política de cookies» (la genera Complianz): sin el índice de Easy TOC y con la finalidad de las cookies en español. */
function gwf_is_cookie_policy() {
	return is_page( 'politica-de-cookies' );
}
function gwf_no_toc_on_cookie_policy( $apply ) {
	return gwf_is_cookie_policy() ? false : $apply;
}
add_filter( 'ez_toc_maybe_apply_the_content_filter', 'gwf_no_toc_on_cookie_policy' ); // Nombre antiguo.
add_filter( 'eztoc_maybe_apply_the_content_filter', 'gwf_no_toc_on_cookie_policy' ); // El que manda desde Easy TOC 2.x.
add_filter(
	'the_content',
	function ( $content ) {
		if ( ! gwf_is_cookie_policy() ) {
			return $content;
		}
		// Complianz guarda la finalidad en inglés y solo la traduce con WPML o Polylang.
		return str_replace(
			array( 'Statistics and optimization', '<p>Statistics</p>', '>Statistics<', '>Functional<', '>Marketing<', '>Preferences<' ),
			array( 'estadísticas y optimización', '<p>Estadísticas</p>', '>Estadísticas<', '>Funcionales<', '>Marketing<', '>Preferencias<' ),
			$content
		);
	},
	99
);

function gwf_trim_plugin_assets() {
	if ( is_admin() ) {
		return;
	}

	// Páginas y guías (plugin gwf-guias): ninguna usa índice de Easy TOC, AddToAny ni formularios fuera de Contacto
	$gwf_listing = ( function_exists( 'gwf_guias_listing_type' ) && gwf_guias_listing_type() ) || ( function_exists( 'gwf_act_is_listing' ) && gwf_act_is_listing() ) || ( function_exists( 'gwf_cue_is_listing' ) && gwf_cue_is_listing() );
	if ( is_page() || is_singular( array( 'guia', 'desarrollo', 'actividad', 'cuento' ) ) || $gwf_listing || is_search() ) {
		// WP ULike (+ Pro): solo lo usan las plantillas de artículo, el «me gusta» de cada guía y las tarjetas de los listados
		if ( is_page() && ! gwf_page_uses_ulike() ) {
			foreach ( array( 'wp-ulike', 'wp-ulike-custom', 'wp-ulike-pro' ) as $handle ) {
				wp_dequeue_style( $handle );
			}
			wp_dequeue_script( 'wp-ulike-pro' );
			wp_dequeue_script( 'wp_ulike' );
		}

		// Easy Table of Contents: ninguna página muestra el índice
		wp_dequeue_style( 'ez-toc' );
		wp_dequeue_style( 'eztoc' );
		foreach ( array( 'eztoc-scroll-scriptjs', 'eztoc-js-cookie', 'eztoc-jquery-sticky-kit', 'eztoc-js' ) as $handle ) {
			wp_dequeue_script( $handle );
		}

		// AddToAny: la barra flotante está oculta en todas las páginas por CSS personalizado (.page .a2a_kit).
		// Guías y cuentos sí lo cargan: llevan «Compártelo» junto al «me gusta» (gwf_g_like( true )).
		if ( ! is_singular( array( 'guia', 'cuento' ) ) ) {
			wp_dequeue_style( 'addtoany' );
			wp_dequeue_script( 'addtoany-core' );
			wp_dequeue_script( 'addtoany-jquery' );
		}

		// Contact Form 7: el único formulario está en Contacto y soporte
		if ( ! is_page( 'contacto-y-soporte' ) ) {
			wp_dequeue_style( 'contact-form-7' );
			wp_dequeue_script( 'contact-form-7' );
			wp_dequeue_script( 'swv' );
		}
	}

	// Cloudflare Turnstile (Contact Form 7 lo encola en todas las páginas): solo donde está el formulario.
	if ( ! is_page( 'contacto-y-soporte' ) ) {
		wp_dequeue_script( 'cloudflare-turnstile' );
	}

	// Ajax Search Lite: el sitio no muestra ningún buscador en el frontend
	wp_dequeue_style( 'wpdreams-asl-basic' );
	wp_dequeue_style( 'wpdreams-asl-instance' );
	wp_dequeue_script( 'wd-asl-ajaxsearchlite' );

	// Me gusta en comentarios (Jetpack) y la fuente Open Sans de Google que arrastra: solo con comentarios abiertos
	if ( ! ( is_singular() && comments_open() ) ) {
		wp_dequeue_style( 'jetpack_likes' );
		wp_dequeue_script( 'jetpack_likes_queuehandler' );
	}
	wp_dequeue_style( 'open-sans' ); // Open Sans ya se sirve desde el tema (gwf_self_hosted_fonts)
}
add_action( 'wp_enqueue_scripts', 'gwf_trim_plugin_assets', 100 );

/*
 * TC Custom JavaScript: su único script maneja un menú antiguo (.openmenumovil, .subchild1/2) que ya no existe
 * en ninguna página y necesita jQuery, que ya no se carga en las páginas. No imprimirlo en el frontend
 * (el código sigue guardado en Ajustes del plugin por si se quiere recuperar).
 */
function gwf_disable_legacy_custom_js() {
	remove_action( 'wp_print_footer_scripts', array( 'TCCJ_Core_Frontend', 'print_script_in_footer' ) );
}
add_action( 'init', 'gwf_disable_legacy_custom_js' );

/* Emojis de WordPress: los navegadores actuales ya los muestran sin el script ni el CSS */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
remove_action( 'wp_print_footer_scripts', 'print_emoji_detection_script' );
add_filter( 'emoji_svg_url', '__return_false' );

/* jquery-migrate en el frontend: ningún script del sitio usa APIs antiguas de jQuery */
function gwf_remove_jquery_migrate( $scripts ) {
	if ( ! is_admin() && isset( $scripts->registered['jquery'] ) ) {
		$scripts->registered['jquery']->deps = array_diff( $scripts->registered['jquery']->deps, array( 'jquery-migrate' ) );
	}
}
add_action( 'wp_default_scripts', 'gwf_remove_jquery_migrate' );


// Remove dashicons in frontend for unauthenticated users
add_action( 'wp_enqueue_scripts', 'bs_dequeue_dashicons' );
function bs_dequeue_dashicons() {
    if ( ! is_user_logged_in() ) {
        wp_deregister_style( 'dashicons' );
    }
}

// Acortar the exerpt
function my_excerpt_length($length){ return 30; } 
add_filter('excerpt_length', 'my_excerpt_length');


/**
 * Table of Contents:
 * Theme Support
 * Required Files
 * Register Styles
 * Register Scripts
 * Register Menus
 * Custom Logo
 * WP Body Open
 * Register Sidebars
 * Enqueue Block Editor Assets
 * Enqueue Classic Editor Styles
 * Block Editor Settings
 */

/* Enqueue Styles Correctly */
function add_theme_scripts() {
	//wp_enqueue_style( 'all', get_template_directory_uri() . '/assets/css/all.min.css', array(), '1.1', 'all' );
	// Bootstrap reducido a las clases que usa el sitio (el completo sigue en assets/css/bootstrap.min.css).
	// Va en línea en el <head> (~14 KB, 4 KB comprimido): una petición bloqueante menos. Se mantiene el
	// handle 'bootstrap' y su posición en la cola para no alterar el orden de la cascada.
	wp_register_style( 'bootstrap', false, array(), null );
	wp_enqueue_style( 'bootstrap' );
	wp_add_inline_style( 'bootstrap', file_get_contents( get_template_directory() . '/assets/css/bootstrap-gwf.min.css' ) );
}
add_action( 'wp_enqueue_scripts', 'add_theme_scripts' );

/*
 * Fuentes alojadas en el propio servidor (antes: 3 peticiones a Google Fonts + Playfair Display sin usar).
 * Open Sans y su cursiva son variables, recortadas con fontTools al rango 400–700 y a los caracteres
 * latinos que usa el español (á, ñ, ¿, ¡, €, comillas y guiones tipográficos). Cal Sans solo existe en 400.
 * La cursiva aparece en el hero de la portada: allí también se precarga.
 */
function gwf_self_hosted_fonts() {
	$dir   = get_template_directory_uri() . '/assets/fonts/';
	$path  = get_template_directory() . '/assets/fonts/';
	$range = 'U+0020-007E, U+00A0-00FF, U+0131, U+0152-0153, U+02C6, U+02DA, U+02DC, U+2010-2027, U+2030, U+2039-203A, U+20AC, U+2122, U+2212';
	$url   = function ( $file ) use ( $dir, $path ) {
		return esc_url( $dir . $file . '?ver=' . filemtime( $path . $file ) );
	};
	$preload = array( 'open-sans-latin.woff2', 'cal-sans-latin.woff2' );
	if ( is_front_page() ) {
		$preload[] = 'open-sans-italic-latin.woff2';
	}
	foreach ( $preload as $file ) {
		echo '<link rel="preload" href="' . $url( $file ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	?>
<style id="gwf-fonts">
@font-face{font-family:'Open Sans';font-style:normal;font-weight:400 700;font-display:swap;src:url(<?php echo $url( 'open-sans-latin.woff2' ); ?>) format('woff2');unicode-range:<?php echo $range; ?>}
@font-face{font-family:'Open Sans';font-style:italic;font-weight:400 700;font-display:swap;src:url(<?php echo $url( 'open-sans-italic-latin.woff2' ); ?>) format('woff2');unicode-range:<?php echo $range; ?>}
@font-face{font-family:'Cal Sans';font-style:normal;font-weight:400;font-display:swap;src:url(<?php echo $url( 'cal-sans-latin.woff2' ); ?>) format('woff2');unicode-range:<?php echo $range; ?>}
</style>
	<?php
}
add_action( 'wp_head', 'gwf_self_hosted_fonts', 2 );

/* JS interactivo del tema (menú móvil, animaciones, pasos, slider, FAQ, scroll). Antes en línea en footer.php */
function gwf_enqueue_main_script() {
	$path = get_template_directory() . '/assets/js/gwf-main.js';
	wp_enqueue_script(
		'gwf-main',
		get_template_directory_uri() . '/assets/js/gwf-main.js',
		array(),
		file_exists( $path ) ? (string) filemtime( $path ) : '1.0',
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'gwf_enqueue_main_script' );

/* Guías (plugin gwf-guias): CSS y JS propios, solo en sus plantillas */
function gwf_enqueue_guias_assets() {
	// Listados de guías y del blog (index.php: /blog/, temas, etiquetas y búsqueda) comparten cabecera, filtros y tarjetas
	$is_listing = ( function_exists( 'gwf_guias_listing_type' ) && gwf_guias_listing_type() ) || ( function_exists( 'gwf_act_is_listing' ) && gwf_act_is_listing() ) || ( function_exists( 'gwf_cue_is_listing' ) && gwf_cue_is_listing() ) || is_home() || is_category() || is_tag() || is_search();
	$is_person  = ( function_exists( 'gwf_guias_current_person' ) && gwf_guias_current_person() ) || is_page_template( array( 'templates/template-comite.php', 'templates/template-videos.php' ) ); // Ficha /equipo/<persona>/, comité y vídeos
	if ( ! is_singular( array( 'guia', 'desarrollo', 'actividad', 'post', 'cuento' ) ) && ! $is_listing && ! $is_person ) {
		return;
	}
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'gwf-guias', $uri . '/assets/css/gwf-guias.css', array( 'twentytwenty-style' ), (string) filemtime( $dir . '/assets/css/gwf-guias.css' ) );
	if ( $is_listing || $is_person ) {
		return; // Los listados y las fichas no necesitan el JS (índice, barra fija, vídeo).
	}
	wp_enqueue_script( 'gwf-guias', $uri . '/assets/js/gwf-guias.js', array(), (string) filemtime( $dir . '/assets/js/gwf-guias.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	if ( is_singular( 'cuento' ) ) { // Selector Ana/Max y, en las etapas siguientes, el modo lectura (plugin gwf-cuentos).
		wp_enqueue_script( 'gwf-cuentos', $uri . '/assets/js/gwf-cuentos.js', array(), (string) filemtime( $dir . '/assets/js/gwf-cuentos.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}
add_action( 'wp_enqueue_scripts', 'gwf_enqueue_guias_assets' );

/* La imagen del hero de la portada es un fondo CSS (el LCP): precargarla para que se descubra antes */
function gwf_preload_hero_image() {
	if ( is_front_page() ) {
		echo '<link rel="preload" as="image" href="https://growing.family/wp-content/uploads/2026/09/hero-6-opt.webp" type="image/webp" fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'gwf_preload_hero_image', 1 );

/* Disable Jetpack CSS */
add_filter( 'jetpack_sharing_counts', '__return_false', 99 );
add_filter( 'jetpack_implode_frontend_css', '__return_false', 99 );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_theme_support() {

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Custom background color.
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'f5efe0',
		)
	);

	// Set content-width.
	global $content_width;
	if ( ! isset( $content_width ) ) {
		$content_width = 580;
	}

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// Set post thumbnail size.
	set_post_thumbnail_size( 1200, 9999 );

	// Add custom image size used in Cover Template.
	add_image_size( 'twentytwenty-fullscreen', 1980, 9999 );

	// Custom logo.
	$logo_width  = 120;
	$logo_height = 90;

	// If the retina setting is active, double the recommended width and height.
	if ( get_theme_mod( 'retina_logo', false ) ) {
		$logo_width  = floor( $logo_width * 2 );
		$logo_height = floor( $logo_height * 2 );
	}

	add_theme_support(
		'custom-logo',
		array(
			'height'      => $logo_height,
			'width'       => $logo_width,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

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
			'script',
			'style',
			'navigation-widgets',
		)
	);

	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on Twenty Twenty, use a find and replace
	 * to change 'twentytwenty' to the name of your theme in all the template files.
	 */
	load_theme_textdomain( 'twentytwenty' );

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );

	// Add support for responsive embeds.
	add_theme_support( 'responsive-embeds' );

	/*
	 * Adds starter content to highlight the theme on fresh sites.
	 * This is done conditionally to avoid loading the starter content on every
	 * page load, as it is a one-off operation only needed once in the customizer.
	 */
	if ( is_customize_preview() ) {
		require get_template_directory() . '/inc/starter-content.php';
		add_theme_support( 'starter-content', twentytwenty_get_starter_content() );
	}

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * Adds `async` and `defer` support for scripts registered or enqueued
	 * by the theme.
	 */
	$loader = new TwentyTwenty_Script_Loader();
	add_filter( 'script_loader_tag', array( $loader, 'filter_script_loader_tag' ), 10, 2 );

}

add_action( 'after_setup_theme', 'twentytwenty_theme_support' );

/**
 * REQUIRED FILES
 * Include required files.
 */
require get_template_directory() . '/inc/template-tags.php';

// Handle SVG icons.
require get_template_directory() . '/classes/class-twentytwenty-svg-icons.php';
require get_template_directory() . '/inc/svg-icons.php';

// Handle Customizer settings.
require get_template_directory() . '/classes/class-twentytwenty-customize.php';

// Require Separator Control class.
require get_template_directory() . '/classes/class-twentytwenty-separator-control.php';

// Custom comment walker.
require get_template_directory() . '/classes/class-twentytwenty-walker-comment.php';

// Custom page walker.
require get_template_directory() . '/classes/class-twentytwenty-walker-page.php';

// Custom script loader class.
require get_template_directory() . '/classes/class-twentytwenty-script-loader.php';

// Non-latin language handling.
require get_template_directory() . '/classes/class-twentytwenty-non-latin-languages.php';

// Custom CSS.
require get_template_directory() . '/inc/custom-css.php';

// Block Patterns.
require get_template_directory() . '/inc/block-patterns.php';

// Blog (capa 5): autoría, puente, índice e imágenes WebP de las entradas.
require get_template_directory() . '/inc/gwf-blog.php';

// Guías (plugin gwf-guias): piezas de presentación compartidas por sus plantillas.
require get_template_directory() . '/inc/gwf-guias-view.php';

/* Textos editables de las páginas hechas con plantilla PHP (portada, El método, Acerca de…) */
require get_template_directory() . '/inc/gwf-page-texts.php';

/* Búsqueda del sitio (search.php) */
require get_template_directory() . '/inc/gwf-search.php';

/**
 * Avisos del escritorio que se ocultan (WP ULike con la licencia Pro caducada).
 */
if ( is_admin() ) {
	require get_template_directory() . '/inc/gwf-admin-avisos.php';
}

/**
 * Register and Enqueue Styles.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_register_styles() {

	$theme_version = wp_get_theme()->get( 'Version' );

	// La versión cambia con cada edición de style.css para que navegadores y Cloudflare no sirvan una copia vieja
	wp_enqueue_style( 'twentytwenty-style', get_stylesheet_uri(), array(), (string) filemtime( get_stylesheet_directory() . '/style.css' ) );
	wp_style_add_data( 'twentytwenty-style', 'rtl', 'replace' );

	// Add output of Customizer settings as inline style.
	wp_add_inline_style( 'twentytwenty-style', twentytwenty_get_customizer_css( 'front-end' ) );

	// Add print CSS.
	wp_enqueue_style( 'twentytwenty-print-style', get_template_directory_uri() . '/print.css', null, $theme_version, 'print' );

}

add_action( 'wp_enqueue_scripts', 'twentytwenty_register_styles' );

/**
 * Register and Enqueue Scripts.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_register_scripts() {

	$theme_version = wp_get_theme()->get( 'Version' );

	if ( ( ! is_admin() ) && is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	wp_enqueue_script( 'twentytwenty-js', get_template_directory_uri() . '/assets/js/index.js', array(), $theme_version, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	// Antes: en el <head> con async. Ahora al final con defer: no compite con el renderizado.

}

add_action( 'wp_enqueue_scripts', 'twentytwenty_register_scripts' );

/**
 * Fix skip link focus in IE11.
 *
 * This does not enqueue the script because it is tiny and because it is only for IE11,
 * thus it does not warrant having an entire dedicated blocking script being loaded.
 *
 * @since Twenty Twenty 1.0
 *
 * @link https://git.io/vWdr2
 */
function twentytwenty_skip_link_focus_fix() {
	// The following is minified via `terser --compress --mangle -- assets/js/skip-link-focus-fix.js`.
	?>
	<script>
	/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())},!1);
	</script>
	<?php
}
add_action( 'wp_print_footer_scripts', 'twentytwenty_skip_link_focus_fix' );

/**
 * Enqueue non-latin language styles.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_non_latin_languages() {
	$custom_css = TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'front-end' );

	if ( $custom_css ) {
		wp_add_inline_style( 'twentytwenty-style', $custom_css );
	}
}

add_action( 'wp_enqueue_scripts', 'twentytwenty_non_latin_languages' );

/**
 * Register navigation menus uses wp_nav_menu in five places.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_menus() {

	$locations = array(
		'primary'  => __( 'Desktop Horizontal Menu', 'twentytwenty' ),
		'expanded' => __( 'Desktop Expanded Menu', 'twentytwenty' ),
		'mobile'   => __( 'Mobile Menu', 'twentytwenty' ),
		'footer'   => __( 'Footer Menu', 'twentytwenty' ),
		'social'   => __( 'Social Menu', 'twentytwenty' ),
	);

	register_nav_menus( $locations );
}

add_action( 'init', 'twentytwenty_menus' );

/**
 * Get the information about the logo.
 *
 * @since Twenty Twenty 1.0
 *
 * @param string $html The HTML output from get_custom_logo (core function).
 * @return string
 */
function twentytwenty_get_custom_logo( $html ) {

	$logo_id = get_theme_mod( 'custom_logo' );

	if ( ! $logo_id ) {
		return $html;
	}

	$logo = wp_get_attachment_image_src( $logo_id, 'full' );

	if ( $logo ) {
		// For clarity.
		$logo_width  = esc_attr( $logo[1] );
		$logo_height = esc_attr( $logo[2] );

		// If the retina logo setting is active, reduce the width/height by half.
		if ( get_theme_mod( 'retina_logo', false ) ) {
			$logo_width  = floor( $logo_width / 2 );
			$logo_height = floor( $logo_height / 2 );

			$search = array(
				'/width=\"\d+\"/iU',
				'/height=\"\d+\"/iU',
			);

			$replace = array(
				"width=\"{$logo_width}\"",
				"height=\"{$logo_height}\"",
			);

			// Add a style attribute with the height, or append the height to the style attribute if the style attribute already exists.
			if ( strpos( $html, ' style=' ) === false ) {
				$search[]  = '/(src=)/';
				$replace[] = "style=\"height: {$logo_height}px;\" src=";
			} else {
				$search[]  = '/(style="[^"]*)/';
				$replace[] = "$1 height: {$logo_height}px;";
			}

			$html = preg_replace( $search, $replace, $html );

		}
	}

	return $html;

}

add_filter( 'get_custom_logo', 'twentytwenty_get_custom_logo' );

if ( ! function_exists( 'wp_body_open' ) ) {

	/**
	 * Shim for wp_body_open, ensuring backward compatibility with versions of WordPress older than 5.2.
	 *
	 * @since Twenty Twenty 1.0
	 */
	function wp_body_open() {
		/** This action is documented in wp-includes/general-template.php */
		do_action( 'wp_body_open' );
	}
}

/**
 * Include a skip to content link at the top of the page so that users can bypass the menu.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_skip_link() {
	echo '<a class="skip-link screen-reader-text" href="#site-content">' . __( 'Skip to the content', 'twentytwenty' ) . '</a>';
}

add_action( 'wp_body_open', 'twentytwenty_skip_link', 5 );

/**
 * Register widget areas.
 *
 * @since Twenty Twenty 1.0
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function twentytwenty_sidebar_registration() {

	// Arguments used in all register_sidebar() calls.
	$shared_args = array(
		'before_title'  => '<h2 class="widget-title subheading heading-size-3">',
		'after_title'   => '</h2>',
		'before_widget' => '<div class="widget %2$s"><div class="widget-content">',
		'after_widget'  => '</div></div>',
	);

	// Footer #1.
	register_sidebar(
		array_merge(
			$shared_args,
			array(
				'name'        => __( 'Footer #1', 'twentytwenty' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Widgets in this area will be displayed in the first column in the footer.', 'twentytwenty' ),
			)
		)
	);

	// Footer #2.
	register_sidebar(
		array_merge(
			$shared_args,
			array(
				'name'        => __( 'Footer #2', 'twentytwenty' ),
				'id'          => 'sidebar-2',
				'description' => __( 'Widgets in this area will be displayed in the second column in the footer.', 'twentytwenty' ),
			)
		)
	);

}

add_action( 'widgets_init', 'twentytwenty_sidebar_registration' );

/**
 * Enqueue supplemental block editor styles.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_block_editor_styles() {

	// Enqueue the editor styles.
	wp_enqueue_style( 'twentytwenty-block-editor-styles', get_theme_file_uri( '/assets/css/editor-style-block.css' ), array(), wp_get_theme()->get( 'Version' ), 'all' );
	wp_style_add_data( 'twentytwenty-block-editor-styles', 'rtl', 'replace' );

	// Add inline style from the Customizer.
	wp_add_inline_style( 'twentytwenty-block-editor-styles', twentytwenty_get_customizer_css( 'block-editor' ) );

	// Add inline style for non-latin fonts.
	wp_add_inline_style( 'twentytwenty-block-editor-styles', TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'block-editor' ) );

	// Enqueue the editor script.
	wp_enqueue_script( 'twentytwenty-block-editor-script', get_theme_file_uri( '/assets/js/editor-script-block.js' ), array( 'wp-blocks', 'wp-dom' ), wp_get_theme()->get( 'Version' ), true );
}

add_action( 'enqueue_block_editor_assets', 'twentytwenty_block_editor_styles', 1, 1 );

/**
 * Enqueue classic editor styles.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_classic_editor_styles() {

	$classic_editor_styles = array(
		'/assets/css/editor-style-classic.css',
	);

	add_editor_style( $classic_editor_styles );

}

add_action( 'init', 'twentytwenty_classic_editor_styles' );

/**
 * Output Customizer settings in the classic editor.
 * Adds styles to the head of the TinyMCE iframe. Kudos to @Otto42 for the original solution.
 *
 * @since Twenty Twenty 1.0
 *
 * @param array $mce_init TinyMCE styles.
 * @return array TinyMCE styles.
 */
function twentytwenty_add_classic_editor_customizer_styles( $mce_init ) {

	$styles = twentytwenty_get_customizer_css( 'classic-editor' );

	if ( ! isset( $mce_init['content_style'] ) ) {
		$mce_init['content_style'] = $styles . ' ';
	} else {
		$mce_init['content_style'] .= ' ' . $styles . ' ';
	}

	return $mce_init;

}

add_filter( 'tiny_mce_before_init', 'twentytwenty_add_classic_editor_customizer_styles' );

/**
 * Output non-latin font styles in the classic editor.
 * Adds styles to the head of the TinyMCE iframe. Kudos to @Otto42 for the original solution.
 *
 * @param array $mce_init TinyMCE styles.
 * @return array TinyMCE styles.
 */
function twentytwenty_add_classic_editor_non_latin_styles( $mce_init ) {

	$styles = TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'classic-editor' );

	// Return if there are no styles to add.
	if ( ! $styles ) {
		return $mce_init;
	}

	if ( ! isset( $mce_init['content_style'] ) ) {
		$mce_init['content_style'] = $styles . ' ';
	} else {
		$mce_init['content_style'] .= ' ' . $styles . ' ';
	}

	return $mce_init;

}

add_filter( 'tiny_mce_before_init', 'twentytwenty_add_classic_editor_non_latin_styles' );

/**
 * Block Editor Settings.
 * Add custom colors and font sizes to the block editor.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_block_editor_settings() {

	// Block Editor Palette.
	$editor_color_palette = array(
		array(
			'name'  => __( 'Accent Color', 'twentytwenty' ),
			'slug'  => 'accent',
			'color' => twentytwenty_get_color_for_area( 'content', 'accent' ),
		),
		array(
			'name'  => _x( 'Primary', 'color', 'twentytwenty' ),
			'slug'  => 'primary',
			'color' => twentytwenty_get_color_for_area( 'content', 'text' ),
		),
		array(
			'name'  => _x( 'Secondary', 'color', 'twentytwenty' ),
			'slug'  => 'secondary',
			'color' => twentytwenty_get_color_for_area( 'content', 'secondary' ),
		),
		array(
			'name'  => __( 'Subtle Background', 'twentytwenty' ),
			'slug'  => 'subtle-background',
			'color' => twentytwenty_get_color_for_area( 'content', 'borders' ),
		),
	);

	// Add the background option.
	$background_color = get_theme_mod( 'background_color' );
	if ( ! $background_color ) {
		$background_color_arr = get_theme_support( 'custom-background' );
		$background_color     = $background_color_arr[0]['default-color'];
	}
	$editor_color_palette[] = array(
		'name'  => __( 'Background Color', 'twentytwenty' ),
		'slug'  => 'background',
		'color' => '#' . $background_color,
	);

	// If we have accent colors, add them to the block editor palette.
	if ( $editor_color_palette ) {
		add_theme_support( 'editor-color-palette', $editor_color_palette );
	}

	// Block Editor Font Sizes.
	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name'      => _x( 'Small', 'Name of the small font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'S', 'Short name of the small font size in the block editor.', 'twentytwenty' ),
				'size'      => 18,
				'slug'      => 'small',
			),
			array(
				'name'      => _x( 'Regular', 'Name of the regular font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'M', 'Short name of the regular font size in the block editor.', 'twentytwenty' ),
				'size'      => 21,
				'slug'      => 'normal',
			),
			array(
				'name'      => _x( 'Large', 'Name of the large font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'L', 'Short name of the large font size in the block editor.', 'twentytwenty' ),
				'size'      => 26.25,
				'slug'      => 'large',
			),
			array(
				'name'      => _x( 'Larger', 'Name of the larger font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'XL', 'Short name of the larger font size in the block editor.', 'twentytwenty' ),
				'size'      => 32,
				'slug'      => 'larger',
			),
		)
	);

	add_theme_support( 'editor-styles' );

	// If we have a dark background color then add support for dark editor style.
	// We can determine if the background color is dark by checking if the text-color is white.
	if ( '#ffffff' === strtolower( twentytwenty_get_color_for_area( 'content', 'text' ) ) ) {
		add_theme_support( 'dark-editor-style' );
	}

}

add_action( 'after_setup_theme', 'twentytwenty_block_editor_settings' );

/**
 * Overwrite default more tag with styling and screen reader markup.
 *
 * @param string $html The default output HTML for the more tag.
 * @return string
 */
function twentytwenty_read_more_tag( $html ) {
	return preg_replace( '/<a(.*)>(.*)<\/a>/iU', sprintf( '<div class="read-more-button-wrap"><a$1><span class="faux-button">$2</span> <span class="screen-reader-text">"%1$s"</span></a></div>', get_the_title( get_the_ID() ) ), $html );
}

add_filter( 'the_content_more_link', 'twentytwenty_read_more_tag' );

/**
 * Enqueues scripts for customizer controls & settings.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_customize_controls_enqueue_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );

	// Add main customizer js file.
	wp_enqueue_script( 'twentytwenty-customize', get_template_directory_uri() . '/assets/js/customize.js', array( 'jquery' ), $theme_version, false );

	// Add script for color calculations.
	wp_enqueue_script( 'twentytwenty-color-calculations', get_template_directory_uri() . '/assets/js/color-calculations.js', array( 'wp-color-picker' ), $theme_version, false );

	// Add script for controls.
	wp_enqueue_script( 'twentytwenty-customize-controls', get_template_directory_uri() . '/assets/js/customize-controls.js', array( 'twentytwenty-color-calculations', 'customize-controls', 'underscore', 'jquery' ), $theme_version, false );
	wp_localize_script( 'twentytwenty-customize-controls', 'twentyTwentyBgColors', twentytwenty_get_customizer_color_vars() );
}

add_action( 'customize_controls_enqueue_scripts', 'twentytwenty_customize_controls_enqueue_scripts' );

/**
 * Enqueue scripts for the customizer preview.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_customize_preview_init() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_script( 'twentytwenty-customize-preview', get_theme_file_uri( '/assets/js/customize-preview.js' ), array( 'customize-preview', 'customize-selective-refresh', 'jquery' ), $theme_version, true );
	wp_localize_script( 'twentytwenty-customize-preview', 'twentyTwentyBgColors', twentytwenty_get_customizer_color_vars() );
	wp_localize_script( 'twentytwenty-customize-preview', 'twentyTwentyPreviewEls', twentytwenty_get_elements_array() );

	wp_add_inline_script(
		'twentytwenty-customize-preview',
		sprintf(
			'wp.customize.selectiveRefresh.partialConstructor[ %1$s ].prototype.attrs = %2$s;',
			wp_json_encode( 'cover_opacity' ),
			wp_json_encode( twentytwenty_customize_opacity_range() )
		)
	);
}

add_action( 'customize_preview_init', 'twentytwenty_customize_preview_init' );

/**
 * Get accessible color for an area.
 *
 * @since Twenty Twenty 1.0
 *
 * @param string $area    The area we want to get the colors for.
 * @param string $context Can be 'text' or 'accent'.
 * @return string Returns a HEX color.
 */
function twentytwenty_get_color_for_area( $area = 'content', $context = 'text' ) {

	// Get the value from the theme-mod.
	$settings = get_theme_mod(
		'accent_accessible_colors',
		array(
			'content'       => array(
				'text'      => '#000000',
				'accent'    => '#cd2653',
				'secondary' => '#6d6d6d',
				'borders'   => '#dcd7ca',
			),
			'header-footer' => array(
				'text'      => '#000000',
				'accent'    => '#cd2653',
				'secondary' => '#6d6d6d',
				'borders'   => '#dcd7ca',
			),
		)
	);

	// If we have a value return it.
	if ( isset( $settings[ $area ] ) && isset( $settings[ $area ][ $context ] ) ) {
		return $settings[ $area ][ $context ];
	}

	// Return false if the option doesn't exist.
	return false;
}

/**
 * Returns an array of variables for the customizer preview.
 *
 * @since Twenty Twenty 1.0
 *
 * @return array
 */
function twentytwenty_get_customizer_color_vars() {
	$colors = array(
		'content'       => array(
			'setting' => 'background_color',
		),
		'header-footer' => array(
			'setting' => 'header_footer_background_color',
		),
	);
	return $colors;
}

/**
 * Get an array of elements.
 *
 * @since Twenty Twenty 1.0
 *
 * @return array
 */
function twentytwenty_get_elements_array() {

	// The array is formatted like this:
	// [key-in-saved-setting][sub-key-in-setting][css-property] = [elements].
	$elements = array(
		'content'       => array(
			'accent'     => array(
				'color'            => array( '.color-accent', '.color-accent-hover:hover', '.color-accent-hover:focus', ':root .has-accent-color', '.has-drop-cap:not(:focus):first-letter', '.wp-block-button.is-style-outline', 'a' ),
				'border-color'     => array( 'blockquote', '.border-color-accent', '.border-color-accent-hover:hover', '.border-color-accent-hover:focus' ),
				'background-color' => array( 'button', '.button', '.faux-button', '.wp-block-button__link', '.wp-block-file .wp-block-file__button', 'input[type="button"]', 'input[type="reset"]', 'input[type="submit"]', '.bg-accent', '.bg-accent-hover:hover', '.bg-accent-hover:focus', ':root .has-accent-background-color', '.comment-reply-link' ),
				'fill'             => array( '.fill-children-accent', '.fill-children-accent *' ),
			),
			'background' => array(
				'color'            => array( ':root .has-background-color', 'button', '.button', '.faux-button', '.wp-block-button__link', '.wp-block-file__button', 'input[type="button"]', 'input[type="reset"]', 'input[type="submit"]', '.wp-block-button', '.comment-reply-link', '.has-background.has-primary-background-color:not(.has-text-color)', '.has-background.has-primary-background-color *:not(.has-text-color)', '.has-background.has-accent-background-color:not(.has-text-color)', '.has-background.has-accent-background-color *:not(.has-text-color)' ),
				'background-color' => array( ':root .has-background-background-color' ),
			),
			'text'       => array(
				'color'            => array( 'body', '.entry-title a', ':root .has-primary-color' ),
				'background-color' => array( ':root .has-primary-background-color' ),
			),
			'secondary'  => array(
				'color'            => array( 'cite', 'figcaption', '.wp-caption-text', '.post-meta', '.entry-content .wp-block-archives li', '.entry-content .wp-block-categories li', '.entry-content .wp-block-latest-posts li', '.wp-block-latest-comments__comment-date', '.wp-block-latest-posts__post-date', '.wp-block-embed figcaption', '.wp-block-image figcaption', '.wp-block-pullquote cite', '.comment-metadata', '.comment-respond .comment-notes', '.comment-respond .logged-in-as', '.pagination .dots', '.entry-content hr:not(.has-background)', 'hr.styled-separator', ':root .has-secondary-color' ),
				'background-color' => array( ':root .has-secondary-background-color' ),
			),
			'borders'    => array(
				'border-color'        => array( 'pre', 'fieldset', 'input', 'textarea', 'table', 'table *', 'hr' ),
				'background-color'    => array( 'caption', 'code', 'code', 'kbd', 'samp', '.wp-block-table.is-style-stripes tbody tr:nth-child(odd)', ':root .has-subtle-background-background-color' ),
				'border-bottom-color' => array( '.wp-block-table.is-style-stripes' ),
				'border-top-color'    => array( '.wp-block-latest-posts.is-grid li' ),
				'color'               => array( ':root .has-subtle-background-color' ),
			),
		),
		'header-footer' => array(
			'accent'     => array(
				'color'            => array( 'body:not(.overlay-header) .primary-menu > li > a', 'body:not(.overlay-header) .primary-menu > li > .icon', '.modal-menu a', '.footer-menu a, .footer-widgets a', '#site-footer .wp-block-button.is-style-outline', '.wp-block-pullquote:before', '.singular:not(.overlay-header) .entry-header a', '.archive-header a', '.header-footer-group .color-accent', '.header-footer-group .color-accent-hover:hover' ),
				'background-color' => array( '.social-icons a', '#site-footer button:not(.toggle)', '#site-footer .button', '#site-footer .faux-button', '#site-footer .wp-block-button__link', '#site-footer .wp-block-file__button', '#site-footer input[type="button"]', '#site-footer input[type="reset"]', '#site-footer input[type="submit"]' ),
			),
			'background' => array(
				'color'            => array( '.social-icons a', 'body:not(.overlay-header) .primary-menu ul', '.header-footer-group button', '.header-footer-group .button', '.header-footer-group .faux-button', '.header-footer-group .wp-block-button:not(.is-style-outline) .wp-block-button__link', '.header-footer-group .wp-block-file__button', '.header-footer-group input[type="button"]', '.header-footer-group input[type="reset"]', '.header-footer-group input[type="submit"]' ),
				'background-color' => array( '#site-header', '.footer-nav-widgets-wrapper', '#site-footer', '.menu-modal', '.menu-modal-inner', '.search-modal-inner', '.archive-header', '.singular .entry-header', '.singular .featured-media:before', '.wp-block-pullquote:before' ),
			),
			'text'       => array(
				'color'               => array( '.header-footer-group', 'body:not(.overlay-header) #site-header .toggle', '.menu-modal .toggle' ),
				'background-color'    => array( 'body:not(.overlay-header) .primary-menu ul' ),
				'border-bottom-color' => array( 'body:not(.overlay-header) .primary-menu > li > ul:after' ),
				'border-left-color'   => array( 'body:not(.overlay-header) .primary-menu ul ul:after' ),
			),
			'secondary'  => array(
				'color' => array( '.site-description', 'body:not(.overlay-header) .toggle-inner .toggle-text', '.widget .post-date', '.widget .rss-date', '.widget_archive li', '.widget_categories li', '.widget cite', '.widget_pages li', '.widget_meta li', '.widget_nav_menu li', '.powered-by-wordpress', '.to-the-top', '.singular .entry-header .post-meta', '.singular:not(.overlay-header) .entry-header .post-meta a' ),
			),
			'borders'    => array(
				'border-color'     => array( '.header-footer-group pre', '.header-footer-group fieldset', '.header-footer-group input', '.header-footer-group textarea', '.header-footer-group table', '.header-footer-group table *', '.footer-nav-widgets-wrapper', '#site-footer', '.menu-modal nav *', '.footer-widgets-outer-wrapper', '.footer-top' ),
				'background-color' => array( '.header-footer-group table caption', 'body:not(.overlay-header) .header-inner .toggle-wrapper::before' ),
			),
		),
	);

	/**
	 * Filters Twenty Twenty theme elements.
	 *
	 * @since Twenty Twenty 1.0
	 *
	 * @param array Array of elements.
	 */
	return apply_filters( 'twentytwenty_get_elements_array', $elements );
}

/* Seguridad: la lista de usuarios de la API REST (/wp-json/wp/v2/users) solo para quien ha iniciado sesión.
   Para el público mostraba los nombres de usuario (útil para adivinar accesos); el editor de bloques la sigue usando. */
function gwf_hide_rest_users( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
}
add_filter( 'rest_endpoints', 'gwf_hide_rest_users' );

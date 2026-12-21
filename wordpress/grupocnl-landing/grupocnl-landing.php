<?php
/**
 * Plugin Name: Grupo CNL – Landing
 * Description: Portada de Grupo CNL armada con bloques propios de Elementor (categoría "Grupo CNL"). Los textos, imágenes y listas se editan desde Elementor; teléfono, WhatsApp, mail y dirección desde Ajustes → Grupo CNL.
 * Version: 2.0.3
 * Author: DYP Consultora
 * Author URI: http://dypconsultora.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CNL_FILE', __FILE__ );
define( 'CNL_VER', '2.0.3' );

/* ---------- Datos generales ---------- */
function cnl_defaults() {
	return array(
		'wa'       => '541130913102',
		'tel_show' => '(+54) 9 11-3091-3102',
		'tel_link' => '+5491130913102',
		'mail'     => 'ventas@grupocnl.com.ar',
		'address'  => 'Rafael Amato 1331, El Palomar',
	);
}
function cnl_opt( $key ) {
	$o = get_option( 'cnl_landing_data', array() );
	$d = cnl_defaults();
	if ( is_array( $o ) && isset( $o[ $key ] ) && '' !== $o[ $key ] ) {
		return $o[ $key ];
	}
	return isset( $d[ $key ] ) ? $d[ $key ] : '';
}
function cnl_asset( $path ) {
	return plugins_url( 'site/assets/' . $path, CNL_FILE );
}
function cnl_wa( $msg ) {
	return 'https://api.whatsapp.com/send?phone=' . rawurlencode( cnl_opt( 'wa' ) ) . '&text=' . rawurlencode( $msg );
}
/* Texto con *palabras* en naranja */
function cnl_em( $text ) {
	return preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', esc_html( $text ) );
}
function cnl_icon( $id ) {
	return '<svg class="i"><use href="#i-' . esc_attr( $id ) . '"/></svg>';
}
function cnl_page_id() {
	return (int) get_option( 'cnl_landing_page_id', 0 );
}
function cnl_is_landing() {
	$id = cnl_page_id();
	return $id && is_page( $id );
}
function cnl_is_editor_preview() {
	return class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode();
}

/* ---------- Bloques de Elementor ---------- */
add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category( 'grupo-cnl', array( 'title' => 'Grupo CNL' ) );
	}
);
add_action(
	'elementor/widgets/register',
	function ( $manager ) {
		try {
			require_once __DIR__ . '/widgets.php';
			foreach ( cnl_widget_classes() as $class ) {
				$manager->register( new $class() );
			}
		} catch ( \Throwable $e ) {
			error_log( 'Grupo CNL Landing: ' . $e->getMessage() ); // phpcs:ignore
		}
	}
);

/* ---------- Página de la portada ---------- */
function cnl_el_id() {
	return substr( md5( uniqid( 'cnl', true ) ), 0, 7 );
}
function cnl_page_data() {
	$widgets = array();
	foreach ( array( 'cnl-header', 'cnl-hero', 'cnl-about', 'cnl-services', 'cnl-works', 'cnl-meet', 'cnl-boards', 'cnl-contact', 'cnl-footer' ) as $type ) {
		$widgets[] = array(
			'id'         => cnl_el_id(),
			'elType'     => 'widget',
			'widgetType' => $type,
			'settings'   => array(),
			'elements'   => array(),
		);
	}
	$zero          = array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true );
	$has_container = false;
	try {
		$has_container = (bool) \Elementor\Plugin::$instance->elements_manager->get_element_types( 'container' );
	} catch ( \Throwable $e ) {
		$has_container = false;
	}
	if ( $has_container ) {
		return array(
			array(
				'id'       => cnl_el_id(),
				'elType'   => 'container',
				'isInner'  => false,
				'settings' => array(
					'content_width' => 'full',
					'padding'       => $zero,
					'margin'        => $zero,
					'flex_gap'      => array( 'unit' => 'px', 'size' => 0, 'column' => '0', 'row' => '0', 'isLinked' => true ),
				),
				'elements' => $widgets,
			),
		);
	}
	return array(
		array(
			'id'       => cnl_el_id(),
			'elType'   => 'section',
			'isInner'  => false,
			'settings' => array( 'layout' => 'full_width', 'gap' => 'no', 'padding' => $zero, 'margin' => $zero ),
			'elements' => array(
				array(
					'id'       => cnl_el_id(),
					'elType'   => 'column',
					'isInner'  => false,
					'settings' => array( '_column_size' => 100, '_inline_size' => null, 'padding' => $zero ),
					'elements' => $widgets,
				),
			),
		),
	);
}
function cnl_write_page_data( $id ) {
	update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
	update_post_meta( $id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $id, '_elementor_template_type', 'wp-page' );
	if ( defined( 'ELEMENTOR_VERSION' ) ) {
		update_post_meta( $id, '_elementor_version', ELEMENTOR_VERSION );
	}
	update_post_meta( $id, '_elementor_data', wp_slash( wp_json_encode( cnl_page_data() ) ) );
	delete_post_meta( $id, '_elementor_css' );
	delete_post_meta( $id, '_elementor_element_cache' );
}
function cnl_create_page() {
	if ( ! class_exists( '\Elementor\Plugin' ) ) {
		return 0;
	}
	$id = cnl_page_id();
	if ( $id && get_post( $id ) && 'trash' !== get_post_status( $id ) ) {
		if ( ! get_option( 'cnl_landing_built' ) ) {
			cnl_write_page_data( $id );
			update_option( 'cnl_landing_built', 1 );
		}
		return $id;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Inicio – Grupo CNL',
			'post_name'    => 'inicio-grupo-cnl',
			'post_content' => '',
		)
	);
	if ( ! $id || is_wp_error( $id ) ) {
		return 0;
	}
	cnl_write_page_data( $id );
	update_option( 'cnl_landing_page_id', (int) $id );
	update_option( 'cnl_landing_built', 1 );
	return (int) $id;
}
add_action(
	'admin_init',
	function () {
		if ( current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
			cnl_create_page();
		}
	}
);

/* ---------- Estilos y scripts de la portada ---------- */
function cnl_strip_theme_assets() {
	if ( ! cnl_is_landing() ) {
		return;
	}
	$needles = array( '/themes/', '/woodmart', '/woocommerce', '/revslider', '/creame-whatsapp-me', '/contact-form-7' );
	foreach ( array( wp_styles(), wp_scripts() ) as $deps ) {
		foreach ( (array) $deps->queue as $handle ) {
			if ( empty( $deps->registered[ $handle ] ) ) {
				continue;
			}
			$src = (string) $deps->registered[ $handle ]->src;
			foreach ( $needles as $n ) {
				if ( false !== strpos( $src, $n ) ) {
					$deps->dequeue( $handle );
					break;
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'cnl_strip_theme_assets', 9999 );
add_action( 'wp_print_styles', 'cnl_strip_theme_assets', 9999 );
add_action( 'wp_print_footer_scripts', 'cnl_strip_theme_assets', 1 );

add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! cnl_is_landing() ) {
			return;
		}
		wp_enqueue_style( 'cnl-fonts', 'https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Bebas+Neue&display=swap', array(), null ); // phpcs:ignore
		wp_enqueue_style( 'cnl-styles', cnl_asset( 'css/styles.css' ), array(), CNL_VER );
		wp_enqueue_style( 'cnl-wp', plugins_url( 'wp.css', CNL_FILE ), array( 'cnl-styles' ), CNL_VER );
		$deps = array();
		if ( ! cnl_is_editor_preview() ) {
			$cdn = 'https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/';
			wp_enqueue_script( 'cnl-gsap', $cdn . 'gsap.min.js', array(), null, true ); // phpcs:ignore
			wp_enqueue_script( 'cnl-st', $cdn . 'ScrollTrigger.min.js', array( 'cnl-gsap' ), null, true ); // phpcs:ignore
			wp_enqueue_script( 'cnl-split', $cdn . 'SplitText.min.js', array( 'cnl-gsap' ), null, true ); // phpcs:ignore
			$deps = array( 'cnl-gsap', 'cnl-st', 'cnl-split' );
		}
		wp_enqueue_script( 'cnl-main', cnl_asset( 'js/main.js' ), $deps, CNL_VER, true );
	},
	9998
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( ! cnl_is_landing() ) {
			return $classes;
		}
		$out = array( 'cnl-landing' );
		foreach ( $classes as $c ) {
			if ( 0 === strpos( $c, 'elementor-kit-' ) ) {
				continue;
			}
			$out[] = $c;
		}
		return $out;
	},
	99
);

add_action(
	'wp_head',
	function () {
		if ( ! cnl_is_landing() ) {
			return;
		}
		$desc = 'Servicios integrales de ingeniería eléctrica para proyectos, ejecución de obras, supervisión y mantenimiento. Ingeniería, montaje, tableros eléctricos y automatización industrial.';
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta name="theme-color" content="#000028">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( get_bloginfo( 'name' ) . ' – ' . get_bloginfo( 'description' ) ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta property="og:image" content="' . esc_url( cnl_asset( 'img/obra.jpg' ) ) . '">' . "\n";
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	},
	1
);

add_action(
	'elementor/page_templates/canvas/before_content',
	function () {
		if ( ! cnl_is_landing() ) {
			return;
		}
		$sprite = __DIR__ . '/sprite.svg';
		if ( is_readable( $sprite ) ) {
			echo file_get_contents( $sprite ); // phpcs:ignore
		}
	}
);

/* Quita del HTML final los estilos y restos del tema que no pasan por la cola de WordPress */
function cnl_clean_html( $html ) {
	if ( ! is_string( $html ) || '' === $html ) {
		return $html;
	}
	$ids = '(?:wd-|woodmart|xts-|joinchat|woocommerce)';
	$out = preg_replace(
		array(
			'#<style[^>]*\\sid=([\'"])' . $ids . '[^\'"]*\\1[^>]*>.*?</style>#is',
			'#<link[^>]*\\sid=([\'"])' . $ids . '[^\'"]*\\1[^>]*>#i',
			'#<a[^>]*class=([\'"])[^\'"]*wd-skip-links[^\'"]*\\1[^>]*>.*?</a>#is',
		),
		'',
		$html
	);
	return null === $out ? $html : $out;
}
add_action(
	'template_redirect',
	function () {
		if ( cnl_is_landing() && ! is_feed() ) {
			ob_start( 'cnl_clean_html' );
		}
	},
	1
);

/* ---------- Respaldo: mientras la página nueva no sea la portada, se muestra el HTML estático ---------- */
add_action(
	'template_redirect',
	function () {
		if ( ! is_front_page() || is_feed() || is_preview() ) {
			return;
		}
		$id = cnl_page_id();
		if ( $id && (int) get_option( 'page_on_front' ) === $id ) {
			return;
		}
		if ( isset( $_GET['cnl-original'] ) || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore
			return;
		}
		$file = __DIR__ . '/site/index.html';
		if ( ! is_readable( $file ) ) {
			return;
		}
		$html = file_get_contents( $file ); // phpcs:ignore
		if ( false === $html || '' === $html ) {
			return;
		}
		$base = plugins_url( 'site/', __FILE__ );
		$html = str_replace( '"assets/', '"' . esc_url( $base ) . 'assets/', $html );
		$html = str_replace( '</title>', "</title>\n  <link rel=\"canonical\" href=\"" . esc_url( home_url( '/' ) ) . '">', $html );
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
		status_header( 200 );
		header( 'Content-Type: text/html; charset=UTF-8' );
		echo $html; // phpcs:ignore
		exit;
	},
	0
);

/* ---------- Ajustes → Grupo CNL ---------- */
add_action(
	'admin_menu',
	function () {
		add_options_page( 'Grupo CNL', 'Grupo CNL', 'manage_options', 'cnl-landing', 'cnl_settings_page' );
	}
);
function cnl_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$fields = array(
		'wa'       => array( 'Número de WhatsApp', 'Solo números, con código de país. Ej.: 541130913102' ),
		'tel_show' => array( 'Teléfono (como se muestra)', 'Ej.: (+54) 9 11-3091-3102' ),
		'tel_link' => array( 'Teléfono (para llamar)', 'Sin espacios. Ej.: +5491130913102' ),
		'mail'     => array( 'Mail', '' ),
		'address'  => array( 'Dirección', '' ),
	);
	$saved = false;
	if ( isset( $_POST['cnl_save'] ) && check_admin_referer( 'cnl_save_data' ) ) {
		$new = array();
		foreach ( $fields as $k => $f ) {
			$new[ $k ] = isset( $_POST[ 'cnl_' . $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ 'cnl_' . $k ] ) ) : '';
		}
		$new['wa'] = preg_replace( '/\D+/', '', $new['wa'] );
		update_option( 'cnl_landing_data', $new );
		$saved = true;
	}
	$id = cnl_page_id();
	echo '<div class="wrap"><h1>Grupo CNL – Datos de contacto</h1>';
	if ( $saved ) {
		echo '<div class="notice notice-success"><p>Datos guardados.</p></div>';
	}
	echo '<p>Estos datos se usan en toda la portada: barra superior, botones de WhatsApp, contacto y formulario.</p>';
	if ( $id ) {
		echo '<p><a class="button button-primary" href="' . esc_url( admin_url( 'post.php?post=' . $id . '&action=elementor' ) ) . '">Editar la portada con Elementor</a></p>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'cnl_save_data' );
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $k => $f ) {
		echo '<tr><th scope="row"><label for="cnl_' . esc_attr( $k ) . '">' . esc_html( $f[0] ) . '</label></th><td>';
		echo '<input class="regular-text" type="text" id="cnl_' . esc_attr( $k ) . '" name="cnl_' . esc_attr( $k ) . '" value="' . esc_attr( cnl_opt( $k ) ) . '">';
		if ( $f[1] ) {
			echo '<p class="description">' . esc_html( $f[1] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table><p><button class="button button-primary" type="submit" name="cnl_save" value="1">Guardar cambios</button></p></form></div>';
}

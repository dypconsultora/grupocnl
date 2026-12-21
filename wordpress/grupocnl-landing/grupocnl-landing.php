<?php
/**
 * Plugin Name: Grupo CNL – Landing
 * Description: Muestra el nuevo diseño de la página de inicio (HTML estático con GSAP). Al desactivarlo vuelve la página anterior de Elementor. Para ver la anterior sin desactivar: agregar ?cnl-original=1 a la dirección.
 * Version: 1.0.0
 * Author: DYP Consultora
 * Author URI: http://dypconsultora.com/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'template_redirect',
	function () {
		if ( ! is_front_page() || is_feed() || is_preview() ) {
			return;
		}
		if ( isset( $_GET['cnl-original'] ) || isset( $_GET['elementor-preview'] ) ) {
			return;
		}
		$file = __DIR__ . '/site/index.html';
		if ( ! is_readable( $file ) ) {
			return;
		}
		$html = file_get_contents( $file );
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
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	},
	0
);

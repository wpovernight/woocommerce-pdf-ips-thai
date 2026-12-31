<?php
/**
 * Plugin Name:      PDF Invoices & Packing Slips for WooCommerce - Thai Language Pack
 * Requires Plugins: woocommerce-pdf-invoices-packing-slips
 * Requires PHP:     8.1
 * Plugin URI:       http://www.wpovernight.com
 * Description:      Adds Thai font (Norasi) to PDF Invoices & Packing Slips for WooCommerce
 * Version:          1.0.1
 * Update URI:       https://github.com/wpovernight/woocommerce-pdf-ips-thai
 * Author:           WP Overnight
 * Author URI:       http://www.wpovernight.com
 * License:          GPLv2 or later
 * License URI:      http://www.opensource.org/licenses/gpl-license.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// GitHub Updater requires PHP 8.1 or higher.
if ( version_compare( PHP_VERSION, '8.1', '>=' ) ) {
	$wpo_wcpdf_thai_updater_file = __DIR__ . '/github-updater/GitHubUpdater.php';

	if ( ! class_exists( '\\WPO\\GitHubUpdater\\GitHubUpdater' ) && file_exists( $wpo_wcpdf_thai_updater_file ) ) {
		require_once $wpo_wcpdf_thai_updater_file;
	}

	if ( class_exists( '\\WPO\\GitHubUpdater\\GitHubUpdater' ) ) {
		$wpo_wcpdf_thai_updater = new \WPO\GitHubUpdater\GitHubUpdater( plugin_basename( __FILE__ ) );
		$wpo_wcpdf_thai_updater->setChangelog( 'CHANGELOG.md' );
		$wpo_wcpdf_thai_updater->add();
	}
}

function wpo_wcpdf_thai( $document_type, $document ) {
	?>
		/* Load font */
		@font-face {
			font-family: 'Norasi';
			font-style: normal;
			font-weight: normal;
			src: local('Norasi'), local('Norasi'), url(<?php echo dirname( __FILE__ ); ?>/fonts/Norasi.ttf) format('truetype');
		}
		@font-face {
			font-family: 'Norasi';
			font-style: normal;
			font-weight: bold;
			src: local('Norasi Bold'), local('Norasi-Bold'), url(<?php echo dirname( __FILE__ ); ?>/fonts/Norasi-Bold.ttf) format('truetype');
		}
		@font-face {
			font-family: 'Norasi';
			font-style: italic;
			font-weight: normal;
			src: local('Norasi Italic'), local('Norasi-Italic'), url(<?php echo dirname( __FILE__ ); ?>/fonts/Norasi-Oblique.ttf) format('truetype');
		}
		@font-face {
			font-family: 'Norasi';
			font-style: italic;
			font-weight: bold;
			src: local('Norasi Bold Italic'), local('Norasi-BoldItalic'), url(<?php echo dirname( __FILE__ ); ?>/fonts/Norasi-BoldOblique.ttf) format('truetype');
		}

		/* Override font */
		body {
			font-family: 'Norasi' !important;
		}
	<?php
}

add_action( 'wpo_wcpdf_custom_styles', 'wpo_wcpdf_thai', 10, 2 );

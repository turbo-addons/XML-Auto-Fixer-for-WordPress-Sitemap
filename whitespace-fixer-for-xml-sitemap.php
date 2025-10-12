<?php
/**
 * Plugin Name: Whitespace Fixer for XML Sitemap
 * Plugin URI: https://wp-turbo.com/whitespace-fixer-for-xml-sitemap/
 * Description: Automatically removes whitespace before XML declarations in WordPress sitemaps, RSS, and feed outputs to prevent 'XML declaration not at start' errors.
 * Version: 1.0.1
 * Author: Turbo Addons
 * Author URI: https://turbo-addons.com
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: whitespace-fixer-for-xml-sitemap
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * -------------------------------------------------
 * ✅ WPPulse SDK Integration (Plugin Analytics)
 * -------------------------------------------------
 */

// ✅ Include SDK
require_once __DIR__ . '/sdk/wppulse-plugin-analytics-engine-sdk.php';

// ✅ Fetch plugin data automatically
$plugin_data = get_file_data( __FILE__, [
	'Name'    => 'Plugin Name',
	'Version' => 'Version',
    'TextDomain' => 'Text Domain',
] );

// ✅ Initialize SDK
if ( class_exists( 'WPPulse_SDK' ) ) {
	WPPulse_SDK::init( __FILE__, [
		'name'     => $plugin_data['Name'],
		'slug'     => sanitize_title( $plugin_data['TextDomain'] ),
		'version'  => $plugin_data['Version'],
        //take note: use your own endpoint here
		'endpoint' => 'http://turbo-addons.local/wp-json/wppulse/v1/collect',
	]);
}

if ( ! class_exists( 'WFXS_XML_Whitespace_Fix' ) ) :

final class WFXS_XML_Whitespace_Fix {

    /**
     * Holds the singleton instance.
     *
     * @var WFXS_XML_Whitespace_Fix|null
     */
    private static $instance = null;

    /**
     * Get the singleton instance.
     *
     * @return WFXS_XML_Whitespace_Fix
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor — hooks early into plugins_loaded.
     */
    private function __construct() {
        // Start buffering as early as possible
        add_action( 'plugins_loaded', array( $this, 'start_output_buffering' ), 0 );
    }

    /**
     * Start output buffering with optional early flush.
     */
    public function start_output_buffering() {
        if ( ob_get_length() ) {
            @ob_clean(); // Optional: clean previous output if started too early
        }
        ob_start( array( $this, 'clean_whitespace_output' ) );
    }

    /**
     * Callback to clean output buffer from leading whitespace.
     *
     * @param string $output The buffered output.
     * @return string
     */
    public function clean_whitespace_output( $output ) {
        $allowed = false;
        $found   = false;

        foreach ( headers_list() as $header ) {
            $header_lower = strtolower( trim( $header ) );

            if ( preg_match( '/^content-type:\s+(text\/html|application\/(xhtml\+xml|atom\+xml|xml))/i', $header_lower ) ) {
                $allowed = true;
            }

            if ( preg_match( '/^content-type:\s+/i', $header_lower ) ) {
                $found = true;
            }
        }

        if ( $allowed || $found ) {
            // Remove leading whitespace only
            return preg_replace( '/^\s*/m', '', $output );
        }

        return $output;
    }

    /**
     * Prevent cloning.
     */
    private function __clone() {}

    /**
     * Prevent unserializing.
     */
    private function __wakeup() {}
}

WFXS_XML_Whitespace_Fix::get_instance();

endif;

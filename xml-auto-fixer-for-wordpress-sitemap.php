<?php
/**
 * Plugin Name: XML Auto Fixer for WordPress Sitemap
 * Plugin URI: https://turbo-addons.com/xml-auto-fixer-for-wordpress-sitemap
 * Description: Automatically removes whitespace before XML declarations in WordPress sitemaps, RSS, and feed outputs to prevent 'XML declaration not at start' errors.
 * Version: 1.0.0
 * Author: Turbo Addons
 * Author URI: https://turbo-addons.com/xml-auto-fixer-for-wordpress-sitemap
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: xmlwf-xml-whitespace-fixer
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
    
}

if ( ! class_exists( 'XMLWF_XML_Whitespace_Fix' ) ) :

final class XMLWF_XML_Whitespace_Fix {

    /**
     * Holds the singleton instance.
     *
     * @var XMLWF_XML_Whitespace_Fix|null
     */
    private static $instance = null;

    /**
     * Get the singleton instance.
     *
     * @return XMLWF_XML_Whitespace_Fix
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

XMLWF_XML_Whitespace_Fix::get_instance();

endif;

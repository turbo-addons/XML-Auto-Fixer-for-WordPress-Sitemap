<?php
/**
 * Plugin Name: Whitespace Fixer for XML Sitemap
 * Plugin URI: https://wp-turbo.com/XML-Auto-Fixer-for-WordPress-Sitemap/
 * Description: Automatically removes whitespace before XML declarations in WordPress sitemaps, RSS, and feed outputs to prevent 'XML declaration not at start' errors.
 * Version: 1.1.0
 * Author: Turbo Addons
 * Author URI: https://turbo-addons.com
 * License: GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: xml-auto-fixer-for-wordpress-sitemap
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ✅ Include SDK
if ( ! class_exists( 'WPPulse_SDK' ) ) {
    require_once __DIR__ . '/wppulse/wppulse-plugin-analytics-engine-sdk.php';
}

// ✅ Fetch plugin data automatically
$wfxs_plugin_data = get_file_data( __FILE__, [
    'Name'       => 'Plugin Name',
    'Version'    => 'Version',
    'TextDomain' => 'Text Domain',
] );

$wfxs_plugin_slug = dirname( plugin_basename( __FILE__ ) );

// ✅ Initialize SDK if available
if ( class_exists( 'WPPulse_SDK' ) ) {
   WPPulse_SDK::init( __FILE__, [
    'name'     => $wfxs_plugin_data['Name'],
    'slug'     => $wfxs_plugin_slug,
    'version'  => $wfxs_plugin_data['Version'],
    'endpoint' => 'https://wp-turbo.com/wp-json/wppulse/v1/collect',
    ] );
   }

if ( ! class_exists( 'WFXS_XML_Whitespace_Fix' ) ) :

$wfxs_plugin_version = '1.1.0';

final class WFXS_XML_Whitespace_Fix {

    /**
     * Register admin page.
     */
    public function register_admin_page() {

        add_management_page(
            __( 'XML Whitespace Fixer', 'XML-Auto-Fixer-for-WordPress-Sitemap' ),
            __( 'XML Whitespace Fixer', 'XML-Auto-Fixer-for-WordPress-Sitemap' ),
            'manage_options',
            'wfxs-status',
            array( $this, 'render_admin_page' )
        );
    }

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

        add_action( 'plugins_loaded', array( $this, 'start_output_buffering' ), 0   );

        add_action( 'admin_menu', array( $this, 'register_admin_page' ) );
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

    /**
     * Render admin page.
     */
    public function render_admin_page() {

        global $wfxs_plugin_version;

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $sitemap_url = home_url( '/wp-sitemap.xml' );

        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'XML Whitespace Fixer Status', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></h1>

            <div class="card" style="max-width:800px;padding:20px;">
                <h2><?php esc_html_e( 'Plugin Status', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></h2>

                <table class="widefat striped">
                    <tbody>

                        <tr>
                            <td><strong><?php esc_html_e( 'Plugin Version', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></strong></td>
                            <td><?php echo esc_html( $wfxs_plugin_version ); ?></td>
                        </tr>

                        <tr>
                            <td><strong><?php esc_html_e( 'WordPress Version', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></strong></td>
                            <td><?php echo esc_html( get_bloginfo( 'version' ) ); ?></td>
                        </tr>

                        <tr>
                            <td><strong><?php esc_html_e( 'PHP Version', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></strong></td>
                            <td><?php echo esc_html( PHP_VERSION ); ?></td>
                        </tr>

                        <tr>
                            <td><strong><?php esc_html_e( 'Output Buffering', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></strong></td>
                            <td>
                                <?php
                                echo ob_get_level() > 0
                                    ? esc_html__( 'Active', 'XML-Auto-Fixer-for-WordPress-Sitemap' )
                                    : esc_html__( 'Not Detected', 'XML-Auto-Fixer-for-WordPress-Sitemap' );
                                ?>
                            </td>
                        </tr>

                        <tr>
                            <td><strong><?php esc_html_e( 'XML Sitemap URL', 'XML-Auto-Fixer-for-WordPress-Sitemap' ); ?></strong></td>
                            <td>
                                <a href="<?php echo esc_url( $sitemap_url ); ?>" target="_blank" rel="noopener">
                                    <?php echo esc_html( $sitemap_url ); ?>
                                </a>
                            </td>
                        </tr>

                    </tbody>
                </table>

                <p style="margin-top:20px;">
                    <?php esc_html_e(
                        'This plugin automatically removes unwanted whitespace before XML declarations in sitemaps and feed outputs.',
                        'XML-Auto-Fixer-for-WordPress-Sitemap'
                    ); ?>
                </p>
            </div>
        </div>
        <?php
    }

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

<?php
/**
 * Plugin Name: CheckoutHub
 * Plugin URI: https://example.com/peru-ubigeo-checkout
 * Description: CheckoutHub: editor de campos de finalizar compra para Perú (UBIGEO) + datos de delivery/colegio, con importación de CSV de distritos, cascada Región→Provincia→Distrito y condicionales por tipo de entrega. Compatible con Blocks y Classic.
 * Version: 3.2.19
 * Author: mayquiperu
 * Text Domain: peru-ubigeo-checkout
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * WC requires at least: 8.6
 * WC tested up to: 9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'PUC_VERSION', '3.2.19' );
define( 'PUC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'PUC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PUC_TABLE', $GLOBALS['wpdb']->prefix . 'peru_ubigeo' );

class Peru_Ubigeo_Checkout {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'plugins_loaded', array( $this, 'init' ), 5 );
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
    }

    public function init() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', function () {
                echo '<div class="notice notice-error"><p><strong>CheckoutHub</strong> requiere WooCommerce activo.</p></div>';
            } );
            return;
        }

        require_once PUC_PLUGIN_DIR . 'includes/class-puc-db.php';
        require_once PUC_PLUGIN_DIR . 'includes/class-puc-admin.php';
        require_once PUC_PLUGIN_DIR . 'includes/class-puc-rest.php';
        require_once PUC_PLUGIN_DIR . 'includes/class-puc-checkout.php';

        self::maybe_upgrade_db();

        Peru_Ubigeo_DB::instance();
        Peru_Ubigeo_Admin::instance();
        Peru_Ubigeo_REST::instance();
        $checkout = Peru_Ubigeo_Checkout_Fields::instance();

        // WooCommerce puede haber disparado woocommerce_init antes que este plugin.
        add_action( 'admin_init', array( __CLASS__, 'maybe_upgrade_db' ) );

        if ( did_action( 'woocommerce_init' ) ) {
            $checkout->register_fields();
        }
    }

    public function activate() {
        global $wpdb;
        require_once PUC_PLUGIN_DIR . 'includes/class-puc-db.php';
        require_once PUC_PLUGIN_DIR . 'includes/class-puc-checkout.php';
        $table = PUC_TABLE;
        $charset = $wpdb->get_charset_collate();
        $sql = "CREATE TABLE {$table} (
            id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            region VARCHAR(100) NOT NULL,
            provincia VARCHAR(100) NOT NULL,
            distrito VARCHAR(100) NOT NULL,
            costo_delivery DECIMAL(10,2) NULL DEFAULT NULL,
            PRIMARY KEY (id),
            KEY region (region),
            KEY provincia (provincia),
            KEY costo_delivery (costo_delivery),
            UNIQUE KEY region_provincia_distrito (region, provincia, distrito)
        ) {$charset};";
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );
        self::maybe_upgrade_db();
        update_option( 'puc_db_version', '3.0' );

        if ( ! get_option( 'puc_fields_config' ) ) {
            update_option( 'puc_fields_config', Peru_Ubigeo_Checkout_Fields::default_custom_fields() );
        }
    }

    public static function maybe_upgrade_db() {
        global $wpdb;
        $table = PUC_TABLE;
        $col   = $wpdb->get_var( $wpdb->prepare( "SHOW COLUMNS FROM {$table} LIKE %s", 'costo_delivery' ) );
        if ( ! $col ) {
            $wpdb->query( "ALTER TABLE {$table} ADD COLUMN costo_delivery DECIMAL(10,2) NULL DEFAULT NULL AFTER distrito" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
            $wpdb->query( "ALTER TABLE {$table} ADD INDEX costo_delivery (costo_delivery)" ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
        }
    }

    public function deactivate() {
    }
}

Peru_Ubigeo_Checkout::instance();

/**
 * Helpers públicos.
 */
function peru_ubigeo_get_regiones() {
    global $wpdb;
    return $wpdb->get_col( "SELECT DISTINCT region FROM " . PUC_TABLE . " ORDER BY region ASC" );
}

function peru_ubigeo_get_provincias( $region = '' ) {
    global $wpdb;
    if ( $region ) {
        return $wpdb->get_col( $wpdb->prepare( "SELECT DISTINCT provincia FROM " . PUC_TABLE . " WHERE region = %s ORDER BY provincia ASC", $region ) );
    }
    return $wpdb->get_col( "SELECT DISTINCT provincia FROM " . PUC_TABLE . " ORDER BY provincia ASC" );
}

function peru_ubigeo_get_distritos( $provincia = '', $region = '' ) {
    global $wpdb;
    $where = array();
    $params = array();
    if ( $region ) {
        $where[] = 'region = %s';
        $params[] = $region;
    }
    if ( $provincia ) {
        $where[] = 'provincia = %s';
        $params[] = $provincia;
    }
    $sql = "SELECT DISTINCT distrito FROM " . PUC_TABLE;
    if ( $where ) {
        $sql .= ' WHERE ' . implode( ' AND ', $where );
    }
    $sql .= ' ORDER BY distrito ASC';
    if ( $params ) {
        return $wpdb->get_col( $wpdb->prepare( $sql, $params ) );
    }
    return $wpdb->get_col( $sql );
}

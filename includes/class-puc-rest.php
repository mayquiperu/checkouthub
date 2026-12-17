<?php
class Peru_Ubigeo_REST {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_routes' ) );
    }

    public function register_routes() {
        register_rest_route( 'peru-ubigeo/v1', '/regiones', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_regiones' ),
            'permission_callback' => '__return_true',
        ) );
        register_rest_route( 'peru-ubigeo/v1', '/provincias', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_provincias' ),
            'permission_callback' => '__return_true',
            'args'                => array(
                'region' => array( 'sanitize_callback' => 'sanitize_text_field' ),
            ),
        ) );
        register_rest_route( 'peru-ubigeo/v1', '/distritos', array(
            'methods'             => 'GET',
            'callback'            => array( $this, 'get_distritos' ),
            'permission_callback' => '__return_true',
            'args'                => array(
                'region'    => array( 'sanitize_callback' => 'sanitize_text_field' ),
                'provincia' => array( 'sanitize_callback' => 'sanitize_text_field' ),
            ),
        ) );
    }

    public function get_regiones( $request ) {
        return rest_ensure_response( peru_ubigeo_get_regiones() );
    }

    public function get_provincias( $request ) {
        $region = $request->get_param( 'region' );
        return rest_ensure_response( peru_ubigeo_get_provincias( $region ? $region : '' ) );
    }

    public function get_distritos( $request ) {
        $region    = $request->get_param( 'region' );
        $provincia = $request->get_param( 'provincia' );
        return rest_ensure_response( peru_ubigeo_get_distritos( $provincia ? $provincia : '', $region ? $region : '' ) );
    }
}

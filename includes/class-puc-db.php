<?php
/**
 * DB helper.
 */
class Peru_Ubigeo_DB {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {}

    public static function count_rows() {
        global $wpdb;
        return (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . PUC_TABLE );
    }

    public static function count_with_delivery_price() {
        global $wpdb;
        return (int) $wpdb->get_var( "SELECT COUNT(*) FROM " . PUC_TABLE . " WHERE costo_delivery IS NOT NULL" );
    }

    public static function import_csv( $file_path ) {
        global $wpdb;
        if ( ! file_exists( $file_path ) ) {
            return new WP_Error( 'file_not_found', 'Archivo no encontrado.' );
        }
        $handle = fopen( $file_path, 'r' );
        if ( ! $handle ) {
            return new WP_Error( 'file_open', 'No se pudo abrir el archivo.' );
        }

        $imported = 0;
        $skipped  = 0;
        $row      = 0;
        $header   = null;
        while ( ( $data = fgetcsv( $handle, 0, ',' ) ) !== false ) {
            $row++;
            if ( $row === 1 ) {
                $maybe = array_map( function ( $v ) { return strtolower( trim( (string) $v ) ); }, $data );
                if ( in_array( 'region', $maybe, true ) || in_array( 'distrito', $maybe, true ) ) {
                    $header = $maybe;
                    continue;
                }
            }
            $parsed = self::parse_ubigeo_row( $data, $header );
            if ( ! $parsed ) {
                $skipped++;
                continue;
            }
            $result = $wpdb->insert(
                PUC_TABLE,
                array(
                    'region'    => $parsed['region'],
                    'provincia' => $parsed['provincia'],
                    'distrito'  => $parsed['distrito'],
                ),
                array( '%s', '%s', '%s' )
            );
            if ( $result ) {
                $imported++;
            } else {
                $skipped++;
            }
        }
        fclose( $handle );
        return array( 'imported' => $imported, 'skipped' => $skipped, 'total_rows' => $row );
    }

    /**
     * Importa CSV de tarifas de delivery.
     * Formato: region,provincia,distrito,precio
     * Si el distrito ya existe, actualiza costo_delivery. Si no existe, lo crea.
     */
    public static function import_delivery_csv( $file_path ) {
        global $wpdb;
        if ( ! file_exists( $file_path ) ) {
            return new WP_Error( 'file_not_found', 'Archivo no encontrado.' );
        }
        $handle = fopen( $file_path, 'r' );
        if ( ! $handle ) {
            return new WP_Error( 'file_open', 'No se pudo abrir el archivo.' );
        }

        $updated  = 0;
        $inserted = 0;
        $skipped  = 0;
        $row      = 0;
        $header   = null;
        while ( ( $data = fgetcsv( $handle, 0, ',' ) ) !== false ) {
            $row++;
            if ( $row === 1 ) {
                $maybe = array_map( function ( $v ) { return strtolower( trim( (string) $v ) ); }, $data );
                if ( in_array( 'region', $maybe, true ) || in_array( 'precio', $maybe, true ) || in_array( 'costo', $maybe, true ) || in_array( 'distrito', $maybe, true ) ) {
                    $header = $maybe;
                    continue;
                }
            }
            $parsed = self::parse_delivery_row( $data, $header );
            if ( ! $parsed ) {
                $skipped++;
                continue;
            }

            $existing = $wpdb->get_var( $wpdb->prepare(
                "SELECT id FROM " . PUC_TABLE . " WHERE region = %s AND provincia = %s AND distrito = %s LIMIT 1",
                $parsed['region'], $parsed['provincia'], $parsed['distrito']
            ) );

            if ( $existing ) {
                $wpdb->update(
                    PUC_TABLE,
                    array( 'costo_delivery' => $parsed['precio'] ),
                    array( 'id' => (int) $existing ),
                    array( '%f' ),
                    array( '%d' )
                );
                $updated++;
            } else {
                $ok = $wpdb->insert(
                    PUC_TABLE,
                    array(
                        'region'         => $parsed['region'],
                        'provincia'      => $parsed['provincia'],
                        'distrito'       => $parsed['distrito'],
                        'costo_delivery' => $parsed['precio'],
                    ),
                    array( '%s', '%s', '%s', '%f' )
                );
                if ( $ok ) {
                    $inserted++;
                } else {
                    $skipped++;
                }
            }
        }
        fclose( $handle );
        return array( 'updated' => $updated, 'inserted' => $inserted, 'skipped' => $skipped, 'total_rows' => $row );
    }

    private static function parse_ubigeo_row( $data, $header ) {
        if ( is_array( $header ) ) {
            $row = array();
            foreach ( $header as $i => $col ) {
                $row[ $col ] = isset( $data[ $i ] ) ? trim( (string) $data[ $i ] ) : '';
            }
            $region    = sanitize_text_field( $row['region'] ?? '' );
            $provincia = sanitize_text_field( $row['provincia'] ?? $row['province'] ?? '' );
            $distrito  = sanitize_text_field( $row['distrito'] ?? $row['district'] ?? '' );
        } else {
            if ( count( $data ) < 3 ) {
                return null;
            }
            $region    = sanitize_text_field( trim( (string) $data[0] ) );
            $provincia = sanitize_text_field( trim( (string) $data[1] ) );
            $distrito  = sanitize_text_field( trim( (string) $data[2] ) );
        }
        if ( $region === '' || $provincia === '' || $distrito === '' ) {
            return null;
        }
        return array( 'region' => $region, 'provincia' => $provincia, 'distrito' => $distrito );
    }

    private static function parse_delivery_row( $data, $header ) {
        $region = $provincia = $distrito = $precio = '';
        if ( is_array( $header ) ) {
            $row = array();
            foreach ( $header as $i => $col ) {
                $row[ $col ] = isset( $data[ $i ] ) ? trim( (string) $data[ $i ] ) : '';
            }
            $region    = sanitize_text_field( $row['region'] ?? '' );
            $provincia = sanitize_text_field( $row['provincia'] ?? $row['province'] ?? '' );
            $distrito  = sanitize_text_field( $row['distrito'] ?? $row['district'] ?? '' );
            $precio    = $row['precio'] ?? $row['costo'] ?? $row['costo_delivery'] ?? $row['delivery'] ?? $row['tarifa'] ?? '';
        } else {
            if ( count( $data ) < 4 ) {
                return null;
            }
            $region    = sanitize_text_field( trim( (string) $data[0] ) );
            $provincia = sanitize_text_field( trim( (string) $data[1] ) );
            $distrito  = sanitize_text_field( trim( (string) $data[2] ) );
            $precio    = trim( (string) $data[3] );
        }
        if ( $region === '' || $provincia === '' || $distrito === '' || $precio === '' ) {
            return null;
        }
        $precio = str_replace( array( 'S/', 's/', ' ', ',' ), array( '', '', '', '.' ), $precio );
        if ( ! is_numeric( $precio ) ) {
            return null;
        }
        return array(
            'region'    => $region,
            'provincia' => $provincia,
            'distrito'  => $distrito,
            'precio'    => max( 0, round( (float) $precio, 2 ) ),
        );
    }

    public static function get_districts( $args = array() ) {
        global $wpdb;
        $defaults = array(
            'search'    => '',
            'region'    => '',
            'provincia' => '',
            'paged'     => 1,
            'per_page'  => 50,
            'with_price' => false,
        );
        $args = wp_parse_args( $args, $defaults );
        $where = array( '1=1' );
        $params = array();

        if ( $args['region'] !== '' ) {
            $where[] = 'region = %s';
            $params[] = $args['region'];
        }
        if ( $args['provincia'] !== '' ) {
            $where[] = 'provincia = %s';
            $params[] = $args['provincia'];
        }
        if ( $args['search'] !== '' ) {
            $like = '%' . $wpdb->esc_like( $args['search'] ) . '%';
            $where[] = '(region LIKE %s OR provincia LIKE %s OR distrito LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ( $args['with_price'] ) {
            $where[] = 'costo_delivery IS NOT NULL';
        }

        $sql = "SELECT * FROM " . PUC_TABLE . " WHERE " . implode( ' AND ', $where ) . " ORDER BY region ASC, provincia ASC, distrito ASC";
        $sql .= " LIMIT %d OFFSET %d";
        $params[] = max( 1, (int) $args['per_page'] );
        $params[] = max( 0, ( (int) $args['paged'] - 1 ) * (int) $args['per_page'] );

        return $wpdb->get_results( $wpdb->prepare( $sql, $params ) );
    }

    public static function count_districts_filtered( $args = array() ) {
        global $wpdb;
        $where = array( '1=1' );
        $params = array();
        if ( ! empty( $args['region'] ) ) {
            $where[] = 'region = %s';
            $params[] = $args['region'];
        }
        if ( ! empty( $args['provincia'] ) ) {
            $where[] = 'provincia = %s';
            $params[] = $args['provincia'];
        }
        if ( ! empty( $args['search'] ) ) {
            $like = '%' . $wpdb->esc_like( $args['search'] ) . '%';
            $where[] = '(region LIKE %s OR provincia LIKE %s OR distrito LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if ( ! empty( $args['with_price'] ) ) {
            $where[] = 'costo_delivery IS NOT NULL';
        }
        $sql = "SELECT COUNT(*) FROM " . PUC_TABLE . " WHERE " . implode( ' AND ', $where );
        if ( $params ) {
            $sql = $wpdb->prepare( $sql, $params );
        }
        return (int) $wpdb->get_var( $sql );
    }

    public static function update_delivery_price( $id, $price ) {
        global $wpdb;
        $id = absint( $id );
        if ( ! $id ) {
            return false;
        }
        if ( $price === '' || $price === null ) {
            return $wpdb->update( PUC_TABLE, array( 'costo_delivery' => null ), array( 'id' => $id ), array( '%s' ), array( '%d' ) );
        }
        $price = max( 0, round( (float) $price, 2 ) );
        return $wpdb->update( PUC_TABLE, array( 'costo_delivery' => $price ), array( 'id' => $id ), array( '%f' ), array( '%d' ) );
    }

    public static function get_delivery_cost( $region, $provincia, $distrito ) {
        global $wpdb;
        $val = $wpdb->get_var( $wpdb->prepare(
            "SELECT costo_delivery FROM " . PUC_TABLE . " WHERE region = %s AND provincia = %s AND distrito = %s LIMIT 1",
            sanitize_text_field( $region ), sanitize_text_field( $provincia ), sanitize_text_field( $distrito )
        ) );
        if ( $val === null || $val === '' ) {
            return null;
        }
        return (float) $val;
    }

    public static function clear_all() {
        global $wpdb;
        $wpdb->query( "TRUNCATE TABLE " . PUC_TABLE );
    }
}

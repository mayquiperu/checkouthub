<?php
class Peru_Ubigeo_Checkout_Fields {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public static function default_custom_fields() {
        return array(
            'tipo_documento' => array( 'label' => 'Tipo de documento', 'placeholder' => '', 'description' => '', 'type' => 'select', 'options' => array( 'DNI', 'CE', 'RUC', 'Pasaporte' ), 'required' => true, 'visible' => true, 'priority' => 5, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'numero_documento' => array( 'label' => 'Número de documento', 'placeholder' => '', 'description' => '', 'type' => 'text', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 6, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'repite_correo' => array( 'label' => 'Repite Correo', 'placeholder' => 'Repite tu correo electrónico', 'description' => '', 'type' => 'email', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 111, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'tipo_entrega' => array( 'label' => 'Tipo de entrega', 'placeholder' => '', 'description' => '', 'type' => 'select', 'options' => array( 'Recojo en tienda', 'Delivery' ), 'required' => true, 'visible' => true, 'priority' => 7, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'direccion' => array( 'label' => 'Dirección', 'placeholder' => '', 'description' => '', 'type' => 'text', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 40, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'referencia' => array( 'label' => 'Referencia', 'placeholder' => '', 'description' => '', 'type' => 'text', 'options' => array(), 'required' => false, 'visible' => true, 'priority' => 41, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'region_provincia' => array( 'label' => 'Región / Provincia', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_regp', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 42, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'entrega' ),
            'region_entrega' => array( 'label' => 'Región (entrega)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_region', 'options' => array(), 'required' => true, 'visible' => false, 'priority' => 42, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'entrega' ),
            'provincia_entrega' => array( 'label' => 'Provincia (entrega)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_provincia', 'options' => array(), 'required' => true, 'visible' => false, 'priority' => 43, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'entrega' ),
            'distrito_entrega' => array( 'label' => 'Distrito (entrega)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_distrito', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 44, 'class' => '', 'delivery_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'entrega' ),
            'nombre_colegio' => array( 'label' => 'Nombre del colegio', 'placeholder' => '', 'description' => '', 'type' => 'text', 'options' => array(), 'required' => false, 'visible' => true, 'priority' => 50, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => '' ),
            'region_colegio' => array( 'label' => 'Región (colegio)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_region', 'options' => array(), 'required' => false, 'visible' => true, 'priority' => 51, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'colegio' ),
            'provincia_colegio' => array( 'label' => 'Provincia (colegio)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_provincia', 'options' => array(), 'required' => false, 'visible' => true, 'priority' => 52, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'colegio' ),
            'distrito_colegio' => array( 'label' => 'Distrito (colegio)', 'placeholder' => '', 'description' => '', 'type' => 'ubigeo_distrito', 'options' => array(), 'required' => false, 'visible' => true, 'priority' => 53, 'class' => '', 'delivery_only' => false, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'colegio' ),
            'nombre_estudiante' => array( 'label' => 'Nombre del estudiante', 'placeholder' => '', 'description' => '', 'type' => 'text', 'options' => array(), 'required' => true, 'visible' => true, 'priority' => 54, 'class' => '', 'delivery_only' => false, 'digital_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'estudiante' ),
            'nivel_estudiante' => array( 'label' => 'Nivel', 'placeholder' => '', 'description' => '', 'type' => 'select', 'options' => array( 'Inicial', 'Primaria', 'Secundaria' ), 'required' => true, 'visible' => true, 'priority' => 55, 'class' => 'form-row-first', 'delivery_only' => false, 'digital_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'estudiante' ),
            'grado_estudiante' => array( 'label' => 'Grado', 'placeholder' => '', 'description' => '', 'type' => 'select', 'options' => array( '3 años', '4 años', '5 años', '1ero', '2do', '3ero', '4to', '5to', '6to' ), 'required' => true, 'visible' => true, 'priority' => 56, 'class' => 'form-row-last', 'delivery_only' => false, 'digital_only' => true, 'section' => 'billing', 'custom' => true, 'native' => false, 'group' => 'estudiante' ),
        );
    }

    public static function get_default_config() {
        static $building = false;
        if ( $building ) {
            // Evitar recursión si WooCommerce dispara filtros durante la construcción.
            $fallback = array();
            foreach ( self::default_custom_fields() as $key => $cfg ) {
                $cfg['id'] = $key;
                $fallback[ $key ] = $cfg;
            }
            return $fallback;
        }
        $building = true;

        $config = array();
        if ( function_exists( 'WC' ) && WC()->countries ) {
            $country = WC()->countries->get_base_country();
            foreach ( array( 'billing', 'shipping' ) as $section ) {
                $address_fields = WC()->countries->get_address_fields( $country, $section . '_' );
                if ( empty( $address_fields ) || ! is_array( $address_fields ) ) {
                    continue;
                }
                foreach ( $address_fields as $key => $field ) {
                    $class = isset( $field['class'] ) ? ( is_array( $field['class'] ) ? implode( ' ', $field['class'] ) : $field['class'] ) : '';
                    $options = array();
                    if ( isset( $field['options'] ) && is_array( $field['options'] ) ) {
                        $options = $field['options'];
                    }
                    $config[ $key ] = array(
                        'id' => $key,
                        'section' => $section,
                        'label' => isset( $field['label'] ) ? $field['label'] : $key,
                        'placeholder' => isset( $field['placeholder'] ) ? $field['placeholder'] : '',
                        'description' => isset( $field['description'] ) ? $field['description'] : '',
                        'type' => isset( $field['type'] ) ? $field['type'] : 'text',
                        'required' => ! empty( $field['required'] ),
                        'visible' => true,
                        'priority' => isset( $field['priority'] ) ? (int) $field['priority'] : 10,
                        'class' => $class,
                        'options' => $options,
                        'delivery_only' => false,
                        'custom' => false,
                        'native' => true,
                        'group' => '',
                    );
                }
            }
        }
        foreach ( self::default_custom_fields() as $key => $cfg ) {
            $cfg['id'] = $key;
            $config[ $key ] = $cfg;
        }

        $building = false;
        return $config;
    }

    public static function get_config() {
        $cfg = get_option( 'puc_fields_config' );
        $deleted = get_option( 'puc_deleted_fields' );
        if ( ! is_array( $deleted ) ) {
            $deleted = array();
        }
        if ( ! is_array( $cfg ) || empty( $cfg ) ) {
            $cfg = self::get_default_config();
        }
        // Quitar campos que el usuario eliminó explícitamente (no se recreen desde defaults).
        if ( ! empty( $deleted ) ) {
            foreach ( $deleted as $dk ) {
                if ( isset( $cfg[ $dk ] ) ) {
                    unset( $cfg[ $dk ] );
                }
            }
        }
        // Merge defaults for new fields and backfill missing keys.
        $defaults = self::get_default_config();
        foreach ( $defaults as $k => $v ) {
            // Un campo eliminado por el usuario no debe volver desde los defaults.
            if ( in_array( $k, $deleted, true ) ) {
                continue;
            }
            if ( ! isset( $cfg[ $k ] ) ) {
                $cfg[ $k ] = $v;
                if ( $k === 'repite_correo' ) {
                    $email_prio = 110;
                    if ( isset( $cfg['billing_email']['priority'] ) ) {
                        $email_prio = (int) $cfg['billing_email']['priority'];
                    }
                    $cfg[ $k ]['priority'] = $email_prio + 1;
                }
            } else {
                $cfg[ $k ] = array_merge( $v, $cfg[ $k ] );
            }
        }
        // Corregir posición de repite_correo si quedó con el default antiguo.
        if ( isset( $cfg['repite_correo'], $cfg['billing_email']['priority'] ) ) {
            $email_prio = (int) $cfg['billing_email']['priority'];
            $rep_prio   = (int) $cfg['repite_correo']['priority'];
            if ( $rep_prio === 111 && $email_prio !== 110 ) {
                $cfg['repite_correo']['priority'] = $email_prio + 1;
            }
        }

        // Forzar flags correctos para campos conocidos.
        foreach ( self::default_custom_fields() as $k => $v ) {
            if ( isset( $cfg[ $k ] ) ) {
                $cfg[ $k ]['custom'] = true;
                $cfg[ $k ]['native'] = false;
                if ( empty( $cfg[ $k ]['section'] ) ) {
                    $cfg[ $k ]['section'] = 'billing';
                }
            }
        }
        foreach ( $cfg as $k => $v ) {
            if ( strpos( $k, 'billing_' ) === 0 || strpos( $k, 'shipping_' ) === 0 ) {
                $cfg[ $k ]['native'] = true;
                $cfg[ $k ]['custom'] = false;
            }
        }

        // Migración: la fusión Región + Provincia reemplaza los campos separados
        // antiguos. Se eliminan del editor (y se registran como borrados) para que
        // no queden checkboxes que el sistema vuelva a ocultar.
        if ( isset( $cfg['region_provincia'] ) && ( isset( $cfg['region_entrega'] ) || isset( $cfg['provincia_entrega'] ) ) ) {
            $migrated = array();
            foreach ( array( 'region_entrega', 'provincia_entrega' ) as $legacy ) {
                if ( isset( $cfg[ $legacy ] ) ) {
                    unset( $cfg[ $legacy ] );
                    $migrated[] = $legacy;
                }
            }
            if ( ! empty( $migrated ) ) {
                $deleted = array_values( array_unique( array_merge( $deleted, $migrated ) ) );
                update_option( 'puc_fields_config', $cfg );
                update_option( 'puc_deleted_fields', $deleted );
            }
        }

        // Lista única: facturación y envío comparten el mismo listado (sin duplicados de billing_/shipping_).
        return self::dedupe_mirrored_fields( $cfg );
    }

    public static function dedupe_mirrored_fields( $config ) {
        if ( ! is_array( $config ) ) {
            return array();
        }
        // Bases de los campos nativos de facturación (ej. first_name, last_name, ...).
        $billing_bases = array();
        foreach ( $config as $key => $cfg ) {
            if ( ! is_array( $cfg ) || empty( $cfg['native'] ) ) {
                continue;
            }
            if ( strpos( $key, 'billing_' ) === 0 ) {
                $billing_bases[ substr( $key, 9 ) ] = true;
            }
        }
        $result = array();
        foreach ( $config as $key => $cfg ) {
            if ( ! is_array( $cfg ) ) {
                $result[ $key ] = $cfg;
                continue;
            }
            // Reflejos de billing_ (shipping_ con el mismo base): se muestran y guardan una sola vez.
            $drop = false;
            if ( ! empty( $cfg['native'] ) && strpos( $key, 'shipping_' ) === 0 ) {
                if ( isset( $billing_bases[ substr( $key, 10 ) ] ) ) {
                    $drop = true;
                }
            }
            if ( ! $drop ) {
                $result[ $key ] = $cfg;
            }
        }
        return $result;
    }

    /**
     * Deja una sola clase de ancho (form-row-first / form-row-last / form-row-wide).
     * Si hay varias, prioriza first/last sobre wide.
     *
     * @param array $classes Clases CSS.
     * @return array
     */
    private static function normalize_width_classes( $classes ) {
        $width_classes = array( 'form-row-first', 'form-row-last', 'form-row-wide' );
        $present = array_values( array_intersect( (array) $classes, $width_classes ) );
        if ( count( $present ) > 1 ) {
            $preferred = array_values( array_diff( $present, array( 'form-row-wide' ) ) );
            if ( empty( $preferred ) ) {
                $preferred = array( 'form-row-wide' );
            }
            $classes = array_values( array_diff( (array) $classes, $width_classes ) );
            $classes[] = $preferred[0];
        }
        return array_values( (array) $classes );
    }

    private $registered = false;

    private function __construct() {
        add_action( 'woocommerce_init', array( $this, 'register_fields' ) );
        add_action( 'woocommerce_blocks_loaded', array( $this, 'register_fields' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_filter( 'body_class', array( $this, 'add_body_class' ) );
        add_filter( 'woocommerce_checkout_fields', array( $this, 'apply_classic_fields' ), 999999 );
        add_action( 'woocommerce_checkout_update_order_meta', array( $this, 'save_order_meta' ), 10, 2 );
        add_action( 'woocommerce_admin_order_data_after_billing_address', array( $this, 'show_in_admin' ) );
        add_action( 'woocommerce_checkout_process', array( $this, 'validate_fields' ) );
        add_action( 'woocommerce_cart_calculate_fees', array( $this, 'apply_delivery_fee' ), 20 );
        add_action( 'woocommerce_checkout_create_order', array( $this, 'save_delivery_fee_meta' ), 20, 2 );
        // Prioridad mayor a la del plugin Peru UBIGEO para poder quitar campos después de que él los registre.
        add_filter( 'woocommerce_checkout_fields', array( $this, 'remove_shipping_fields_virtual' ), 1000000, 1 );
        // Un carrito 100% digital no necesita envío aunque el producto no esté marcado como virtual.
        add_filter( 'woocommerce_cart_needs_shipping', array( $this, 'filter_cart_needs_shipping' ), 20 );
    }

    /**
     * Devuelve el tipo de entrega actual desde POST o sesión.
     *
     * @return string
     */
    private function current_tipo_entrega() {
        if ( isset( $_POST['billing_puc_tipo_entrega'] ) ) {
            return sanitize_text_field( wp_unslash( $_POST['billing_puc_tipo_entrega'] ) );
        }
        if ( isset( $_POST['shipping_puc_tipo_entrega'] ) ) {
            return sanitize_text_field( wp_unslash( $_POST['shipping_puc_tipo_entrega'] ) );
        }
        if ( isset( $_POST['peru_checkout/tipo_entrega'] ) ) {
            return sanitize_text_field( wp_unslash( $_POST['peru_checkout/tipo_entrega'] ) );
        }
        if ( WC()->session ) {
            return (string) WC()->session->get( 'puc_tipo_entrega', '' );
        }
        return '';
    }

    /**
     * Añade una clase al body para ocultar los campos de delivery sin parpadeo.
     *
     * @param array $classes Clases actuales.
     * @return array
     */
    public function add_body_class( $classes ) {
        if ( function_exists( 'is_checkout' ) && is_checkout() ) {
            $classes[] = ( 'Delivery' === $this->current_tipo_entrega() ) ? 'puc-delivery' : 'puc-recojo';
        }
        return $classes;
    }

    public function register_fields() {
        if ( $this->registered ) {
            return;
        }
        // Blocks: register custom fields via additional fields API.
        if ( ! function_exists( 'woocommerce_register_additional_checkout_field' ) ) {
            return;
        }
        $this->registered = true;
        $config = self::get_config();
        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['native'] ) ) {
                continue;
            }
            if ( empty( $cfg['visible'] ) ) {
                continue;
            }
            $required = ! empty( $cfg['required'] );
            $delivery_only = ! empty( $cfg['delivery_only'] );
            $digital_only = ! empty( $cfg['digital_only'] );
            $type = $cfg['type'];
            // En Blocks no podemos saber si el carrito es digital al registrar;
            // se marcan como no requeridos y la validación JS/servidor los exige.
            $reg_required = ( $required && ! $digital_only );
            $args = array(
                'id' => 'peru_checkout/' . $key,
                'label' => $cfg['label'],
                'location' => 'address',
                'required' => $reg_required,
                'attributes' => array(
                    'class' => trim( 'puc-field ' . ( $delivery_only ? 'puc-delivery-only' : '' ) . ( $digital_only ? 'puc-digital-only' : '' ) . ( $reg_required ? ' puc-required' : '' ) . ' ' . $cfg['class'] ),
                    'data-puc-field' => $key,
                    'placeholder' => $cfg['placeholder'],
                ),
            );
            if ( $type === 'select' || $type === 'ubigeo_region' || $type === 'ubigeo_provincia' || $type === 'ubigeo_distrito' || $type === 'ubigeo_regp' ) {
                $args['type'] = 'select';
                $opts = array();
                if ( $type === 'select' ) {
                    foreach ( (array) $cfg['options'] as $o ) {
                        $opts[] = array( 'value' => $o, 'label' => $o );
                    }
                } elseif ( $type === 'ubigeo_region' ) {
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        $opts[] = array( 'value' => $r, 'label' => $r );
                    }
                } elseif ( $type === 'ubigeo_regp' ) {
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        foreach ( peru_ubigeo_get_provincias( $r ) as $p ) {
                            $opts[] = array( 'value' => $r . '|' . $p, 'label' => $r . ' - ' . $p );
                        }
                    }
                } elseif ( $type === 'ubigeo_provincia' ) {
                    // Incluye la región en el valor para que el distrito cargue
                    // aunque el campo Región esté oculto o se elija la provincia primero.
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        foreach ( peru_ubigeo_get_provincias( $r ) as $p ) {
                            $opts[] = array( 'value' => $r . '|' . $p, 'label' => $r . ' - ' . $p );
                        }
                    }
                } elseif ( $type === 'ubigeo_distrito' ) {
                    // Los distritos se cargan por JS según región/provincia.
                    $opts = array();
                }
                $args['options'] = $opts;
            } elseif ( $type === 'textarea' ) {
                $args['type'] = 'textarea';
            } elseif ( $type === 'checkbox' ) {
                $args['type'] = 'checkbox';
            } elseif ( $type === 'email' ) {
                $args['type'] = 'email';
            } else {
                $args['type'] = 'text';
            }
            woocommerce_register_additional_checkout_field( $args );
        }
    }

    public function apply_classic_fields( $fields ) {
        $config = self::get_config();

        // Seguridad: si TODOS los campos nativos de una sección quedaron ocultos,
        // los mostramos para no romper el checkout.
        foreach ( array( 'billing', 'shipping' ) as $sec ) {
            $native_keys = array();
            $visible_count = 0;
            foreach ( $config as $key => $cfg ) {
                if ( ! empty( $cfg['native'] ) && isset( $cfg['section'] ) && $cfg['section'] === $sec && isset( $fields[ $sec ][ $key ] ) ) {
                    $native_keys[] = $key;
                    if ( ! empty( $cfg['visible'] ) ) {
                        $visible_count++;
                    }
                }
            }
            if ( ! empty( $native_keys ) && 0 === $visible_count ) {
                foreach ( $native_keys as $k ) {
                    $config[ $k ]['visible'] = true;
                }
            }
        }

        // Tipo de entrega actual (POST o sesión).
        $is_delivery = ( 'Delivery' === $this->current_tipo_entrega() );

        // Campos nativos que dependen del delivery (dirección, ciudad, región, etc.).
        $delivery_native = array(
            'billing_address_1', 'billing_address_2', 'billing_city', 'billing_state', 'billing_postcode', 'billing_company',
            'shipping_address_1', 'shipping_address_2', 'shipping_city', 'shipping_state', 'shipping_postcode', 'shipping_company',
        );

        // Native fields: apply overrides.
        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['native'] ) ) {
                $section = $cfg['section'];
                if ( ! isset( $fields[ $section ][ $key ] ) ) {
                    continue;
                }
                if ( empty( $cfg['visible'] ) ) {
                    unset( $fields[ $section ][ $key ] );
                    continue;
                }
                $f = & $fields[ $section ][ $key ];
                $f['label'] = $cfg['label'];
                if ( $cfg['placeholder'] !== '' ) {
                    $f['placeholder'] = $cfg['placeholder'];
                }
                if ( $cfg['description'] !== '' ) {
                    $f['description'] = $cfg['description'];
                }
                $classes = isset( $f['class'] ) && is_array( $f['class'] ) ? $f['class'] : array();
                if ( $cfg['class'] !== '' ) {
                    $saved_classes = self::normalize_width_classes( preg_split( '/\s+/', trim( $cfg['class'] ) ) );
                    $width_classes = array( 'form-row-first', 'form-row-last', 'form-row-wide' );
                    if ( array_intersect( $saved_classes, $width_classes ) ) {
                        // La clase guardada manda: se quita el ancho original de WooCommerce
                        // para evitar combinaciones como form-row-wide + form-row-first.
                        $classes = array_values( array_diff( $classes, $width_classes ) );
                    }
                    $classes = array_merge( $classes, $saved_classes );
                }
                if ( in_array( $key, $delivery_native, true ) ) {
                    $classes[] = 'puc-delivery-only';
                    if ( ! empty( $cfg['required'] ) ) {
                        $classes[] = 'puc-required';
                    }
                    $f['required'] = ! empty( $cfg['required'] ) && $is_delivery;
                    if ( ! $is_delivery ) {
                        $classes = array_values( array_diff( $classes, array( 'validate-required' ) ) );
                    } elseif ( ! empty( $cfg['required'] ) && ! in_array( 'validate-required', $classes, true ) ) {
                        $classes[] = 'validate-required';
                    }
                } else {
                    $f['required'] = ! empty( $cfg['required'] );
                }
                $f['class'] = array_values( array_unique( $classes ) );
                $f['priority'] = (int) $cfg['priority'];
                unset( $f );
            }
        }

        // Custom fields: add to section.
        $is_virtual = $this->is_virtual_checkout();
        foreach ( $config as $key => $cfg ) {
            if ( empty( $cfg['custom'] ) ) {
                continue;
            }
            $visible = ! empty( $cfg['visible'] );
            if ( ! $visible ) {
                continue;
            }
            // Campos de libro digital solo aparecen en checkout virtual.
            if ( ! empty( $cfg['digital_only'] ) && ! $is_virtual ) {
                continue;
            }
            // En checkout virtual no se muestran campos de envío físico.
            if ( $is_virtual && ( ! empty( $cfg['delivery_only'] ) || 'tipo_entrega' === $key ) ) {
                continue;
            }
            $section = isset( $cfg['section'] ) ? $cfg['section'] : 'billing';
            if ( ! in_array( $section, array( 'billing', 'shipping' ), true ) ) {
                $section = 'billing';
            }
            $field_key = 'billing' === $section ? 'billing_puc_' . $key : 'shipping_puc_' . $key;
            // For shipping, keep billing-style key? Use shipping prefix for shipping section.
            if ( $section === 'shipping' ) {
                $field_key = 'shipping_puc_' . $key;
            }
            $type = $cfg['type'];
            $extra_class = $cfg['class'] !== '' ? self::normalize_width_classes( preg_split( '/\s+/', trim( $cfg['class'] ) ) ) : array();
            $all_classes = array_merge( array( 'puc-field' ), $extra_class );
            if ( ! empty( $cfg['delivery_only'] ) ) {
                $all_classes[] = 'puc-delivery-only';
            }
            if ( ! empty( $cfg['digital_only'] ) ) {
                $all_classes[] = 'puc-digital-only';
            }
            if ( ! empty( $cfg['required'] ) ) {
                $all_classes[] = 'puc-required';
            }
            $has_width = false;
            foreach ( $all_classes as $c ) {
                if ( in_array( $c, array( 'form-row-wide', 'form-row-first', 'form-row-last' ), true ) ) {
                    $has_width = true;
                    break;
                }
            }
            if ( ! $has_width ) {
                array_unshift( $all_classes, 'form-row-wide' );
            }
            $is_required = ! empty( $cfg['required'] ) && ( empty( $cfg['delivery_only'] ) || $is_delivery );
            if ( ! empty( $cfg['digital_only'] ) ) {
                $is_required = ! empty( $cfg['required'] ) && $is_virtual;
            }
            $field = array(
                'label' => $cfg['label'],
                'description' => $cfg['description'],
                'required' => $is_required,
                'priority' => (int) $cfg['priority'],
                'class' => array_values( array_unique( $all_classes ) ),
            );
            if ( $cfg['placeholder'] !== '' ) {
                $field['placeholder'] = $cfg['placeholder'];
            }
            if ( $type === 'select' || strpos( $type, 'ubigeo_' ) === 0 ) {
                $field['type'] = 'select';
                if ( $type === 'select' ) {
                    $opts = array( '' => '' );
                    foreach ( (array) $cfg['options'] as $o ) {
                        $opts[ $o ] = $o;
                    }
                    $field['options'] = $opts;
                } elseif ( $type === 'ubigeo_region' ) {
                    $opts = array( '' => 'Selecciona región' );
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        $opts[ $r ] = $r;
                    }
                    $field['options'] = $opts;
                } elseif ( $type === 'ubigeo_regp' ) {
                    // Región / Provincia combinados (Región - Provincia).
                    $opts = array();
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        foreach ( peru_ubigeo_get_provincias( $r ) as $p ) {
                            $opts[ $r . '|' . $p ] = $r . ' - ' . $p;
                        }
                    }
                    $field['options'] = $opts;
                } elseif ( $type === 'ubigeo_provincia' ) {
                    // La provincia lleva su región en el valor (region|provincia) para
                    // que el distrito cargue aunque el campo Región esté oculto o se
                    // elija la provincia antes que la región.
                    $opts = array( '' => 'Selecciona provincia' );
                    foreach ( peru_ubigeo_get_regiones() as $r ) {
                        foreach ( peru_ubigeo_get_provincias( $r ) as $p ) {
                            $opts[ $r . '|' . $p ] = $r . ' - ' . $p;
                        }
                    }
                    $field['options'] = $opts;
                } elseif ( $type === 'ubigeo_distrito' ) {
                    // Los distritos se cargan por JS según la región/provincia elegida.
                    $field['options'] = array( '' => 'Selecciona distrito' );
                }
            } elseif ( $type === 'textarea' ) {
                $field['type'] = 'textarea';
            } elseif ( $type === 'checkbox' ) {
                $field['type'] = 'checkbox';
            } else {
                $field['type'] = in_array( $type, array( 'email', 'text', 'number', 'url', 'tel' ), true ) ? $type : 'text';
            }
            $fields[ $section ][ $field_key ] = $field;
        }
        // Lista única: facturación y envío usan la misma lista.
        // Si el checkout no tiene un campo de envío equivalente, se crea a partir del de facturación.
        if ( isset( $fields['billing'] ) && is_array( $fields['billing'] ) ) {
            foreach ( $fields['billing'] as $bkey => $bval ) {
                if ( ! is_array( $bval ) ) {
                    continue;
                }
                $skey = 'shipping_' . preg_replace( '/^billing_/', '', (string) $bkey );
                if ( ! isset( $fields['shipping'][ $skey ] ) ) {
                    $fields['shipping'][ $skey ] = $bval;
                }
            }
        }

        // Sort each section by priority.
        foreach ( array( 'billing', 'shipping', 'order', 'account' ) as $sec ) {
            if ( isset( $fields[ $sec ] ) && is_array( $fields[ $sec ] ) ) {
                uasort( $fields[ $sec ], function ( $a, $b ) {
                    $pa = isset( $a['priority'] ) ? (int) $a['priority'] : 10;
                    $pb = isset( $b['priority'] ) ? (int) $b['priority'] : 10;
                    return $pa - $pb;
                } );
            }
        }
        return $fields;
    }

    public function enqueue_assets() {
        if ( ! is_checkout() ) {
            return;
        }
        wp_enqueue_script( 'puc-ubigeo', PUC_PLUGIN_URL . 'assets/js/ubigeo.js', array( 'jquery' ), PUC_VERSION, true );
        wp_localize_script( 'puc-ubigeo', 'pucUbigeo', array(
            'restUrl' => esc_url_raw( rest_url( 'peru-ubigeo/v1/' ) ),
            'i18n' => array(
                'selectRegion' => 'Selecciona región',
                'selectProvincia' => 'Selecciona provincia',
                'selectDistrito' => 'Selecciona distrito',
            ),
        ) );
        wp_enqueue_style( 'puc-frontend', PUC_PLUGIN_URL . 'assets/css/ubigeo.css', array(), PUC_VERSION );
    }

    public function validate_fields() {
        $config = self::get_config();
        $tipo_entrega = '';
        if ( isset( $_POST['billing_puc_tipo_entrega'] ) ) {
            $tipo_entrega = sanitize_text_field( wp_unslash( $_POST['billing_puc_tipo_entrega'] ) );
        } elseif ( isset( $_POST['shipping_puc_tipo_entrega'] ) ) {
            $tipo_entrega = sanitize_text_field( wp_unslash( $_POST['shipping_puc_tipo_entrega'] ) );
        } elseif ( isset( $_POST['peru_checkout/tipo_entrega'] ) ) {
            $tipo_entrega = sanitize_text_field( wp_unslash( $_POST['peru_checkout/tipo_entrega'] ) );
        }
        $is_delivery = ( $tipo_entrega === 'Delivery' );
        $virtual_only = $this->is_virtual_checkout();

        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['native'] ) ) {
                continue;
            }
            if ( empty( $cfg['visible'] ) ) {
                continue;
            }
            if ( ! empty( $cfg['delivery_only'] ) && ! $is_delivery ) {
                continue;
            }
            if ( $virtual_only && ( ! empty( $cfg['delivery_only'] ) || 'tipo_entrega' === $key ) ) {
                // Libros virtuales: no requieren tipo de entrega ni datos de envío.
                continue;
            }
            if ( ! empty( $cfg['digital_only'] ) && ! $virtual_only ) {
                // Datos del estudiante solo aplican a libro digital.
                continue;
            }
            if ( empty( $cfg['required'] ) ) {
                continue;
            }
            $val = '';
            // El campo puede estar en facturación, envío o Blocks.
            foreach ( array( 'billing_puc_' . $key, 'shipping_puc_' . $key, 'peru_checkout/' . $key ) as $field_key ) {
                if ( isset( $_POST[ $field_key ] ) && $_POST[ $field_key ] !== '' ) {
                    $val = sanitize_text_field( wp_unslash( $_POST[ $field_key ] ) );
                    break;
                }
            }
            if ( $val === '' ) {
                wc_add_notice( sprintf( 'Por favor completa: %s.', $cfg['label'] ), 'error' );
            }
        }

        $this->validate_student_fields( $config, $virtual_only );
        $this->validate_email_match( $config, $is_delivery );
    }

    private function validate_student_fields( $config, $virtual_only ) {
        if ( ! $virtual_only ) {
            return;
        }
        $nivel = '';
        $grado = '';
        foreach ( array( 'billing_puc_nivel_estudiante', 'shipping_puc_nivel_estudiante', 'peru_checkout/nivel_estudiante' ) as $k ) {
            if ( isset( $_POST[ $k ] ) && $_POST[ $k ] !== '' ) {
                $nivel = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
                break;
            }
        }
        foreach ( array( 'billing_puc_grado_estudiante', 'shipping_puc_grado_estudiante', 'peru_checkout/grado_estudiante' ) as $k ) {
            if ( isset( $_POST[ $k ] ) && $_POST[ $k ] !== '' ) {
                $grado = sanitize_text_field( wp_unslash( $_POST[ $k ] ) );
                break;
            }
        }
        $allowed = array(
            'Inicial'    => array( '3 años', '4 años', '5 años' ),
            'Primaria'   => array( '1ero', '2do', '3ero', '4to', '5to', '6to' ),
            'Secundaria' => array( '1ero', '2do', '3ero', '4to', '5to' ),
        );
        if ( $nivel !== '' && ! isset( $allowed[ $nivel ] ) ) {
            wc_add_notice( __( 'Selecciona un nivel válido para el estudiante.', 'peru-ubigeo-checkout' ), 'error' );
            return;
        }
        if ( $nivel !== '' && $grado !== '' && isset( $allowed[ $nivel ] ) && ! in_array( $grado, $allowed[ $nivel ], true ) ) {
            wc_add_notice( __( 'El grado no corresponde al nivel seleccionado.', 'peru-ubigeo-checkout' ), 'error' );
        }
    }

    /**
     * Indica si el carrito actual contiene únicamente productos virtuales o
     * descargables (ej. libros virtuales de la feria escolar).
     *
     * @return bool
     */
    public function is_virtual_checkout() {
        if ( ! function_exists( 'WC' ) || ! WC() || ! WC()->cart ) {
            return false;
        }
        if ( WC()->cart->is_empty() ) {
            return false;
        }

        // El plugin Pines Virtuales es el dueño de la regla de libros digitales.
        if ( function_exists( 'pv_cart_is_digital_only' ) ) {
            return (bool) pv_cart_is_digital_only();
        }

        // Fallback: categoría plataformas-digitales o producto virtual/descargable.
        foreach ( WC()->cart->get_cart() as $item ) {
            if ( ! is_array( $item ) ) {
                return false;
            }
            // Los items de la feria escolar ya representan un producto virtual.
            if ( ! empty( $item['feria_paquete_id'] ) ) {
                continue;
            }
            $product = ! empty( $item['variation_id'] )
                ? wc_get_product( (int) $item['variation_id'] )
                : ( ! empty( $item['product_id'] ) ? wc_get_product( (int) $item['product_id'] ) : null );
            if ( ! $product instanceof WC_Product ) {
                return false;
            }
            $product_id = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
            $is_digital_cat = has_term( 'plataformas-digitales', 'product_cat', $product_id );
            if ( $is_digital_cat || $product->is_virtual() || $product->is_downloadable() ) {
                continue;
            }
            return false;
        }
        return true;
    }

    /**
     * Fuerza que un carrito 100% digital no requiera envío.
     *
     * @param bool $needs Valor actual.
     * @return bool
     */
    public function filter_cart_needs_shipping( $needs ) {
        return $this->is_virtual_checkout() ? false : $needs;
    }

    /**
     * Quita el tipo de entrega y todos los datos de envío cuando el carrito
     * corresponde a libros virtuales (checkout sin envío).
     *
     * @param array $fields Campos de checkout.
     * @return array
     */
    public function remove_shipping_fields_virtual( $fields ) {
        if ( ! $this->is_virtual_checkout() ) {
            return $fields;
        }
        // Libros virtuales: no hay envío ni tipo de entrega.
        unset( $fields['shipping'] );
        $config = self::get_config();
        $remove = array( 'billing_puc_tipo_entrega', 'shipping_puc_tipo_entrega' );
        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['delivery_only'] ) ) {
                $remove[] = 'billing_puc_' . $key;
                $remove[] = 'shipping_puc_' . $key;
            }
        }
        foreach ( array( 'billing', 'shipping' ) as $section ) {
            if ( ! isset( $fields[ $section ] ) || ! is_array( $fields[ $section ] ) ) {
                continue;
            }
            foreach ( $remove as $key ) {
                if ( isset( $fields[ $section ][ $key ] ) ) {
                    unset( $fields[ $section ][ $key ] );
                }
            }
        }
        return $fields;
    }

    private function validate_email_match( $config, $is_delivery ) {
        if ( empty( $config['repite_correo'] ) || empty( $config['repite_correo']['visible'] ) ) {
            return;
        }
        if ( ! empty( $config['repite_correo']['delivery_only'] ) && ! $is_delivery ) {
            return;
        }

        $repeat = '';
        foreach ( array( 'billing_puc_repite_correo', 'peru_checkout/repite_correo' ) as $pk ) {
            if ( isset( $_POST[ $pk ] ) ) {
                $repeat = sanitize_email( wp_unslash( $_POST[ $pk ] ) );
                break;
            }
        }

        $email = '';
        foreach ( array( 'billing_email', 'email' ) as $pk ) {
            if ( isset( $_POST[ $pk ] ) && $_POST[ $pk ] !== '' ) {
                $email = sanitize_email( wp_unslash( $_POST[ $pk ] ) );
                break;
            }
        }
        if ( $email === '' && WC()->customer ) {
            $email = sanitize_email( (string) WC()->customer->get_billing_email() );
        }

        if ( $repeat === '' ) {
            if ( ! empty( $config['repite_correo']['required'] ) ) {
                // El error de requerido ya lo muestra el bucle principal.
            }
            return;
        }
        if ( strtolower( trim( $repeat ) ) !== strtolower( trim( $email ) ) ) {
            wc_add_notice( __( 'Los correos electrónicos no coinciden. Verifica "Correo" y "Repite Correo".', 'peru-ubigeo-checkout' ), 'error' );
        }
    }

    public function save_order_meta( $order_id, $posted ) {
        $order = wc_get_order( $order_id );
        if ( ! $order ) {
            return;
        }
        $config = self::get_config();
        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['native'] ) ) {
                continue;
            }
            if ( empty( $cfg['visible'] ) ) {
                continue;
            }
            $val = '';
            // El campo puede estar en facturación, envío o Blocks.
            foreach ( array( 'billing_puc_' . $key, 'shipping_puc_' . $key, 'peru_checkout/' . $key ) as $fk ) {
                if ( isset( $_POST[ $fk ] ) && $_POST[ $fk ] !== '' ) {
                    $val = sanitize_text_field( wp_unslash( $_POST[ $fk ] ) );
                    break;
                }
            }
            // Las provincias se guardan como region|provincia; en el pedido
            // guardamos solo la provincia para que se lea limpio.
            if ( $val !== '' && 'ubigeo_provincia' === $cfg['type'] && strpos( $val, '|' ) !== false ) {
                $parts = explode( '|', $val, 2 );
                $val = isset( $parts[1] ) ? $parts[1] : $val;
            }
            if ( $val !== '' ) {
                $order->update_meta_data( '_puc_' . $key, $val );
            }
        }
        $order->save();
    }

    public function show_in_admin( $order ) {
        $config = self::get_config();
        $lines = array();
        foreach ( $config as $key => $cfg ) {
            if ( ! empty( $cfg['native'] ) ) {
                continue;
            }
            if ( empty( $cfg['visible'] ) ) {
                continue;
            }
            $val = $order->get_meta( '_puc_' . $key );
            if ( $val ) {
                $lines[] = $cfg['label'] . ': ' . $val;
            }
        }
        $delivery_cost = $order->get_meta( '_puc_delivery_cost' );
        if ( $delivery_cost !== '' && $delivery_cost !== false ) {
            $lines[] = 'Costo delivery: S/ ' . number_format( (float) $delivery_cost, 2 );
        }
        if ( $lines ) {
            echo '<p><strong>Datos checkout:</strong><br>' . esc_html( implode( ' | ', $lines ) ) . '</p>';
        }
    }

    private function get_posted_delivery_data() {
        $data = array(
            'tipo_entrega' => '',
            'region'       => '',
            'provincia'    => '',
            'distrito'     => '',
        );
        $map = array(
            'tipo_entrega' => array( 'billing_puc_tipo_entrega', 'shipping_puc_tipo_entrega', 'peru_checkout/tipo_entrega' ),
            'region'       => array( 'billing_puc_region_entrega', 'shipping_puc_region_entrega', 'peru_checkout/region_entrega' ),
            'provincia'    => array( 'billing_puc_provincia_entrega', 'shipping_puc_provincia_entrega', 'peru_checkout/provincia_entrega' ),
            'distrito'     => array( 'billing_puc_distrito_entrega', 'shipping_puc_distrito_entrega', 'peru_checkout/distrito_entrega' ),
        );

        $post_data = array();
        if ( isset( $_POST['post_data'] ) ) {
            parse_str( wp_unslash( $_POST['post_data'] ), $post_data );
        }

        foreach ( $map as $k => $keys ) {
            foreach ( $keys as $pk ) {
                if ( isset( $_POST[ $pk ] ) && $_POST[ $pk ] !== '' ) {
                    $data[ $k ] = sanitize_text_field( wp_unslash( $_POST[ $pk ] ) );
                    break;
                }
                if ( isset( $post_data[ $pk ] ) && $post_data[ $pk ] !== '' ) {
                    $data[ $k ] = sanitize_text_field( wp_unslash( $post_data[ $pk ] ) );
                    break;
                }
            }
        }

        // Región / Provincia combinados (Región - Provincia).
        $combined = '';
        foreach ( array( 'billing_puc_region_provincia', 'shipping_puc_region_provincia', 'peru_checkout/region_provincia' ) as $pk ) {
            if ( isset( $_POST[ $pk ] ) && $_POST[ $pk ] !== '' ) {
                $combined = sanitize_text_field( wp_unslash( $_POST[ $pk ] ) );
                break;
            }
            if ( isset( $post_data[ $pk ] ) && $post_data[ $pk ] !== '' ) {
                $combined = sanitize_text_field( wp_unslash( $post_data[ $pk ] ) );
                break;
            }
        }
        if ( $combined !== '' ) {
            $cparts = explode( '|', $combined, 2 );
            $data['region'] = $cparts[0];
            $data['provincia'] = isset( $cparts[1] ) ? $cparts[1] : '';
        }

        if ( WC()->session ) {
            if ( $data['tipo_entrega'] === '' ) {
                $data['tipo_entrega'] = (string) WC()->session->get( 'puc_tipo_entrega', '' );
            }
            if ( $data['region'] === '' ) {
                $data['region'] = (string) WC()->session->get( 'puc_region_entrega', '' );
            }
            if ( $data['provincia'] === '' ) {
                $data['provincia'] = (string) WC()->session->get( 'puc_provincia_entrega', '' );
            }
            if ( $data['distrito'] === '' ) {
                $data['distrito'] = (string) WC()->session->get( 'puc_distrito_entrega', '' );
            }
        }

        if ( WC()->session ) {
            WC()->session->set( 'puc_tipo_entrega', $data['tipo_entrega'] );
            WC()->session->set( 'puc_region_entrega', $data['region'] );
            WC()->session->set( 'puc_provincia_entrega', $data['provincia'] );
            WC()->session->set( 'puc_distrito_entrega', $data['distrito'] );
        }

        return $data;
    }

    public function apply_delivery_fee( $cart ) {
        if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
            return;
        }
        if ( ! $cart || $cart->is_empty() ) {
            return;
        }
        if ( $this->is_virtual_checkout() ) {
            return;
        }

        $d = $this->get_posted_delivery_data();
        if ( $d['tipo_entrega'] !== 'Delivery' ) {
            return;
        }
        if ( $d['region'] === '' || $d['provincia'] === '' || $d['distrito'] === '' ) {
            return;
        }

        $cost = Peru_Ubigeo_DB::get_delivery_cost( $d['region'], $d['provincia'], $d['distrito'] );
        if ( $cost === null ) {
            return;
        }

        $label = sprintf( 'Costo de envío (%s)', $d['distrito'] );
        $cart->add_fee( $label, (float) $cost, false );
    }

    public function save_delivery_fee_meta( $order, $data ) {
        if ( $this->is_virtual_checkout() ) {
            return;
        }
        $d = $this->get_posted_delivery_data();
        if ( $d['tipo_entrega'] === 'Delivery' && $d['region'] && $d['provincia'] && $d['distrito'] ) {
            $cost = Peru_Ubigeo_DB::get_delivery_cost( $d['region'], $d['provincia'], $d['distrito'] );
            if ( $cost !== null ) {
                $order->update_meta_data( '_puc_delivery_cost', $cost );
                $order->update_meta_data( '_puc_delivery_zone', $d['region'] . ' / ' . $d['provincia'] . ' / ' . $d['distrito'] );
            }
        }
    }
}

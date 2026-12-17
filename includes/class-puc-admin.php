<?php
class Peru_Ubigeo_Admin {

    private static $instance = null;

    public static function instance() {
        if ( self::$instance === null ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue' ) );
        add_action( 'admin_post_puc_import_csv', array( $this, 'handle_import' ) );
        add_action( 'admin_post_puc_import_delivery_csv', array( $this, 'handle_import_delivery_csv' ) );
        add_action( 'admin_post_puc_save_delivery_prices', array( $this, 'handle_save_delivery_prices' ) );
        add_action( 'admin_post_puc_export_delivery_csv', array( $this, 'handle_export_delivery_csv' ) );
        add_action( 'admin_post_puc_clear_data', array( $this, 'handle_clear' ) );
        add_action( 'admin_post_puc_save_fields', array( $this, 'handle_save_fields' ) );
        add_action( 'admin_post_puc_reset_fields', array( $this, 'handle_reset_fields' ) );
    }

    public function add_menu() {
        add_menu_page(
            'CheckoutHub',
            'CheckoutHub',
            'manage_woocommerce',
            'peru-ubigeo',
            array( $this, 'render_editor_page' ),
            'dashicons-edit',
            56
        );
        add_submenu_page(
            'peru-ubigeo',
            'Diagnóstico',
            'Diagnóstico',
            'manage_woocommerce',
            'peru-ubigeo-diagnostico',
            array( $this, 'render_diagnostico_page' )
        );
        add_submenu_page(
            'peru-ubigeo',
            'Cargar Regiones con Distritos',
            'Cargar Regiones con Distritos',
            'manage_woocommerce',
            'peru-ubigeo-regiones',
            array( $this, 'render_regiones_page' )
        );
        add_submenu_page(
            'peru-ubigeo',
            'Delivery con Precios',
            'Delivery con Precios',
            'manage_woocommerce',
            'peru-ubigeo-delivery',
            array( $this, 'render_delivery_page' )
        );
        add_submenu_page(
            'peru-ubigeo',
            'Configuración',
            'Configuración',
            'manage_woocommerce',
            'peru-ubigeo-config',
            array( $this, 'render_config_page' )
        );
    }

    public function enqueue( $hook ) {
        $allowed = array(
            'toplevel_page_peru-ubigeo',
            'peru-ubigeo_page_peru-ubigeo-diagnostico',
            'peru-ubigeo_page_peru-ubigeo-regiones',
            'peru-ubigeo_page_peru-ubigeo-delivery',
            'peru-ubigeo_page_peru-ubigeo-config',
        );
        if ( ! in_array( $hook, $allowed, true ) ) {
            return;
        }
        wp_enqueue_style( 'puc-admin', PUC_PLUGIN_URL . 'assets/css/ubigeo.css', array(), PUC_VERSION );
        wp_enqueue_script( 'jquery-ui-sortable' );
        wp_enqueue_script( 'puc-admin', PUC_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), PUC_VERSION, true );
    }

    /**
     * Cabecera común del plugin: banner oscuro con logo, nombre, descripción
     * y versión, más la barra de pestañas que navega entre las pantallas.
     *
     * @param string $active Clave de la pestaña activa.
     */
    private function render_header( $active ) {
        $tabs = array(
            'editor'      => array( 'label' => 'Campos',         'url' => admin_url( 'admin.php?page=peru-ubigeo' ) ),
            'ubigeo'      => array( 'label' => 'UBIGEO',         'url' => admin_url( 'admin.php?page=peru-ubigeo-regiones' ) ),
            'delivery'    => array( 'label' => 'Delivery',       'url' => admin_url( 'admin.php?page=peru-ubigeo-delivery' ) ),
            'diagnostico' => array( 'label' => 'Diagnóstico',    'url' => admin_url( 'admin.php?page=peru-ubigeo-diagnostico' ) ),
            'config'      => array( 'label' => 'Configuración',  'url' => admin_url( 'admin.php?page=peru-ubigeo-config' ) ),
        );
        $logo = PUC_PLUGIN_URL . 'assets/img/checkouthub-logo.png';
        ?>
        <div class="puc-header">
            <div class="puc-header-top">
                <div class="puc-brand">
                    <div class="puc-logo-card">
                        <img src="<?php echo esc_url( $logo ); ?>" alt="CheckoutHub" />
                    </div>
                    <div class="puc-header-text">
                        <h1>CheckoutHub</h1>
                    </div>
                </div>
            </div>
            <div class="puc-version">v<?php echo esc_html( PUC_VERSION ); ?> · creado por <strong>mayquiperu</strong></div>
            <p class="puc-header-lead">Editor de campos de finalizar compra para Perú: UBIGEO Región → Provincia → Distrito, tarifas de delivery por distrito, datos de colegio y estudiante. Compatible con checkout Classic y Blocks.</p>
        </div>
        <div class="puc-tabs">
            <?php foreach ( $tabs as $key => $tab ) : ?>
                <a class="puc-tab <?php echo $key === $active ? 'is-active' : ''; ?>"
                   href="<?php echo esc_url( $tab['url'] ); ?>"><?php echo esc_html( $tab['label'] ); ?></a>
            <?php endforeach; ?>
        </div>
        <?php
    }

    private function get_field_sections() {
        $config = Peru_Ubigeo_Checkout_Fields::get_config();
        $items = array();
        foreach ( $config as $key => $cfg ) {
            if ( ! is_array( $cfg ) ) {
                continue;
            }
            $items[] = array( 'key' => $key, 'cfg' => $cfg );
        }
        // Lista única ordenada por prioridad (el drag & drop define el orden final al guardar).
        usort(
            $items,
            function ( $a, $b ) {
                return (int) $a['cfg']['priority'] - (int) $b['cfg']['priority'];
            }
        );
        return $items;
    }

    public function render_diagnostico_page() {
        $count = Peru_Ubigeo_DB::count_rows();
        $message = isset( $_GET['puc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_msg'] ) ) : '';
        $checkout_page_id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( 'checkout' ) : 0;
        $is_blocks = false;
        if ( $checkout_page_id > 0 ) {
            $content = get_post_field( 'post_content', $checkout_page_id );
            if ( has_block( 'woocommerce/checkout', $checkout_page_id ) || ( is_string( $content ) && strpos( $content, 'woocommerce/checkout' ) !== false ) ) {
                $is_blocks = true;
            }
        }
        $test_fields = array();
        if ( function_exists( 'WC' ) && WC()->checkout() ) {
            $test_fields = WC()->checkout()->get_checkout_fields();
        }
        $test_billing = isset( $test_fields['billing'] ) ? $test_fields['billing'] : array();
        ?>
        <div class="wrap puc-wrap">
            <?php $this->render_header( 'diagnostico' ); ?>
            <?php if ( $message ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
            <?php endif; ?>

            <?php if ( $is_blocks ) : ?>
                <div class="notice notice-warning">
                    <p><strong>Tu página de checkout usa el bloque de WooCommerce (Blocks).</strong> Este editor aplica al checkout <strong>Classic</strong>. Para usar el editor completo (reordenar, ocultar, renombrar campos nativos), cambia la página de Checkout al shortcode <code>[woocommerce_checkout]</code> o desactiva el checkout de Blocks en WooCommerce → Ajustes → Avanzado.</p>
                </div>
            <?php endif; ?>

            <div class="puc-card">
                <h2>Diagnóstico</h2>
                <ul>
                    <li><strong>WooCommerce:</strong> <?php echo defined( 'WC_VERSION' ) ? esc_html( WC_VERSION ) : 'no detectado'; ?></li>
                    <li><strong>Página de checkout:</strong> <?php echo $checkout_page_id > 0 ? esc_html( get_the_title( $checkout_page_id ) . ' (ID ' . $checkout_page_id . ')' ) : 'no asignada'; ?></li>
                    <li><strong>Modo de checkout:</strong> <?php echo $is_blocks ? 'Blocks (bloque de WooCommerce)' : 'Classic (shortcode o plantilla)'; ?></li>
                    <li><strong>Checkout Field Editor activo:</strong> <?php echo ( function_exists( 'is_plugin_active' ) && is_plugin_active( 'woocommerce-checkout-field-editor/woocommerce-checkout-field-editor.php' ) ) || class_exists( 'TH_Checkout_Field_Editor' ) ? 'Sí (puede sobrescribir el orden; desactívalo para probar)' : 'No detectado'; ?></li>
                    <li><strong>Registros UBIGEO:</strong> <?php echo (int) $count; ?></li>
                    <li><strong>Distritos con precio delivery:</strong> <?php echo (int) Peru_Ubigeo_DB::count_with_delivery_price(); ?></li>
                </ul>
            </div>

            <div class="puc-card">
                <h2>Prueba de campos (lo que ve el filtro del plugin)</h2>
                <p>¿Campo <code>billing_puc_tipo_entrega</code> presente? <strong><?php echo isset( $test_billing['billing_puc_tipo_entrega'] ) ? 'Sí' : 'No'; ?></strong></p>
                <p>Prioridad de <code>billing_phone</code>: <strong><?php echo isset( $test_billing['billing_phone']['priority'] ) ? esc_html( $test_billing['billing_phone']['priority'] ) : 'no encontrado'; ?></strong></p>
                <p>Orden actual de Facturación según el plugin:</p>
                <ol>
                    <?php foreach ( $test_billing as $fk => $ff ) : ?>
                        <li><code><?php echo esc_html( $fk ); ?></code> — prioridad <?php echo isset( $ff['priority'] ) ? esc_html( $ff['priority'] ) : '?'; ?></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </div>
        <?php
    }

    public function render_regiones_page() {
        $count = Peru_Ubigeo_DB::count_rows();
        $message = isset( $_GET['puc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_msg'] ) ) : '';
        ?>
        <div class="wrap puc-wrap">
            <?php $this->render_header( 'ubigeo' ); ?>
            <?php if ( $message ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
            <?php endif; ?>

            <div class="puc-card">
                <h2>Distritos (UBIGEO)</h2>
                <p>Registros en BD: <strong><?php echo (int) $count; ?></strong></p>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="display:inline-block;margin-right:10px;">
                    <?php wp_nonce_field( 'puc_import_csv' ); ?>
                    <input type="hidden" name="action" value="puc_import_csv" />
                    <input type="file" name="puc_csv" accept=".csv,text/csv" required />
                    <button type="submit" class="button button-primary">Importar CSV</button>
                </form>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('¿Borrar todos los distritos?');" style="display:inline-block;">
                    <?php wp_nonce_field( 'puc_clear_data' ); ?>
                    <input type="hidden" name="action" value="puc_clear_data" />
                    <button type="submit" class="button button-secondary">Vaciar tabla</button>
                </form>
                <p class="description" style="margin-top:10px;">Formato: <code>region,provincia,distrito</code>.</p>
            </div>
        </div>
        <?php
    }

    public function render_editor_page() {
        $message = isset( $_GET['puc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_msg'] ) ) : '';
        $all_items = $this->get_field_sections();
        ?>
        <div class="wrap puc-wrap">
            <?php $this->render_header( 'editor' ); ?>
            <?php if ( $message ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'puc_save_fields' ); ?>
                <input type="hidden" name="action" value="puc_save_fields" />

                <div class="notice notice-info inline">
                    <p><strong>Importante:</strong> "Teléfono" aparece en <strong>Facturación</strong> y en <strong>Envío</strong>. El que se muestra en el checkout es el de <strong>Facturación</strong> (billing). Mueve ese, no el de Envío.</p>
                </div>

                <div class="puc-card">
                    <h2>Campos del checkout</h2>
                    <p class="description">Lista única para Facturación y Envío. Arrastra las filas para reordenar. Los campos nativos de WooCommerce no se pueden eliminar, solo ocultar.</p>
                    <p class="description"><strong>Para poner dos campos al costado:</strong> al primero ponle <code>form-row-first</code> y al siguiente <code>form-row-last</code> (deben quedar consecutivos en Prioridad). Para ancho completo usa <code>form-row-wide</code>. El plugin corrige automáticamente clases de ancho contradictorias.</p>
                    <table class="widefat puc-fields-table" data-section="todos">
                        <thead>
                            <tr>
                                <th style="width:30px;"></th>
                                <th>ID</th>
                                <th>Label</th>
                                <th>Placeholder</th>
                                <th>Tipo</th>
                                <th>Req.</th>
                                <th>Visible</th>
                                <th>Prioridad</th>
                                <th>Clase CSS</th>
                                <th>Opciones (select/radio)</th>
                                <th>Solo Delivery</th>
                                <th>Eliminar</th>
                            </tr>
                        </thead>
                        <tbody class="puc-sortable">
                            <?php
                            foreach ( $all_items as $item ) {
                                $this->render_field_row( $item['key'], $item['cfg'] );
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="puc-card">
                    <h2>Añadir campo personalizado</h2>
                    <p class="description">Completa los datos. El <strong>ID</strong> es el identificador interno: sin espacios ni mayúsculas (ej. <code>nombre_colegio</code>).</p>
                    <div class="puc-grid">
                        <div class="puc-field-box">
                            <label for="puc-new-id">ID (slug)</label>
                            <input type="text" id="puc-new-id" name="new[id]" placeholder="ej. talla" class="regular-text" />
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-label">Label</label>
                            <input type="text" id="puc-new-label" name="new[label]" placeholder="Nombre visible en el checkout" class="regular-text" />
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-type">Tipo</label>
                            <select name="new[type]" id="puc-new-type">
                                <option value="text">Texto</option>
                                <option value="email">Email</option>
                                <option value="textarea">Textarea</option>
                                <option value="select">Select</option>
                                <option value="checkbox">Checkbox</option>
                                <option value="ubigeo_region">UBIGEO Región</option>
                                <option value="ubigeo_provincia">UBIGEO Provincia</option>
                                <option value="ubigeo_distrito">UBIGEO Distrito</option>
                                <option value="ubigeo_regp">UBIGEO Región / Provincia</option>
                            </select>
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-section">Sección</label>
                            <select name="new[section]" id="puc-new-section">
                                <option value="billing">Facturación</option>
                                <option value="shipping">Envío</option>
                            </select>
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-options">Opciones (una por línea)</label>
                            <textarea name="new[options]" id="puc-new-options" placeholder="Solo para tipo Select" rows="4"></textarea>
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-placeholder">Placeholder</label>
                            <input type="text" id="puc-new-placeholder" name="new[placeholder]" placeholder="Texto de ayuda" />
                            <label for="puc-new-class" style="display:block;margin-top:12px;">Clase CSS</label>
                            <input type="text" id="puc-new-class" name="new[class]" placeholder="ej. form-row-first" />
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-new-priority">Prioridad</label>
                            <input type="number" id="puc-new-priority" name="new[priority]" value="99" min="0" />
                        </div>
                        <div class="puc-field-box puc-field-box--checks">
                            <div class="puc-option">
                                <input type="checkbox" id="puc-new-required" name="new[required]" value="1" />
                                <label class="puc-option-text" for="puc-new-required">
                                    <strong>Obligatorio</strong>
                                    <span>El cliente no podrá finalizar sin completarlo.</span>
                                </label>
                            </div>
                            <div class="puc-option">
                                <input type="checkbox" id="puc-new-delivery" name="new[delivery_only]" value="1" />
                                <label class="puc-option-text" for="puc-new-delivery">
                                    <strong>Solo Delivery</strong>
                                    <span>Se oculta cuando el cliente elige «Recojo en tienda».</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <p><button type="submit" class="button button-primary button-large">Guardar cambios</button></p>
            </form>
        </div>
        <?php
    }

    public function render_config_page() {
        $message = isset( $_GET['puc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_msg'] ) ) : '';
        ?>
        <div class="wrap puc-wrap">
            <?php $this->render_header( 'config' ); ?>
            <?php if ( $message ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
            <?php endif; ?>

            <div class="puc-card">
                <h2>Restaurar configuración</h2>
                <p>Si los campos del checkout desaparecieron o algo quedó mal, restaura los campos por defecto de WooCommerce + los campos personalizados del plugin.</p>
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('¿Restaurar todos los campos por defecto? Se perderán tus cambios de labels/orden.');">
                    <?php wp_nonce_field( 'puc_reset_fields' ); ?>
                    <input type="hidden" name="action" value="puc_reset_fields" />
                    <button type="submit" class="button button-secondary">Restaurar campos por defecto</button>
                </form>
            </div>
        </div>
        <?php
    }

    public function render_delivery_page() {
        $count = Peru_Ubigeo_DB::count_rows();
        $count_prices = Peru_Ubigeo_DB::count_with_delivery_price();
        $message = isset( $_GET['puc_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_msg'] ) ) : '';

        $d_region    = isset( $_GET['puc_d_region'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_d_region'] ) ) : '';
        $d_provincia = isset( $_GET['puc_d_provincia'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_d_provincia'] ) ) : '';
        $d_search    = isset( $_GET['puc_d_search'] ) ? sanitize_text_field( wp_unslash( $_GET['puc_d_search'] ) ) : '';
        $d_with_price = ! empty( $_GET['puc_d_with_price'] );
        $d_page      = isset( $_GET['puc_d_page'] ) ? max( 1, absint( $_GET['puc_d_page'] ) ) : 1;
        $d_per_page  = 50;
        $d_args      = array(
            'region'     => $d_region,
            'provincia'  => $d_provincia,
            'search'     => $d_search,
            'with_price' => $d_with_price,
            'paged'      => $d_page,
            'per_page'   => $d_per_page,
        );
        $d_total = Peru_Ubigeo_DB::count_districts_filtered( $d_args );
        $d_rows  = Peru_Ubigeo_DB::get_districts( $d_args );
        $d_pages = max( 1, (int) ceil( $d_total / $d_per_page ) );
        $d_regions = peru_ubigeo_get_regiones();
        $d_provincias = $d_region ? peru_ubigeo_get_provincias( $d_region ) : array();
        ?>
        <div class="wrap puc-wrap">
            <?php $this->render_header( 'delivery' ); ?>
            <?php if ( $message ) : ?>
                <div class="notice notice-success is-dismissible"><p><?php echo esc_html( $message ); ?></p></div>
            <?php endif; ?>

            <div class="puc-card" id="puc-delivery-tarifas">
                <p>Asigna un precio de envío a cada distrito. Cuando el cliente elija <strong>Delivery</strong> y seleccione su distrito, el costo se agregará automáticamente al checkout.</p>
                <p>Distritos con precio: <strong><?php echo (int) $count_prices; ?></strong> / <?php echo (int) $count; ?></p>

                <div class="puc-grid puc-grid--2 puc-import-boxes">
                    <div class="puc-field-box">
                        <h3>Subir CSV de precios</h3>
                        <p class="description">Formato: <code>region,provincia,distrito,precio</code>. Si el distrito existe, actualiza su precio; si no existe, lo crea.</p>
                        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data">
                            <?php wp_nonce_field( 'puc_import_delivery_csv' ); ?>
                            <input type="hidden" name="action" value="puc_import_delivery_csv" />
                            <input type="file" name="puc_delivery_csv" accept=".csv,text/csv" required />
                            <button type="submit" class="button button-primary">Importar precios</button>
                        </form>
                    </div>

                    <div class="puc-field-box">
                        <h3>Descargar CSV</h3>
                        <p class="description">Descarga todos los distritos con su precio actual.</p>
                        <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                            <?php wp_nonce_field( 'puc_export_delivery_csv' ); ?>
                            <input type="hidden" name="action" value="puc_export_delivery_csv" />
                            <button type="submit" class="button">Descargar CSV</button>
                        </form>
                    </div>
                </div>

                <hr>

                <form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" class="puc-filter-form">
                    <input type="hidden" name="page" value="peru-ubigeo-delivery" />
                    <div class="puc-grid puc-grid--4">
                        <div class="puc-field-box">
                            <label for="puc-d-region">Región</label>
                            <select name="puc_d_region" id="puc-d-region">
                                <option value="">Todas</option>
                                <?php foreach ( $d_regions as $r ) : ?>
                                    <option value="<?php echo esc_attr( $r ); ?>" <?php selected( $d_region, $r ); ?>><?php echo esc_html( $r ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-d-provincia">Provincia</label>
                            <select name="puc_d_provincia" id="puc-d-provincia">
                                <option value="">Todas</option>
                                <?php foreach ( $d_provincias as $p ) : ?>
                                    <option value="<?php echo esc_attr( $p ); ?>" <?php selected( $d_provincia, $p ); ?>><?php echo esc_html( $p ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="puc-field-box">
                            <label for="puc-d-search">Buscar</label>
                            <input type="search" id="puc-d-search" name="puc_d_search" value="<?php echo esc_attr( $d_search ); ?>" placeholder="Distrito, provincia..." />
                        </div>
                        <div class="puc-field-box puc-field-box--check">
                            <label>&nbsp;</label>
                            <label class="puc-check-inline"><input type="checkbox" name="puc_d_with_price" value="1" <?php checked( $d_with_price ); ?> /> Solo con precio</label>
                        </div>
                    </div>
                    <div class="puc-form-actions">
                        <button type="submit" class="button button-primary">Filtrar</button>
                        <a href="<?php echo esc_url( admin_url( 'admin.php?page=peru-ubigeo-delivery' ) ); ?>" class="button">Limpiar</a>
                    </div>
                </form>

                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                    <?php wp_nonce_field( 'puc_save_delivery_prices' ); ?>
                    <input type="hidden" name="action" value="puc_save_delivery_prices" />
                    <input type="hidden" name="puc_d_region" value="<?php echo esc_attr( $d_region ); ?>" />
                    <input type="hidden" name="puc_d_provincia" value="<?php echo esc_attr( $d_provincia ); ?>" />
                    <input type="hidden" name="puc_d_search" value="<?php echo esc_attr( $d_search ); ?>" />
                    <input type="hidden" name="puc_d_page" value="<?php echo esc_attr( $d_page ); ?>" />
                    <input type="hidden" name="puc_d_with_price" value="<?php echo $d_with_price ? '1' : ''; ?>" />

                    <p class="description">Mostrando <?php echo (int) count( $d_rows ); ?> de <?php echo (int) $d_total; ?> distritos. Escribe el precio y guarda. Deja vacío para quitar el precio.</p>
                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th>Región</th>
                                <th>Provincia</th>
                                <th>Distrito</th>
                                <th style="width:160px;">Precio delivery (S/)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ( empty( $d_rows ) ) : ?>
                                <tr><td colspan="4">No hay distritos para mostrar. Importa el CSV de UBIGEO primero.</td></tr>
                            <?php else : ?>
                                <?php foreach ( $d_rows as $dr ) : ?>
                                    <tr>
                                        <td><?php echo esc_html( $dr->region ); ?></td>
                                        <td><?php echo esc_html( $dr->provincia ); ?></td>
                                        <td><?php echo esc_html( $dr->distrito ); ?></td>
                                        <td>
                                            <input type="number" step="0.01" min="0" name="prices[<?php echo (int) $dr->id; ?>]" value="<?php echo $dr->costo_delivery !== null ? esc_attr( number_format( (float) $dr->costo_delivery, 2, '.', '' ) ) : ''; ?>" placeholder="Sin precio" style="width:120px;" />
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <p style="margin-top:10px;">
                        <button type="submit" class="button button-primary">Guardar precios</button>
                    </p>
                </form>

                <?php if ( $d_pages > 1 ) : ?>
                    <div class="tablenav"><div class="tablenav-pages">
                        <?php
                        $base_url = admin_url( 'admin.php?page=peru-ubigeo-delivery' );
                        $common = array_filter( array(
                            'puc_d_region' => $d_region,
                            'puc_d_provincia' => $d_provincia,
                            'puc_d_search' => $d_search,
                            'puc_d_with_price' => $d_with_price ? '1' : '',
                        ) );
                        for ( $p = 1; $p <= $d_pages; $p++ ) :
                            $url = add_query_arg( array_merge( $common, array( 'puc_d_page' => $p ) ), $base_url );
                            if ( $p === $d_page ) :
                                echo '<span class="button button-primary" style="margin-right:2px;">' . (int) $p . '</span>';
                            else :
                                echo '<a class="button" style="margin-right:2px;" href="' . esc_url( $url ) . '">' . (int) $p . '</a>';
                            endif;
                        endfor;
                        ?>
                    </div></div>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    private function render_field_row( $key, $cfg ) {
        $type = isset( $cfg['type'] ) ? $cfg['type'] : 'text';
        $options_text = '';
        if ( isset( $cfg['options'] ) && is_array( $cfg['options'] ) ) {
            // Options may be assoc (value=>label) or list.
            $vals = array();
            foreach ( $cfg['options'] as $v => $l ) {
                if ( is_int( $v ) ) {
                    $vals[] = $l;
                } else {
                    $vals[] = $v;
                }
            }
            $options_text = implode( "\n", $vals );
        }
        $class = isset( $cfg['class'] ) ? $cfg['class'] : '';
        if ( is_array( $class ) ) {
            $class = implode( ' ', $class );
        }
        $native = ! empty( $cfg['native'] );
        ?>
        <tr class="puc-field-row" data-id="<?php echo esc_attr( $key ); ?>">
            <td class="puc-handle" style="cursor:move;text-align:center;">☰</td>
            <td>
                <code><?php echo esc_html( $key ); ?></code>
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][id]" value="<?php echo esc_attr( $key ); ?>" />
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][native]" value="<?php echo $native ? '1' : '0'; ?>" />
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][custom]" value="<?php echo ! empty( $cfg['custom'] ) ? '1' : '0'; ?>" />
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][section]" value="<?php echo esc_attr( $cfg['section'] ); ?>" />
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][group]" value="<?php echo esc_attr( isset( $cfg['group'] ) ? $cfg['group'] : '' ); ?>" />
                <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][digital_only]" value="<?php echo ! empty( $cfg['digital_only'] ) ? '1' : '0'; ?>" />
            </td>
            <td><input type="text" name="fields[<?php echo esc_attr( $key ); ?>][label]" value="<?php echo esc_attr( $cfg['label'] ); ?>" style="width:140px;" /></td>
            <td><input type="text" name="fields[<?php echo esc_attr( $key ); ?>][placeholder]" value="<?php echo esc_attr( $cfg['placeholder'] ); ?>" style="width:120px;" /></td>
            <td>
                <?php if ( $native ) : ?>
                    <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][type]" value="<?php echo esc_attr( $type ); ?>" />
                    <code><?php echo esc_html( $type ); ?></code>
                <?php else : ?>
                    <select name="fields[<?php echo esc_attr( $key ); ?>][type]" style="width:130px;">
                        <?php foreach ( array( 'text','email','textarea','select','checkbox','ubigeo_region','ubigeo_provincia','ubigeo_distrito','ubigeo_regp' ) as $t ) : ?>
                            <option value="<?php echo esc_attr( $t ); ?>" <?php selected( $type, $t ); ?>><?php echo esc_html( $t ); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </td>
            <td><input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][required_present]" value="1" /><input type="checkbox" name="fields[<?php echo esc_attr( $key ); ?>][required]" value="1" <?php checked( ! empty( $cfg['required'] ) ); ?> /></td>
            <td><input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][visible_present]" value="1" /><input type="checkbox" name="fields[<?php echo esc_attr( $key ); ?>][visible]" value="1" <?php checked( ! empty( $cfg['visible'] ) ); ?> /></td>
            <td><input type="number" name="fields[<?php echo esc_attr( $key ); ?>][priority]" value="<?php echo esc_attr( $cfg['priority'] ); ?>" style="width:60px;" /></td>
            <td><input type="text" name="fields[<?php echo esc_attr( $key ); ?>][class]" value="<?php echo esc_attr( $class ); ?>" style="width:120px;" /></td>
            <td><textarea name="fields[<?php echo esc_attr( $key ); ?>][options]" rows="2" style="width:140px;"><?php echo esc_textarea( $options_text ); ?></textarea></td>
            <td><input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][delivery_only_present]" value="1" /><input type="checkbox" name="fields[<?php echo esc_attr( $key ); ?>][delivery_only]" value="1" <?php checked( ! empty( $cfg['delivery_only'] ) ); ?> /></td>
            <td>
                <?php if ( ! $native ) : ?>
                    <input type="hidden" name="fields[<?php echo esc_attr( $key ); ?>][delete]" value="0" />
                    <button type="button" class="puc-delete-button" data-key="<?php echo esc_attr( $key ); ?>" title="Eliminar campo">🗑️</button>
                <?php else : ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <?php
    }

    public function handle_import() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_import_csv' );
        if ( empty( $_FILES['puc_csv'] ) ) {
            wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( 'No se subió archivo.' ) ) );
            exit;
        }
        $file = $_FILES['puc_csv'];
        if ( $file['error'] !== UPLOAD_ERR_OK ) {
            wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( 'Error al subir archivo.' ) ) );
            exit;
        }
        $res = Peru_Ubigeo_DB::import_csv( $file['tmp_name'] );
        if ( is_wp_error( $res ) ) {
            wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( $res->get_error_message() ) ) );
            exit;
        }
        $msg = sprintf( 'Importados: %d. Omitidos/duplicados: %d.', $res['imported'], $res['skipped'] );
        wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( $msg ) ) );
        exit;
    }

    public function handle_clear() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_clear_data' );
        Peru_Ubigeo_DB::clear_all();
        wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( 'Datos borrados.' ) ) );
        exit;
    }

    public function handle_save_fields() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_save_fields' );

        $config = Peru_Ubigeo_Checkout_Fields::get_config();
        $input = isset( $_POST['fields'] ) ? (array) $_POST['fields'] : array();

        $new_config = array();
        // Conservar los borrados anteriores: si un campo ya no está en el formulario,
        // su tombstone debe seguir vigente.
        $deleted = (array) get_option( 'puc_deleted_fields', array() );
        // Process existing fields.
        foreach ( $input as $key => $data ) {
            if ( ! is_array( $data ) ) {
                continue;
            }
            // Los campos separados antiguos fueron reemplazados por el campo combinado.
            if ( in_array( $key, array( 'region_entrega', 'provincia_entrega' ), true ) ) {
                $deleted[] = $key;
                continue;
            }
            $cfg = isset( $config[ $key ] ) ? $config[ $key ] : array();
            $native = ! empty( $data['native'] );
            $custom = ! empty( $data['custom'] );
            $section = isset( $data['section'] ) ? sanitize_key( $data['section'] ) : ( isset( $cfg['section'] ) ? $cfg['section'] : 'billing' );
            if ( ! in_array( $section, array( 'billing', 'shipping' ), true ) ) {
                $section = 'billing';
            }
            $type = $native ? ( isset( $cfg['type'] ) ? $cfg['type'] : 'text' ) : ( isset( $data['type'] ) ? sanitize_key( $data['type'] ) : 'text' );
            $options_raw = isset( $data['options'] ) ? $data['options'] : '';
            $options = array();
            if ( is_string( $options_raw ) ) {
                foreach ( preg_split( '/\r\n|\r|\n/', $options_raw ) as $line ) {
                    $line = trim( $line );
                    if ( $line !== '' ) {
                        $options[] = $line;
                    }
                }
            }
            // Preserve native field options always (admin textarea is for custom fields).
            if ( $native ) {
                $options = isset( $cfg['options'] ) && is_array( $cfg['options'] ) ? $cfg['options'] : array();
            }
            // If existing config had assoc options and type select, keep list format (admin edits as list).
            $label = isset( $data['label'] ) ? sanitize_text_field( $data['label'] ) : ( isset( $cfg['label'] ) ? $cfg['label'] : $key );
            $placeholder = isset( $data['placeholder'] ) ? sanitize_text_field( $data['placeholder'] ) : '';
            $class = isset( $data['class'] ) ? sanitize_text_field( $data['class'] ) : '';
            $priority = isset( $data['priority'] ) ? (int) $data['priority'] : ( isset( $cfg['priority'] ) ? (int) $cfg['priority'] : 10 );
            $required = isset( $data['required_present'] ) ? ! empty( $data['required'] ) : ( isset( $cfg['required'] ) ? ! empty( $cfg['required'] ) : false );
            $visible = isset( $data['visible_present'] ) ? ! empty( $data['visible'] ) : ( isset( $cfg['visible'] ) ? ! empty( $cfg['visible'] ) : true );
            $delivery_only = isset( $data['delivery_only_present'] ) ? ! empty( $data['delivery_only'] ) : ( isset( $cfg['delivery_only'] ) ? ! empty( $cfg['delivery_only'] ) : false );
            $digital_only = isset( $data['digital_only'] ) ? ! empty( $data['digital_only'] ) : ( isset( $cfg['digital_only'] ) ? ! empty( $cfg['digital_only'] ) : false );
            $group = isset( $data['group'] ) ? sanitize_key( $data['group'] ) : ( isset( $cfg['group'] ) ? $cfg['group'] : '' );

            if ( $key === '' ) {
                continue;
            }
            // If marked delete and custom, skip.
            if ( ! empty( $data['delete'] ) && $custom ) {
                $deleted[] = $key;
                continue;
            }

            $new_config[ $key ] = array(
                'id' => $key,
                'section' => $section,
                'label' => $label,
                'placeholder' => $placeholder,
                'description' => isset( $cfg['description'] ) ? $cfg['description'] : '',
                'type' => $type,
                'required' => $required,
                'visible' => $visible,
                'priority' => $priority,
                'class' => $class,
                'options' => $options,
                'delivery_only' => $delivery_only,
                'digital_only' => $digital_only,
                'custom' => $custom,
                'native' => $native,
                'group' => $group,
            );
        }

        // Process new field.
        if ( isset( $_POST['new'] ) && is_array( $_POST['new'] ) ) {
            $n = $_POST['new'];
            $nid = isset( $n['id'] ) ? sanitize_key( $n['id'] ) : '';
            if ( $nid !== '' && ! isset( $new_config[ $nid ] ) ) {
                // Si el campo se recrea, se le quita el tombstone.
                $deleted = array_values( array_diff( $deleted, array( $nid ) ) );
                $nsection = isset( $n['section'] ) ? sanitize_key( $n['section'] ) : 'billing';
                if ( ! in_array( $nsection, array( 'billing', 'shipping' ), true ) ) {
                    $nsection = 'billing';
                }
                $ntype = isset( $n['type'] ) ? sanitize_key( $n['type'] ) : 'text';
                $noptions = array();
                if ( isset( $n['options'] ) && is_string( $n['options'] ) ) {
                    foreach ( preg_split( '/\r\n|\r|\n/', $n['options'] ) as $line ) {
                        $line = trim( $line );
                        if ( $line !== '' ) {
                            $noptions[] = $line;
                        }
                    }
                }
                $new_config[ $nid ] = array(
                    'id' => $nid,
                    'section' => $nsection,
                    'label' => isset( $n['label'] ) ? sanitize_text_field( $n['label'] ) : $nid,
                    'placeholder' => isset( $n['placeholder'] ) ? sanitize_text_field( $n['placeholder'] ) : '',
                    'description' => '',
                    'type' => $ntype,
                    'required' => ! empty( $n['required'] ),
                    'visible' => true,
                    'priority' => isset( $n['priority'] ) ? (int) $n['priority'] : 99,
                    'class' => isset( $n['class'] ) ? sanitize_text_field( $n['class'] ) : '',
                    'options' => $noptions,
                    'delivery_only' => ! empty( $n['delivery_only'] ),
                    'digital_only' => false,
                    'custom' => true,
                    'native' => false,
                    'group' => '',
                );
            }
        }

        // Un campo que sigue presente en el formulario ya no debe estar marcado como eliminado.
        if ( ! empty( $new_config ) ) {
            $deleted = array_values( array_diff( $deleted, array_keys( $new_config ) ) );
        }

        // If nothing saved (edge), fall back.
        if ( empty( $new_config ) ) {
            $new_config = Peru_Ubigeo_Checkout_Fields::get_default_config();
        }

        // Guardar el orden real de la lista única (drag & drop): prioridad global secuencial.
        $ids = array_keys( $new_config );
        usort(
            $ids,
            function ( $a, $b ) use ( $new_config ) {
                return (int) $new_config[ $a ]['priority'] - (int) $new_config[ $b ]['priority'];
            }
        );
        $counter = 0;
        foreach ( $ids as $k ) {
            $counter++;
            $new_config[ $k ]['priority'] = $counter * 10;
        }

        update_option( 'puc_fields_config', $new_config );
        update_option( 'puc_deleted_fields', array_values( array_unique( $deleted ) ) );
        wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( 'Configuración guardada.' ) ) );
        exit;
    }

    public function handle_reset_fields() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_reset_fields' );
        delete_option( 'puc_fields_config' );
        delete_option( 'puc_deleted_fields' );
        wp_redirect( admin_url( 'admin.php?page=peru-ubigeo&puc_msg=' . urlencode( 'Campos restaurados por defecto.' ) ) );
        exit;
    }

    public function handle_import_delivery_csv() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_import_delivery_csv' );
        if ( empty( $_FILES['puc_delivery_csv'] ) || $_FILES['puc_delivery_csv']['error'] !== UPLOAD_ERR_OK ) {
            wp_redirect( admin_url( 'admin.php?page=peru-ubigeo-delivery&puc_msg=' . urlencode( 'Error al subir el CSV de precios.' ) ) );
            exit;
        }
        $res = Peru_Ubigeo_DB::import_delivery_csv( $_FILES['puc_delivery_csv']['tmp_name'] );
        if ( is_wp_error( $res ) ) {
            wp_redirect( admin_url( 'admin.php?page=peru-ubigeo-delivery&puc_msg=' . urlencode( $res->get_error_message() ) ) );
            exit;
        }
        $msg = sprintf( 'Precios importados: %d actualizados, %d creados, %d omitidos.', $res['updated'], $res['inserted'], $res['skipped'] );
        wp_redirect( admin_url( 'admin.php?page=peru-ubigeo-delivery&puc_msg=' . urlencode( $msg ) ) );
        exit;
    }

    public function handle_save_delivery_prices() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_save_delivery_prices' );
        $prices = isset( $_POST['prices'] ) && is_array( $_POST['prices'] ) ? $_POST['prices'] : array();
        $saved = 0;
        foreach ( $prices as $id => $price ) {
            $id = absint( $id );
            if ( ! $id ) {
                continue;
            }
            $price = trim( (string) $price );
            Peru_Ubigeo_DB::update_delivery_price( $id, $price === '' ? null : $price );
            $saved++;
        }
        $args = array(
            'page'             => 'peru-ubigeo-delivery',
            'puc_msg'          => sprintf( 'Precios guardados (%d distritos).', $saved ),
            'puc_d_region'     => isset( $_POST['puc_d_region'] ) ? sanitize_text_field( wp_unslash( $_POST['puc_d_region'] ) ) : '',
            'puc_d_provincia'  => isset( $_POST['puc_d_provincia'] ) ? sanitize_text_field( wp_unslash( $_POST['puc_d_provincia'] ) ) : '',
            'puc_d_search'     => isset( $_POST['puc_d_search'] ) ? sanitize_text_field( wp_unslash( $_POST['puc_d_search'] ) ) : '',
            'puc_d_page'       => isset( $_POST['puc_d_page'] ) ? absint( $_POST['puc_d_page'] ) : 1,
            'puc_d_with_price' => ! empty( $_POST['puc_d_with_price'] ) ? '1' : '',
        );
        $url = add_query_arg( array_filter( $args, function ( $v ) { return $v !== '' && $v !== 0; } ), admin_url( 'admin.php' ) );
        wp_redirect( $url );
        exit;
    }

    public function handle_export_delivery_csv() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( 'Sin permisos.' );
        }
        check_admin_referer( 'puc_export_delivery_csv' );
        global $wpdb;
        $rows = $wpdb->get_results( "SELECT region, provincia, distrito, costo_delivery FROM " . PUC_TABLE . " ORDER BY region ASC, provincia ASC, distrito ASC" );
        nocache_headers();
        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=delivery-tarifas-ubigeo.csv' );
        $out = fopen( 'php://output', 'w' );
        fputcsv( $out, array( 'region', 'provincia', 'distrito', 'precio' ) );
        foreach ( $rows as $r ) {
            fputcsv( $out, array( $r->region, $r->provincia, $r->distrito, $r->costo_delivery !== null ? number_format( (float) $r->costo_delivery, 2, '.', '' ) : '' ) );
        }
        fclose( $out );
        exit;
    }
}

![CheckoutHub](assets/img/checkouthub-logo.png)

# CheckoutHub

Plugin para WordPress y WooCommerce que agrega **Región, Provincia y Distrito** (UBIGEO de Perú u otros más) al checkout y expone la lista para que otros plugins la consuman.

## Instalación

1. Descargar el instalador **checkouthub.zip** e instalalo en **Wordpress**.
2. Activa el plugin.
3. Ve a **CheckoutHub** en el menú de administración.
4. Importa tu CSV de distritos (formato `region,provincia,distrito`, UTF-8).

## Importar la lista completa

El plugin incluye `data/sample-ubigeo.csv` (muestra). Para la lista completa:

1. Descarga el UBIGEO oficial (INEI/RENIEC) en CSV. Busca "ubigeo peru csv" o en el portal del INEI.
2. Asegúrate del formato: `region,provincia,distrito` (con encabezado opcional).
3. Súbelo desde **CheckoutHub → Cargar Regiones con Distritos**.

## Qué hace

- Registra los campos `Región`, `Provincia`, `Distrito` en el checkout (compatible con **Classic** y **Blocks** mediante la API de campos adicionales de WooCommerce).
- Cascada por AJAX: al elegir región se cargan provincias; al elegir provincia se cargan distritos.
- Guarda los valores en el pedido (`_puc_region`, `_puc_provincia`, `_puc_distrito`).
- Expone funciones PHP y endpoints REST para que otros plugins (como Checkout Field Editor) consuman la lista.

## Uso con Checkout Field Editor

Este plugin ya añade los campos al checkout. Si quieres que **Checkout Field Editor** los gestione (reordenar, cambiar etiquetas, obligatoriedad):

- Los campos aparecen como campos de checkout estándar registrados por WooCommerce, por lo que Checkout Field Editor puede detectarlos y editarlos.
- La cascada (JS) sigue funcionando porque se basa en los `name` de los selects.

Si prefieres que Checkout Field Editor cree sus propios campos y solo use nuestra lista:

- Usa las funciones PHP `peru_ubigeo_get_field_options('distrito', $provincia)` para poblar un select.
- O los endpoints REST: `/wp-json/peru-ubigeo/v1/regiones`, `/provincias?region=...`, `/distritos?provincia=...`.
- Shortcode: `[peru_ubigeo_selector]`.

## Endpoints REST

- `GET /wp-json/peru-ubigeo/v1/regiones`
- `GET /wp-json/peru-ubigeo/v1/provincias?region=Lima`
- `GET /wp-json/peru-ubigeo/v1/distritos?region=Lima&provincia=Lima`

## Funciones PHP

- `peru_ubigeo_get_regiones()`
- `peru_ubigeo_get_provincias( $region )`
- `peru_ubigeo_get_distritos( $provincia, $region )`
- `peru_ubigeo_get_field_options( 'region'|'provincia'|'distrito', $parent )`

## Tarifas de envío por distrito

Este plugin guarda el distrito en el pedido. Para cobrar delivery por distrito:

- Usa un plugin de tarifas por tabla (Flexible Shipping, Table Rate Shipping) y crea reglas basadas en el campo distrito si el plugin lo soporta.
- O extiende este plugin registrando un método de envío propio que lea `_puc_distrito` y aplique la tarifa de una tabla de precios.

## Requisitos

- WordPress 6.0+
- WooCommerce 8.0+
- PHP 7.4+

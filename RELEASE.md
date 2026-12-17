# Publicar una actualización de CheckoutHub

1. Actualiza la versión en `peru-ubigeo-checkout.php` (header `Version` y constante `PUC_VERSION`).
2. Haz commit y sube la rama `main`.
3. Crea y sube una etiqueta con la misma versión, con una `v` delante:

```bash
git tag v3.2.19
git push origin v3.2.19
```

GitHub Actions creará la release y adjuntará `checkouthub.zip`, cuyo contenido mantiene la carpeta `peru-ubigeo-checkout/` para que WordPress lo instale sobre el mismo plugin sin romper la activación.

El nombre visible del plugin es **CheckoutHub**, aunque la carpeta y el slug siguen siendo `peru-ubigeo-checkout` para no perder la activación ni los ajustes guardados.

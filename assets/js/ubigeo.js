(function () {
    'use strict';

    var REST = (window.pucUbigeo && window.pucUbigeo.restUrl) ? window.pucUbigeo.restUrl : '/wp-json/peru-ubigeo/v1/';
    var I18N = (window.pucUbigeo && window.pucUbigeo.i18n) ? window.pucUbigeo.i18n : {
        selectRegion: 'Selecciona región',
        selectProvincia: 'Selecciona provincia',
        selectDistrito: 'Selecciona distrito'
    };

    // Claves de los campos (sin el prefijo billing_/shipping_/peru_checkout/).
    var KEYS = {
        tipoEntrega: 'tipo_entrega',
        comboEntrega: 'region_provincia',
        regionEntrega: 'region_entrega',
        provinciaEntrega: 'provincia_entrega',
        distritoEntrega: 'distrito_entrega',
        regionColegio: 'region_colegio',
        provinciaColegio: 'provincia_colegio',
        distritoColegio: 'distrito_colegio',
        nivelEstudiante: 'nivel_estudiante',
        gradoEstudiante: 'grado_estudiante'
    };

    var GRADOS_POR_NIVEL = {
        'Inicial': ['3 años', '4 años', '5 años'],
        'Primaria': ['1ero', '2do', '3ero', '4to', '5to', '6to'],
        'Secundaria': ['1ero', '2do', '3ero', '4to', '5to']
    };
    var PREFIXES = ['billing_', 'shipping_', 'peru_checkout/'];

    function fieldName(prefix, key) {
        return prefix === 'peru_checkout/' ? 'peru_checkout/' + key : prefix + 'puc_' + key;
    }

    function prefixOf(name) {
        for (var i = 0; i < PREFIXES.length; i++) {
            if (name.indexOf(PREFIXES[i]) === 0) {
                return PREFIXES[i];
            }
        }
        return '';
    }

    /**
     * Busca el select de un campo. Prioriza el mismo prefijo (billing/shipping/blocks)
     * del campo que cambió, para no llenar el select de la otra sección.
     */
    function findSelect(prefix, key, exact) {
        var p = prefix || 'billing_';
        var el = document.querySelector('select[name="' + fieldName(p, key) + '"]');
        if (el) {
            return el;
        }
        if (exact) {
            return null;
        }
        for (var i = 0; i < PREFIXES.length; i++) {
            if (PREFIXES[i] === p) {
                continue;
            }
            el = document.querySelector('select[name="' + fieldName(PREFIXES[i], key) + '"]');
            if (el) {
                return el;
            }
        }
        return null;
    }

    function fetchJSON(path) {
        return fetch(REST + path, { credentials: 'same-origin' }).then(function (r) {
            return r.json();
        });
    }

    function isLoading(select) {
        return !!(select && select.getAttribute('data-puc-loading') === '1');
    }

    function setLoading(select, loading) {
        if (!select) {
            return;
        }
        if (loading) {
            select.setAttribute('data-puc-loading', '1');
        } else {
            select.removeAttribute('data-puc-loading');
        }
    }

    function bumpToken(select) {
        if (!select) {
            return 0;
        }
        var token = (parseInt(select.getAttribute('data-puc-token') || '0', 10) || 0) + 1;
        select.setAttribute('data-puc-token', String(token));
        return token;
    }

    function tokenOf(select) {
        return select ? (parseInt(select.getAttribute('data-puc-token') || '0', 10) || 0) : 0;
    }

    function fillSelect(select, items, placeholder) {
        if (!select) {
            return;
        }
        var current = select.value;
        select.innerHTML = '';
        var opt = document.createElement('option');
        opt.value = '';
        opt.textContent = placeholder;
        select.appendChild(opt);
        (items || []).forEach(function (item) {
            var o = document.createElement('option');
            if (item && typeof item === 'object') {
                o.value = item.value;
                o.textContent = item.label;
            } else {
                o.value = item;
                o.textContent = item;
            }
            select.appendChild(o);
        });
        if (current) {
            select.value = current;
            if (select.value !== current) {
                select.value = '';
            }
        }
    }

    function triggerUpdate() {
        if (window.jQuery) {
            jQuery(document.body).trigger('update_checkout');
        }
    }

    function syncGradoOptions(nivelSelect, gradoSelect) {
        if (!gradoSelect) {
            return;
        }
        var nivel = nivelSelect ? nivelSelect.value : '';
        var allowed = GRADOS_POR_NIVEL[nivel] || [];
        var current = gradoSelect.value;
        var placeholder = 'Selecciona grado';
        gradoSelect.innerHTML = '';
        var opt = document.createElement('option');
        opt.value = '';
        opt.textContent = placeholder;
        gradoSelect.appendChild(opt);
        allowed.forEach(function (g) {
            var o = document.createElement('option');
            o.value = g;
            o.textContent = g;
            gradoSelect.appendChild(o);
        });
        if (current && allowed.indexOf(current) !== -1) {
            gradoSelect.value = current;
        } else {
            gradoSelect.value = '';
        }
        // Si no hay nivel elegido, mostramos todos los grados posibles.
        if (!nivel) {
            var all = [];
            Object.keys(GRADOS_POR_NIVEL).forEach(function (k) {
                GRADOS_POR_NIVEL[k].forEach(function (g) {
                    if (all.indexOf(g) === -1) {
                        all.push(g);
                    }
                });
            });
            fillSelect(gradoSelect, all, placeholder);
            if (current && all.indexOf(current) !== -1) {
                gradoSelect.value = current;
            }
        }
    }

    function closestFieldContainer(el) {
        var node = el;
        var max = 10;
        while (node && node !== document.body && max-- > 0) {
            if (node.nodeType === 1) {
                var cls = ' ' + (node.className || '') + ' ';
                if (
                    cls.indexOf(' form-row ') !== -1 ||
                    cls.indexOf(' woocommerce-form-row ') !== -1 ||
                    cls.indexOf(' wc-block-components-text-input ') !== -1 ||
                    cls.indexOf(' wc-block-components-select ') !== -1 ||
                    cls.indexOf(' wc-block-components-address-form__field ') !== -1 ||
                    node.hasAttribute('data-puc-field')
                ) {
                    return node;
                }
            }
            node = node.parentElement;
        }
        return (el && el.parentElement) ? el.parentElement : null;
    }

    function markDeliveryWrappers() {
        var fields = document.querySelectorAll('.puc-delivery-only');
        for (var i = 0; i < fields.length; i++) {
            var container = closestFieldContainer(fields[i]);
            if (container && container !== document.body) {
                container.classList.add('puc-delivery-only-wrap');
            }
        }
    }

    function updateRequiredMarker(container, required) {
        var label = container.querySelector('label');
        if (!label) {
            return;
        }
        var optional = label.querySelector('.optional');
        var abbr = label.querySelector('abbr.required');
        if (required) {
            if (optional) {
                optional.parentNode.removeChild(optional);
            }
            if (!abbr) {
                var mark = document.createElement('abbr');
                mark.className = 'required';
                mark.title = 'obligatorio';
                mark.textContent = '*';
                label.appendChild(document.createTextNode(' '));
                label.appendChild(mark);
            }
        } else {
            if (abbr) {
                abbr.parentNode.removeChild(abbr);
            }
            if (!optional) {
                var span = document.createElement('span');
                span.className = 'optional';
                span.textContent = ' (opcional)';
                label.appendChild(span);
            }
        }
    }

    function setRequiredState(container, required) {
        if (!container || !container.classList.contains('puc-required')) {
            return;
        }
        if (required) {
            container.classList.add('validate-required');
        } else {
            container.classList.remove('validate-required');
        }
        var inputs = container.querySelectorAll('input, select, textarea');
        for (var i = 0; i < inputs.length; i++) {
            if (required) {
                inputs[i].setAttribute('required', 'required');
            } else {
                inputs[i].removeAttribute('required');
            }
        }
        updateRequiredMarker(container, required);
    }

    function findTipoEntrega(changedEl) {
        if (changedEl && changedEl.name && changedEl.name.indexOf(KEYS.tipoEntrega) !== -1) {
            return changedEl;
        }
        return findSelect('billing_', KEYS.tipoEntrega, true) ||
            findSelect('shipping_', KEYS.tipoEntrega, true) ||
            findSelect('peru_checkout/', KEYS.tipoEntrega, true);
    }

    function syncTipoEntrega(changedEl) {
        if (!changedEl || !changedEl.name || changedEl.name.indexOf(KEYS.tipoEntrega) === -1) {
            return;
        }
        var others = document.querySelectorAll('select[name$="puc_tipo_entrega"], select[name="peru_checkout/tipo_entrega"]');
        for (var i = 0; i < others.length; i++) {
            if (others[i] !== changedEl) {
                others[i].value = changedEl.value;
            }
        }
    }

    function toggleDeliveryFields(changedEl) {
        var sel = findTipoEntrega(changedEl);
        var isDelivery = !!(sel && sel.value === 'Delivery');
        if (document.body) {
            document.body.classList.toggle('puc-recojo', !isDelivery);
            document.body.classList.toggle('puc-delivery', isDelivery);
        }

        markDeliveryWrappers();

        var wrappers = document.querySelectorAll('.puc-delivery-only-wrap');
        for (var i = 0; i < wrappers.length; i++) {
            setRequiredState(wrappers[i], isDelivery);
        }
    }

    /**
     * Carga las provincias de una región. Para el colegio las opciones llevan
     * el valor "region|provincia" para que el distrito funcione aunque no se
     * haya elegido la región primero.
     */
    function loadProvincias(region, provinciaSelect, distritoSelect, placeholderProv, placeholderDist, usePairs, force) {
        if (!force && (isLoading(provinciaSelect) || isLoading(distritoSelect))) {
            return;
        }
        // Cada carga tiene un token: si el usuario cambia de región otra vez,
        // solo la última respuesta puede pintar los selects.
        var provinciaToken = bumpToken(provinciaSelect);
        var distritoToken = bumpToken(distritoSelect);
        setLoading(provinciaSelect, true);
        setLoading(distritoSelect, true);
        fillSelect(provinciaSelect, [], placeholderProv);
        fillSelect(distritoSelect, [], placeholderDist);
        if (!region) {
            setLoading(provinciaSelect, false);
            setLoading(distritoSelect, false);
            return;
        }
        fetchJSON('provincias?region=' + encodeURIComponent(region)).then(function (provs) {
            if (provinciaToken !== tokenOf(provinciaSelect)) {
                return;
            }
            var items = (provs || []).map(function (p) {
                return usePairs ? { value: region + '|' + p, label: region + ' - ' + p } : p;
            });
            fillSelect(provinciaSelect, items, placeholderProv);
            if (provinciaSelect) {
                provinciaSelect.disabled = false;
            }
            setLoading(provinciaSelect, false);
        }, function () {
            if (provinciaToken === tokenOf(provinciaSelect)) {
                setLoading(provinciaSelect, false);
            }
        });
        // Mostrar solo distritos de la región, no los de todo el país.
        fetchJSON('distritos?region=' + encodeURIComponent(region)).then(function (dists) {
            if (distritoToken !== tokenOf(distritoSelect)) {
                return;
            }
            fillSelect(distritoSelect, dists, placeholderDist);
            if (distritoSelect) {
                distritoSelect.disabled = false;
            }
            setLoading(distritoSelect, false);
        }, function () {
            if (distritoToken === tokenOf(distritoSelect)) {
                setLoading(distritoSelect, false);
            }
        });
    }

    function loadDistritos(region, provincia, distritoSelect, placeholderDist, force) {
        if (!force && isLoading(distritoSelect)) {
            return;
        }
        var token = bumpToken(distritoSelect);
        setLoading(distritoSelect, true);
        fillSelect(distritoSelect, [], placeholderDist);
        if (!region && !provincia) {
            setLoading(distritoSelect, false);
            return;
        }
        var url = 'distritos?';
        if (region) {
            url += 'region=' + encodeURIComponent(region);
        }
        if (provincia) {
            url += (region ? '&' : '') + 'provincia=' + encodeURIComponent(provincia);
        }
        fetchJSON(url).then(function (dists) {
            if (token !== tokenOf(distritoSelect)) {
                return;
            }
            fillSelect(distritoSelect, dists, placeholderDist);
            if (distritoSelect) {
                distritoSelect.disabled = false;
            }
            setLoading(distritoSelect, false);
        }, function () {
            if (token === tokenOf(distritoSelect)) {
                setLoading(distritoSelect, false);
            }
        });
    }

    function setRegionValue(regSelect, region) {
        if (!regSelect || !region || regSelect.value === region) {
            return;
        }
        if (window.jQuery) {
            // change.select2 actualiza el widget sin disparar nuestro change.
            jQuery(regSelect).val(region).trigger('change.select2');
        } else {
            regSelect.value = region;
        }
    }

    // Si el HTML llegó con provincias "planas" (versión anterior del plugin
    // servida por caché), las convertimos a "region|provincia" en el navegador.
    // Así el distrito del colegio funciona aunque el PHP en producción siga
    // cacheado y no se pueda vaciar el OPcache.
    var allProvincePairs = null;

    function fetchAllProvincePairs() {
        if (allProvincePairs) {
            return allProvincePairs;
        }
        allProvincePairs = fetchJSON('regiones').then(function (regiones) {
            // Si hay demasiadas "regiones" (datos corruptos) no disparamos
            // cientos de requests; el fallback por provincia sola cubre ese caso.
            if (!regiones || regiones.length > 60) {
                allProvincePairs = null;
                return [];
            }
            var requests = (regiones || []).map(function (r) {
                return fetchJSON('provincias?region=' + encodeURIComponent(r)).then(function (ps) {
                    return (ps || []).map(function (p) {
                        return { value: r + '|' + p, label: r + ' - ' + p };
                    });
                }, function () {
                    return [];
                });
            });
            return Promise.all(requests).then(function (lists) {
                var all = [];
                lists.forEach(function (list) {
                    all = all.concat(list);
                });
                return all;
            });
        }, function () {
            allProvincePairs = null;
            return [];
        });
        return allProvincePairs;
    }

    function selectHasPairs(select) {
        if (!select) {
            return true;
        }
        for (var i = 0; i < select.options.length; i++) {
            if (select.options[i].value.indexOf('|') !== -1) {
                return true;
            }
        }
        return false;
    }

    function upgradeProvinceSelect(select, placeholder) {
        if (!select || select.value !== '' || select.options.length <= 1) {
            return;
        }
        if (selectHasPairs(select)) {
            select.setAttribute('data-puc-pairs', 'done');
            return;
        }
        if (select.getAttribute('data-puc-pairs') === 'loading' || select.getAttribute('data-puc-pairs') === 'done') {
            return;
        }
        select.setAttribute('data-puc-pairs', 'loading');
        fetchAllProvincePairs().then(function (items) {
            if (items && items.length) {
                fillSelect(select, items, placeholder);
            }
            select.setAttribute('data-puc-pairs', 'done');
        });
    }

    /**
     * Con provincias "planas" (HTML viejo) averigua a qué región pertenece la
     * provincia elegida para poder cargar sus distritos.
     */
    function resolveRegionForProvincia(provincia, callback) {
        var cacheKey = 'pucProvinciaRegion';
        var cache = {};
        try {
            cache = JSON.parse(window.sessionStorage.getItem(cacheKey) || '{}');
        } catch (e) {
            cache = {};
        }
        if (cache[provincia]) {
            callback(cache[provincia]);
            return;
        }
        fetchJSON('regiones').then(function (regiones) {
            var requests = (regiones || []).map(function (r) {
                return fetchJSON('provincias?region=' + encodeURIComponent(r)).then(function (ps) {
                    return { region: r, provincias: ps || [] };
                }, function () {
                    return { region: r, provincias: [] };
                });
            });
            Promise.all(requests).then(function (results) {
                var found = '';
                for (var i = 0; i < results.length; i++) {
                    if (results[i].provincias.indexOf(provincia) !== -1) {
                        found = results[i].region;
                        break;
                    }
                }
                if (found) {
                    cache[provincia] = found;
                    try {
                        window.sessionStorage.setItem(cacheKey, JSON.stringify(cache));
                    } catch (e) {
                        // Sin sessionStorage: se resuelve de nuevo si hace falta.
                    }
                }
                callback(found);
            }, function () {
                callback('');
            });
        }, function () {
            callback('');
        });
    }

    function handleChange(el) {
        var name = el && el.name ? el.name : '';
        if (!name) {
            return;
        }
        var prefix = prefixOf(name);
        var key = name.replace(/^billing_puc_|^shipping_puc_|^peru_checkout\//, '');

        // Tipo de entrega: mostrar/ocultar campos de delivery.
        if (key === KEYS.tipoEntrega) {
            syncTipoEntrega(el);
            toggleDeliveryFields(el);
            triggerUpdate();
            return;
        }

        // Región / Provincia combinadas (cliente).
        if (key === KEYS.comboEntrega) {
            var distrito = findSelect(prefix, KEYS.distritoEntrega);
            fillSelect(distrito, [], I18N.selectDistrito);
            if (!el.value) {
                return;
            }
            var parts = el.value.split('|');
            loadDistritos(parts[0], parts[1] || '', distrito, I18N.selectDistrito, true);
            return;
        }

        // Región del cliente (campos separados antiguos).
        if (key === KEYS.regionEntrega) {
            loadProvincias(el.value, findSelect(prefix, KEYS.provinciaEntrega), findSelect(prefix, KEYS.distritoEntrega), I18N.selectProvincia, I18N.selectDistrito, false, true);
            return;
        }
        if (key === KEYS.provinciaEntrega) {
            var re = findSelect(prefix, KEYS.regionEntrega);
            loadDistritos(re ? re.value : '', el.value, findSelect(prefix, KEYS.distritoEntrega), I18N.selectDistrito, true);
            return;
        }

        // Región del colegio.
        if (key === KEYS.regionColegio) {
            loadProvincias(el.value, findSelect(prefix, KEYS.provinciaColegio), findSelect(prefix, KEYS.distritoColegio), I18N.selectProvincia, I18N.selectDistrito, true, true);
            return;
        }
        if (key === KEYS.provinciaColegio) {
            var region = '';
            var provincia = el.value;
            if (provincia.indexOf('|') !== -1) {
                var pc = provincia.split('|');
                region = pc[0];
                provincia = pc[1] || '';
                setRegionValue(findSelect(prefix, KEYS.regionColegio), region);
                loadDistritos(region, provincia, findSelect(prefix, KEYS.distritoColegio), I18N.selectDistrito, true);
                return;
            }
            var rc = findSelect(prefix, KEYS.regionColegio);
            region = rc ? rc.value : '';
            if (region) {
                loadDistritos(region, provincia, findSelect(prefix, KEYS.distritoColegio), I18N.selectDistrito, true);
                return;
            }
            // HTML viejo (provincias planas) y sin región elegida: cargar
            // distritos solo por provincia (1 request, sin adivinar región).
            loadDistritos('', provincia, findSelect(prefix, KEYS.distritoColegio), I18N.selectDistrito, true);
            return;
        }

        if (key === KEYS.distritoEntrega || key === KEYS.distritoColegio) {
            triggerUpdate();
            return;
        }

        // Nivel -> Grado (libro digital).
        if (key === KEYS.nivelEstudiante) {
            syncGradoOptions(el, findSelect(prefix, KEYS.gradoEstudiante));
            return;
        }
    }

    function hydratePrefix(prefix) {
        // Cliente: combo Región / Provincia.
        var combo = findSelect(prefix, KEYS.comboEntrega, true);
        var distE = findSelect(prefix, KEYS.distritoEntrega, true);
        if (combo && combo.value && distE && distE.options.length <= 1 && !isLoading(distE)) {
            var parts = combo.value.split('|');
            loadDistritos(parts[0], parts[1] || '', distE, I18N.selectDistrito);
        }

        // Cliente: región/provincia separadas.
        var regE = findSelect(prefix, KEYS.regionEntrega, true);
        var provE = findSelect(prefix, KEYS.provinciaEntrega, true);
        if (regE && regE.value && distE && distE.options.length <= 1 && !isLoading(distE)) {
            if (provE && provE.value) {
                loadDistritos(regE.value, provE.value, distE, I18N.selectDistrito);
            } else {
                loadProvincias(regE.value, provE, distE, I18N.selectProvincia, I18N.selectDistrito, false);
            }
        }

        // Colegio.
        var regC = findSelect(prefix, KEYS.regionColegio, true);
        var provC = findSelect(prefix, KEYS.provinciaColegio, true);
        var distC = findSelect(prefix, KEYS.distritoColegio, true);
        if (provC && !provC.value) {
            upgradeProvinceSelect(provC, I18N.selectProvincia);
        }
        if (provC && provC.value && provC.value.indexOf('|') !== -1 && distC && distC.options.length <= 1 && !isLoading(distC)) {
            var pc = provC.value.split('|');
            loadDistritos(pc[0], pc[1] || '', distC, I18N.selectDistrito);
            if (regC && !regC.value) {
                setRegionValue(regC, pc[0]);
            }
        } else if (regC && regC.value && distC && distC.options.length <= 1 && !isLoading(distC)) {
            if (provC && provC.value) {
                var provVal = provC.value;
                var provRegion = regC.value;
                if (provVal.indexOf('|') !== -1) {
                    var pp = provVal.split('|');
                    provRegion = pp[0];
                    provVal = pp[1] || '';
                }
                loadDistritos(provRegion, provVal, distC, I18N.selectDistrito);
            } else {
                loadProvincias(regC.value, provC, distC, I18N.selectProvincia, I18N.selectDistrito, true);
            }
        }

        // Libro digital: Nivel -> Grado.
        var nivelE = findSelect(prefix, KEYS.nivelEstudiante, true);
        var gradoE = findSelect(prefix, KEYS.gradoEstudiante, true);
        if (nivelE && gradoE) {
            // Solo re-sincroniza si el grado actual no es válido para el nivel.
            var nivelVal = nivelE.value;
            var gradoVal = gradoE.value;
            var allowed = GRADOS_POR_NIVEL[nivelVal] || [];
            if (nivelVal && allowed.indexOf(gradoVal) === -1) {
                syncGradoOptions(nivelE, gradoE);
            } else if (!nivelVal && gradoE.options.length <= 1) {
                syncGradoOptions(nivelE, gradoE);
            }
        }
    }

    function hydrate() {
        for (var i = 0; i < PREFIXES.length; i++) {
            hydratePrefix(PREFIXES[i]);
        }
    }

    function init() {
        markDeliveryWrappers();
        toggleDeliveryFields();
        hydrate();

        // Delegación de eventos: funciona aunque WooCommerce vuelva a pintar el checkout.
        document.addEventListener('change', function (e) {
            handleChange(e.target);
        }, true);

        // Al actualizar el checkout (AJAX), volver a marcar/ocultar y completar selects.
        if (window.jQuery) {
            jQuery(document.body).on('updated_checkout', function () {
                markDeliveryWrappers();
                toggleDeliveryFields();
                hydrate();
            });
        }

        // Por si Blocks u otro script pinta los campos después.
        if (window.MutationObserver && document.body) {
            var timer = null;
            var observer = new MutationObserver(function () {
                if (timer) {
                    clearTimeout(timer);
                }
                timer = setTimeout(function () {
                    markDeliveryWrappers();
                    toggleDeliveryFields();
                    hydrate();
                }, 150);
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

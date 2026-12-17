(function ($) {
    'use strict';
    $(function () {
        $('.puc-sortable').sortable({
            handle: '.puc-handle',
            items: 'tr',
            placeholder: 'puc-sortable-placeholder',
            forcePlaceholder: true,
            opacity: 0.75,
            update: function () {
                // renumber priority inputs in order
                $(this).children('tr').each(function (i) {
                    $(this).find('input[name$="[priority]"]').val((i + 1) * 10);
                });
            }
        });

        // Botón tacho: marca/desmarca la fila para eliminarla al guardar.
        $(document).on('click', '.puc-delete-button', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var $row = $btn.closest('tr');
            var $input = $row.find('input[name$="[delete]"]');
            if (!$input.length) {
                return;
            }
            var marked = $input.val() === '1';
            $input.val(marked ? '0' : '1');
            $row.toggleClass('puc-marked-delete', !marked);
            $btn.toggleClass('puc-deleted', !marked);
            $btn.attr('title', marked ? 'Eliminar campo' : 'Cancelar eliminación');
            $btn.text(marked ? '🗑️' : '↩️');
        });
    });
})(jQuery);

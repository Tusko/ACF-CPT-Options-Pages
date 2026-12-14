jQuery(function ($) {
    var $container        = $('.acf-cpt-register'),
        subpage_translate = $container.data('subpage'),
        plusHTML          = '<span class="dashicons dashicons-plus-alt"></span>',
        trashHTML         = '<span class="dashicons dashicons-trash"></span>';

    $container.on('change', 'h4 input[type="checkbox"]', function () {
        var $t   = $(this),
            $row = $t.closest('.cpt-row');
        if ($t.prop('checked')) {
            $t.closest('h4').append(plusHTML);
        } else {
            $t.closest('h4').find('.dashicons').remove();
        }
        // Disabled inputs are not submitted, so unchecked post types stay off.
        $row.find('.sub-line input').prop('disabled', !$t.prop('checked'));
    });

    $container.on('click', '.dashicons-plus-alt', function () {
        var _n = $(this).closest('h4').find('input[type="checkbox"]').val(),
            $p = $('<p class="sub-line"><span></span> <input type="text"> ' + trashHTML + '</p>');
        $p.find('span').first().text(subpage_translate);
        $p.find('input').attr('name', 'cpts[' + _n + '][]');
        $(this).closest('.cpt-row').append($p);
    });

    $container.on('click', '.dashicons-trash', function () {
        $(this).parent().remove();
    });

    $container.on('change', '.sub-line input[type="text"]:not([readonly])', function () {
        var val = String($(this).val()).trim(),
            $others = $(this).closest('.cpt-row').find('.sub-line input[type="text"]:not([readonly])').not(this);
        var dup = $others.filter(function () {
            return String($(this).val()).trim() === val;
        }).length;
        if (val !== '' && dup) {
            alert($container.data('duplicate'));
        }
    });

    var timeOutSelect;
    $container.on('focus', 'input[type=text][readonly]', function () {
        var save_this = $(this);
        clearTimeout(timeOutSelect);
        timeOutSelect = window.setTimeout(function () {
            save_this.select();
        }, 100);
    });
});

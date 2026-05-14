(function() {
    'use strict';

    var booted = false;

    function boot($) {
        if (booted || !$) {
            return;
        }
        booted = true;

        var cfg = window.InviteeTitleQuickAdd || {};
        var hiddenInputId = cfg.hiddenInputId || 'txtTitle';
        var titleSelectPrev = '';

        function syncHiddenTitle() {
            var v = $('#ddlChucdanh').val();
            if (v === '__add_new_title__') {
                v = '';
            }
            $('#' + hiddenInputId).val(v);
        }

        function showTitleModal() {
            $('#modalQuickAddTitle').addClass('is-open').attr('aria-hidden', 'false');
            $('body').addClass('title-modal-open');
            setTimeout(function() {
                $('#txtTitleModalName').focus();
            }, 50);
        }

        function hideTitleModal() {
            $('#modalQuickAddTitle').removeClass('is-open').attr('aria-hidden', 'true');
            $('body').removeClass('title-modal-open');
            $('#txtTitleModalName').val('');
            $('#titleModalMsg').text('');
        }

        function selectTitleInDropdown(name) {
            var $sel = $('#ddlChucdanh');
            var found = false;
            $sel.find('option').each(function() {
                if ($(this).val() === '__add_new_title__') {
                    return;
                }
                if ($.trim($(this).val()).toLowerCase() === $.trim(name).toLowerCase()) {
                    $sel.val($(this).val());
                    found = true;
                    return false;
                }
            });
            if (!found && name) {
                var $opt = $('<option></option>').attr('value', name).text(name);
                var $addOpt = $sel.find('option[value="__add_new_title__"]');
                if ($addOpt.length) {
                    $addOpt.before($opt);
                } else {
                    $sel.append($opt);
                }
                $sel.val(name);
            }
            titleSelectPrev = $sel.val() || '';
            syncHiddenTitle();
        }

        window.fnChucdanhChange = function() {
            var $sel = $('#ddlChucdanh');
            if ($sel.val() === '__add_new_title__') {
                $sel.val(titleSelectPrev);
                $('#txtTitleModalName').val('');
                $('#titleModalMsg').text('');
                showTitleModal();
                return;
            }
            titleSelectPrev = $sel.val() || '';
            syncHiddenTitle();
        };

        window.showTitleModal = showTitleModal;
        window.hideTitleModal = hideTitleModal;

        window.fnQuickAddTitle = function() {
            var name = $.trim($('#txtTitleModalName').val());
            if (!name) {
                $('#titleModalMsg').css('color', '#a94442').text('Vui lòng nhập tên chức danh.');
                $('#txtTitleModalName').focus();
                return;
            }

            var $btn = $('#btnTitleModalSave');
            $btn.prop('disabled', true);
            $('#titleModalMsg').text('Đang lưu...').css('color', '#666');

            $.ajax({
                type: 'POST',
                url: '/admin/title/quickcreate',
                data: { name: name },
                dataType: 'json'
            }).done(function(res) {
                if (res && res.success) {
                    selectTitleInDropdown(res.name);
                    hideTitleModal();
                } else {
                    $('#titleModalMsg').css('color', '#a94442').text(
                        (res && res.message) ? res.message : 'Không thêm được chức danh.'
                    );
                }
            }).fail(function() {
                $('#titleModalMsg').css('color', '#a94442').text('Lỗi kết nối khi thêm chức danh.');
            }).always(function() {
                $btn.prop('disabled', false);
            });
        };

        $(function() {
            var $sel = $('#ddlChucdanh');
            if (!$sel.length) {
                return;
            }
            titleSelectPrev = $sel.val() || '';
            syncHiddenTitle();
            $('#btnTitleModalCancel, #btnTitleModalClose').on('click', hideTitleModal);
            $('#modalQuickAddTitle .title-modal-backdrop').on('click', hideTitleModal);
            $('#txtTitleModalName').on('keydown', function(e) {
                if (e.keyCode === 27) {
                    hideTitleModal();
                } else if (e.keyCode === 13) {
                    e.preventDefault();
                    window.fnQuickAddTitle();
                }
            });
        });
    }

    function tryBoot() {
        if (window.jQuery) {
            boot(window.jQuery);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', tryBoot);
    } else {
        tryBoot();
    }

    var attempts = 0;
    var timer = setInterval(function() {
        attempts++;
        tryBoot();
        if (booted || attempts > 80) {
            clearInterval(timer);
        }
    }, 50);
})();

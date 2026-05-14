(function() {
    'use strict';

    var booted = false;

    function boot($) {
        if (booted || !$) {
            return;
        }
        booted = true;

        var cfg = window.InviteeTypeQuickAdd || {};
        var hiddenInputId = cfg.hiddenInputId || '';
        var hiddenTypeIdInputId = cfg.hiddenTypeIdInputId || '';
        var typeSelectPrev = '';

        function getChosenContainer($sel) {
            return $sel.next('.chosen-container');
        }

        function refreshChosen($sel) {
            if ($sel.data('chosen')) {
                $sel.trigger('chosen:updated');
            }
        }

        function syncHiddenType() {
            var $sel = $('#ddlLoaiKhachmoi');
            var v = $sel.val() || '';
            if (hiddenInputId) {
                $('#' + hiddenInputId).val(v);
            }
            if (hiddenTypeIdInputId) {
                var typeId = $sel.find('option:selected').data('type-id') || '';
                $('#' + hiddenTypeIdInputId).val(typeId);
            }
        }

        function showInviteeTypeModal(prefillName) {
            if (typeof prefillName === 'string' && $.trim(prefillName) !== '') {
                $('#txtInviteeTypeModalName').val($.trim(prefillName));
            }
            $('#modalQuickAddInviteeType').addClass('is-open').attr('aria-hidden', 'false');
            $('body').addClass('invitee-type-modal-open');
            setTimeout(function() {
                $('#txtInviteeTypeModalName').focus();
            }, 50);
        }

        function hideInviteeTypeModal() {
            $('#modalQuickAddInviteeType').removeClass('is-open').attr('aria-hidden', 'true');
            $('body').removeClass('invitee-type-modal-open');
            $('#txtInviteeTypeModalName').val('');
            $('#inviteeTypeModalMsg').text('');
        }

        function openQuickAddFromSearch($sel, term) {
            $sel.trigger('chosen:close');
            $('#inviteeTypeModalMsg').text('');
            showInviteeTypeModal(term);
        }

        function bindNoResultsQuickAdd($sel) {
            $sel.off('chosen:no_results.inviteeTypeQuickAdd').on('chosen:no_results.inviteeTypeQuickAdd', function() {
                var $container = getChosenContainer($sel);
                var term = $.trim($container.find('.chosen-search input').val());
                if (!term) {
                    return;
                }

                var $noResults = $container.find('li.no-results').last();
                if (!$noResults.length) {
                    return;
                }

                var safeTerm = $('<div>').text(term).html();
                $noResults.html(
                    'Không tìm thấy "<span>' + safeTerm + '</span>"<br>' +
                    '<a href="#" class="invitee-type-quick-add-link">+ Thêm loại đại biểu mới</a>'
                );

                $noResults.find('.invitee-type-quick-add-link').off('click.inviteeTypeQuickAdd').on('click.inviteeTypeQuickAdd', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    openQuickAddFromSearch($sel, term);
                });
            });
        }

        function selectTypeInDropdown(name, id) {
            var $sel = $('#ddlLoaiKhachmoi');
            var found = false;
            $sel.find('option').each(function() {
                if ($.trim($(this).val()).toLowerCase() === $.trim(name).toLowerCase()) {
                    $sel.val($(this).val());
                    found = true;
                    return false;
                }
            });
            if (!found && name) {
                var $opt = $('<option></option>')
                    .attr('value', name)
                    .text(name);
                if (id) {
                    $opt.attr('data-type-id', id);
                }
                $sel.append($opt);
                $sel.val(name);
            }
            typeSelectPrev = $sel.val() || '';
            refreshChosen($sel);
            syncHiddenType();
        }

        window.fnLoaiKhachmoiChange = function() {
            var $sel = $('#ddlLoaiKhachmoi');
            typeSelectPrev = $sel.val() || '';
            syncHiddenType();
        };

        window.showInviteeTypeModal = showInviteeTypeModal;
        window.hideInviteeTypeModal = hideInviteeTypeModal;

        window.fnQuickAddInviteeType = function() {
            var name = $.trim($('#txtInviteeTypeModalName').val());
            if (!name) {
                $('#inviteeTypeModalMsg').css('color', '#a94442').text('Vui lòng nhập tên loại đại biểu.');
                $('#txtInviteeTypeModalName').focus();
                return;
            }

            var $btn = $('#btnInviteeTypeModalSave');
            $btn.prop('disabled', true);
            $('#inviteeTypeModalMsg').text('Đang lưu...').css('color', '#666');

            $.ajax({
                type: 'POST',
                url: '/admin/inviteetype/quickcreate',
                data: { name: name },
                dataType: 'json'
            }).done(function(res) {
                if (res && res.success) {
                    selectTypeInDropdown(res.name, res.id || '');
                    hideInviteeTypeModal();
                } else {
                    $('#inviteeTypeModalMsg').css('color', '#a94442').text(
                        (res && res.message) ? res.message : 'Không thêm được loại đại biểu.'
                    );
                }
            }).fail(function() {
                $('#inviteeTypeModalMsg').css('color', '#a94442').text('Lỗi kết nối khi thêm loại đại biểu.');
            }).always(function() {
                $btn.prop('disabled', false);
            });
        };

        $(function() {
            var $sel = $('#ddlLoaiKhachmoi');
            if (!$sel.length) {
                return;
            }

            function initChosenSelect() {
                if (!$.fn.chosen) {
                    return false;
                }
                if (!$sel.data('chosen')) {
                    $sel.chosen({
                        allow_single_deselect: false,
                        search_contains: true,
                        width: '100%',
                        no_results_text: 'Không tìm thấy'
                    });
                    bindNoResultsQuickAdd($sel);
                }
                return true;
            }

            if (!initChosenSelect()) {
                var chosenAttempts = 0;
                var chosenTimer = setInterval(function() {
                    chosenAttempts++;
                    if (initChosenSelect() || chosenAttempts > 80) {
                        clearInterval(chosenTimer);
                    }
                }, 50);
            }

            typeSelectPrev = $sel.val() || '';
            syncHiddenType();

            $('#btnInviteeTypeModalCancel, #btnInviteeTypeModalClose').on('click', hideInviteeTypeModal);
            $('#modalQuickAddInviteeType .invitee-type-modal-backdrop').on('click', hideInviteeTypeModal);
            $('#txtInviteeTypeModalName').on('keydown', function(e) {
                if (e.keyCode === 27) {
                    hideInviteeTypeModal();
                } else if (e.keyCode === 13) {
                    e.preventDefault();
                    window.fnQuickAddInviteeType();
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

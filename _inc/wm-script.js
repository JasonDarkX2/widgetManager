jQuery(document).ready(function ($) {

    // Check if an upload notification was saved before the page reloaded
    if (localStorage.getItem('notification')) {
        $('#msg').html(localStorage.getItem('notification'));
        localStorage.removeItem('notification');
    }

    // Perform deletion
    $(document).on('click', '#deleteWidget, .deleteWid', function (e) {
        e.preventDefault();

        if (!confirm('Are you sure you want to delete this widget?')) {
            return;
        }

        const params = new URLSearchParams(this.search);
        const widgetName = params.get('w');
        const wpDir = params.get('wpdir');

        if (!widgetName) {
            alert('Error: No widget specified.');
            return;
        }

        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'upload_custom_widget',
                w: widgetName,
                wpdir: wpDir,
                op: 'del',
                _wpnonce: params.get('_wpnonce')
            },
            success: function (response) {
                localStorage.setItem('notification', '<strong>' + response + '</strong>');
                window.location.href = window.location.pathname + window.location.search;
            },
            error: function (xhr, status, error) {
                alert('Delete failed: ' + error);
            }
        });
    });

    // Initialize Add Widget Dialog ONCE on load
    var $addWidgetForm = $("#addWidgetForm");
    if ($addWidgetForm.length) {
        $addWidgetForm.dialog({
            autoOpen: false,
            title: "Add/Import new Custom Widgets",
            modal: true,
            draggable: true,
            resizable: false,
            width: 800,
            height: 240,
            show: 'blind',
            hide: 'blind',
            dialogClass: 'ui-dialog',
            position: { my: 'center', at: 'center' },
            buttons: {
                "Upload ": function (ex) {
                    ex.preventDefault();

                    var $form = $(this);
                    const formData = new FormData($form[0]);
                    formData.append('action', 'upload_custom_widget');
                    formData.append('op', 'add');

                    var formurl = $form.attr('action') || ajaxurl;

                    $.ajax({
                        url: formurl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            localStorage.setItem('notification', '<strong>' + response + '</strong>');

                            $form.dialog("option", "hide", null);
                            $form.dialog("close");

                            // Strip #hash and force a real server reload
                            window.location.href = window.location.pathname + window.location.search;
                        },
                        error: function (xhr, status, error) {
                            alert('Upload failed: ' + error);
                        }
                    });
                },
                Cancel: function () {
                    $(this).dialog("close");
                }
            }
        });
    }

    // Open Add Widget Dialog
    $(document).on('click', '#addWidget', function (e) {
        e.preventDefault();
        if ($addWidgetForm.length) {
            $addWidgetForm[0].reset();
            $addWidgetForm.dialog('open');
        }
    });

    // 1. Bulk settings form submit
    var wmform = $('#settingsop');
    wmform.on('submit', function (ex) {
        ex.preventDefault();
        var formdata = wmform.serialize() + '&action=wm_widget_action';
        $.ajax({
            type: 'POST',
            url: ajaxurl,
            data: formdata,
            success: function (response) {
                localStorage.setItem('notification', '<strong>' + response + '</strong>');
                window.location.href = window.location.pathname + window.location.search;
            },
            error: function (xhr) {
                console.log(xhr.responseText);
                alert('Action failed.');
            }
        });
    });

    

    // 2. Individual widget toggle switch
    $('.widget-wrap input:checkbox').click(function () {
        var name = $(this).attr('name');
        var status = $(this).is(':checked');
        var wpdir = $('[name="wpdir"]').val();
        var activeNumId = '#' + $(this).closest('.widget-panel').find('span[name="activeNum"]').attr('id');
        var formData = {
            action: 'wm_widget_action',
            wpdir: wpdir,
            widgetid: name
        };
        formData[name] = status;

        $.ajax({
            type: "POST",
            url: ajaxurl,
            data: formData,
            success: function () {
                var n = parseInt($(activeNumId).html(), 10) || 0;
                if (status) {
                    n++;
                } else if (n > 0) {
                    n--;
                }
                $(activeNumId).html(n);
            }
        });
    });

    // 3. Panel header bulk toggle switch
    $('.header.switch input:checkbox').click(function () {
        var type = $(this).attr('name');
        var status = $(this).is(':checked');
        var action;
        var childDom = $(this).closest('.widget-panel').find(':checkbox');
        var activeNumId = '#' + $(this).closest('.widget-panel').find('span[name="activeNum"]').attr('id');

        if (status === true) {
            action = "enb" + type;
            childDom.prop('checked', true);
            $(activeNumId).html(childDom.length - 1);
        } else {
            action = "dis" + type;
            childDom.prop('checked', false);
            $(activeNumId).html(0);
        }

        var wpdir = $('[name="wpdir"]').val();
        var formData = {
            action: 'wm_widget_action',
            wpdir: wpdir,
            quickOp: action
        };

        $.ajax({
            type: 'POST',
            url: ajaxurl,
            data: formData,
            success: function (response) {
                localStorage.setItem('notification', '<strong>' + response + '</strong>');
                $('#msg').html('<strong>' + response + '</strong>');
            },
            error: function () {
                alert('bad');
            }
        });
    });
// disable change widget directory option
 $("#cdwd").change(function () {
        if ($('#widgetdir').is(':disabled')) {
            $('#widgetdir').prop('disabled', false);
        } else {
            $('#widgetdir').prop('disabled', true);
            $('#widgetdir').val(defaults.defaultDir);
        }
    });



    // Initialize Custom Directory Dialog ONCE on load
    var $customDirForm = $("#customDirForm");
    if ($customDirForm.length) {
        $customDirForm.dialog({
            autoOpen: false,
            title: "Change Custom Widgets Directory",
            modal: true,
            draggable: true,
            resizable: false,
            width: 800,
            height: 240,
            show: 'blind',
            hide: 'blind',
            dialogClass: 'ui-dialog',
            position: { my: 'center', at: 'center' },
            buttons: {
                "Change": function () {
                    var dirValue = $('#widgetdir').val();
                    var moveWidgets = $('#moveWidgets').is(':checked') ? 1 : 0;

                    $.ajax({
                        type: "POST",
                        url: ajaxurl,
                        data: {
                            action: 'wm_widget_action',
                            changeDir: 1,
                            widgetdir: dirValue,
                            moveWidgets: moveWidgets
                        },
                        success: function (response) {
                            localStorage.setItem('notification', '<strong>' + response + '</strong>');
                            window.location.href = window.location.pathname + window.location.search;
                        },
                        error: function (xhr) {
                            console.log(xhr.responseText);
                            alert('Failed to update directory.');
                        }
                    });
                },
                Cancel: function () {
                    $(this).dialog("close");
                }
            }
        });
    }

    // Open Custom Directory Dialog
    $(document).on('click', '#customWidgetDir', function (e) {
        e.preventDefault();
        if ($customDirForm.length) {
            $customDirForm.dialog('open');
        }
    });

});
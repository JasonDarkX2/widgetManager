<?php
/*
 * WidgetManager
 * Widget controller for setting widget states
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

require_once dirname(dirname(__FILE__)) . '/model/WidgetSetter.php';

$wid = get_option('widgetid');
$WidgetSetter = new WidgetSetter();
$enablecon = 0;
$disabledcon = 0;
$widgets = isset($_POST['widgetid']) ? sanitize_text_field(wp_unslash($_POST['widgetid'])) : '';

if ( ! empty($_POST['quickOp']) ) {
    $quickOp = sanitize_text_field(wp_unslash($_POST['quickOp']));

    switch ($quickOp) {
        case 'enbwid':
            $WidgetSetter->setAllWidget($wid, true);
            echo '<div class="notfi">All widgets enabled</div>';
            break;
        case 'diswid':
            $WidgetSetter->setAllWidget($wid, false);
            echo '<div class="notfi">All widgets disabled</div>';
            break;
        case 'disDefault':
            $WidgetSetter->setAllWidget($wid, true);
            $WidgetSetter->setByWidgetTypes($wid, "Default", false);
            update_option('defaultStatus', false);
            echo '<div class="notfi">Only Default widgets disabled</div>';
            break;
        case 'enbDefault':
            $WidgetSetter->setAllWidget($wid, false);
            $WidgetSetter->setByWidgetTypes($wid, "Default", true);
            update_option('defaultStatus', true);
            echo '<div class="notfi">Only Default widgets enabled</div>';
            break;
        case 'enbCust':
            $WidgetSetter->setAllWidget($wid, false);
            $WidgetSetter->setByWidgetTypes($wid, "Custom", true);
            update_option('custStatus', true);
            echo '<div class="notfi">Only Custom widgets enabled</div>';
            break;
        case 'disCust':
            $WidgetSetter->setAllWidget($wid, true);
            $WidgetSetter->setByWidgetTypes($wid, "Custom", false);
            update_option('custStatus', false);
            echo '<div class="notfi">Only Custom widgets disabled</div>';
            break;
        case 'enbPlugin':
            $WidgetSetter->setAllWidget($wid, false);
            $WidgetSetter->setByWidgetTypes($wid, "Plugin", true);
            update_option('pluginStatus', true);
            echo '<div class="notfi">Only Plugin widgets enabled</div>';
            break;
        case 'disPlugin':
            $WidgetSetter->setAllWidget($wid, true);
            $WidgetSetter->setByWidgetTypes($wid, "Plugin", false);
            update_option('pluginStatus', false);
            echo '<div class="notfi">Only Plugin Widgets disabled</div>';
            break;
        case 'pick':
            return;
        default:
            $WidgetSetter->status_count($wid, $enablecon, $disabledcon);
            break;
    }
} else {
    if (empty($widgets) || !is_array($wid) || !isset($wid[$widgets])) {
        return;
    }

    if (isset($_POST[$widgets])) {
        $option = sanitize_text_field(wp_unslash($_POST[$widgets]));
        $wid[$widgets]['status'] = ($option === 'true');
    }

    update_option('widgetid', $wid);
}
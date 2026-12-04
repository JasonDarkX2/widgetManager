<?php
/*
 * WidgetManager
 * Widget controller for setting widget states
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

require_once dirname(dirname(__FILE__)) . '/model/WidgetSetter.php';


// 1. Handle Change Custom Widgets Directory
if ( isset($_POST['changeDir']) ) {
    $defaultDir   = trailingslashit( wp_normalize_path( plugin_dir_path(dirname(__FILE__)) . 'custom-widgets/' ) );
    $submittedDir = isset($_POST['widgetdir']) ? sanitize_text_field(wp_unslash($_POST['widgetdir'])) : '';
    $moveWidgets  = ! empty($_POST['moveWidgets']);

    if ( empty($submittedDir) ) {
        echo '<div class="errorNotfi">Directory path cannot be empty.</div>';
        return;
    }

    $newDir     = trailingslashit( wp_normalize_path($submittedDir) );
    $currentDir = trailingslashit( wp_normalize_path( get_option('widgetdir', $defaultDir) ) );

    if ( $newDir === $currentDir ) {
        echo '<div class="notfi">Directory is already set to this path.</div>';
        return;
    }

    // Initialize WP_Filesystem
    global $wp_filesystem;
    if ( empty($wp_filesystem) ) {
        require_once ABSPATH . 'wp-admin/includes/file.php';
        WP_Filesystem();
    }

    // Create the new directory if it doesn't exist
    if ( ! $wp_filesystem->is_dir($newDir) ) {
        if ( ! wp_mkdir_p($newDir) ) {
            echo '<div class="errorNotfi">Unable to create new directory: ' . esc_html($newDir) . '</div>';
            return;
        }
    }

    $statusMsg = 'Custom widgets directory updated to: ' . esc_html($newDir);

    // Move existing widgets & clean up old directory if requested
    if ( $moveWidgets && $wp_filesystem->is_dir($currentDir) ) {
        $copyResult = copy_dir($currentDir, $newDir);

        if ( is_wp_error($copyResult) ) {
            echo '<div class="errorNotfi">Directory updated, but failed to copy widgets: ' . esc_html($copyResult->get_error_message()) . '</div>';
            update_option('widgetdir', $newDir);
            return;
        }

        // Delete old directory ONLY if it is NOT the plugin's built-in default folder
        if ( $currentDir !== $defaultDir ) {
            $wp_filesystem->delete($currentDir, true); // true = recursive delete
            $statusMsg .= ' — Existing widgets moved and old directory deleted.';
        } else {
            // If moving FROM the default folder, remove its contents but keep the empty default folder intact
            $files = $wp_filesystem->dirlist($currentDir);
            if ( is_array($files) ) {
                foreach ( $files as $file ) {
                    $wp_filesystem->delete($currentDir . $file['name'], true);
                }
            }
            $statusMsg .= ' — Existing widgets moved from default folder.';
        }
    }

    update_option('widgetdir', $newDir);
    echo '<div class="notfi">' . $statusMsg . '</div>';
    return;
}


// 2. Handle Bulk Actions & Individual Widget Toggles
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
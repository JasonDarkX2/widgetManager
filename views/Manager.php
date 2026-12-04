<?php
/*
 * Manager page for Wordpress Widget Manager plugin
 * Handles the displaying of widgets and their options
 * For more information check out: http://JasonDarkX2.com/
 */

?>

   <div class="wm-container">
    <div class="wm-full-width centeredText">
        <h1>Widget Manager</h1>
    </div>

    <div class="wm-full-width centeredText">
        <p id="msg">
            <?php
            require_once plugin_dir_path(dirname(__FILE__)) . 'controllers/widgetRetriever_controller.php';
            $retriever = new WidgetRetriever();
            if (isset($_SESSION['errors'])) {
                print_r($_SESSION['errors']);
                $_SESSION['errors'] = NULL;
            } elseif (isset($_SESSION['deletion'])) {
                print_r($_SESSION['deletion']);
                $_SESSION['deletion'] = NULL;
            }
            ?>
        </p>
    </div>

    <form id="settingsop" class="wm-full-width" 
    method="POST" 
    action="<<?php echo admin_url('admin-ajax.php'); ?>">
    <input type="hidden" name="action" value="wm_widget_action" />
        <div class="wm-controls">
            <label for="quickOp">Bulk Action:</label>
            <select name="quickOp" id="quickOp">
                <option value="">Select an Action</option>
                <option value="enbwid">Enable all widgets</option>
                <option value="diswid">Disable all widgets</option>
                <option value="enbDefault">Enable default widgets Only</option>
                <option value="disDefault">Disable default widgets Only</option>
                <option value="enbPlugin">Enable Plugin widgets Only</option>
                <option value="disPlugin">Disable Plugin widgets Only</option>
                <option value="enbCust">Enable Custom widgets Only</option>
                <option value="disCust">Disable Custom widgets Only</option>
            </select>
            <input type="submit" value="Apply" />

            <a href="#" id="addWidget">Add/import new Custom Widgets</a> |
            <a href="#" id="customWidgetDir">Change Custom Widgets Directory</a>
        </div>

        <input type="hidden" name="wpdir" value="<?php echo basename(content_url()); ?>" />

        <div class="wm-panels-grid">
            <!-- Panel #1 -->
            <div class="widget-panel">
                <p class="widget-panelHeader">
                    <label class="header switch">
                        <input type="checkbox" name="Default" <?php checked(get_option('defaultStatus'), true); ?>>
                        <span class="header slider round"></span>
                    </label>
                    Default Widgets
                    <?php $retriever->getCount(get_option('widgetid'), "Default"); ?>
                </p>
                <div class="widget-list">
                    <?php $retriever->get_widgets_type(get_option('widgetid'), "Default", TRUE); ?>
                </div>
            </div><!-- End Panel #1 -->

            <!-- Panel #2 -->
            <div class="widget-panel">
                <p class="widget-panelHeader">
                    <label class="header switch">
                        <input type="checkbox" name="Plugin" <?php checked(get_option('pluginStatus'), true); ?>>
                        <span class="header slider round"></span>
                    </label>
                    Plugin Widgets
                    <?php $retriever->getCount(get_option('widgetid'), "Plugin"); ?>
                </p>
                <div class="widget-list">
                    <?php $retriever->get_widgets_type(get_option('widgetid'), "Plugin", TRUE); ?>
                </div>
            </div><!-- End Panel #2 -->

            <!-- Panel #3 -->
            <div class="widget-panel">
                <p class="widget-panelHeader">
                    <label class="header switch">
                        <input type="checkbox" name="Cust" <?php checked(get_option('custStatus'), true); ?>>
                        <span class="header slider round"></span>
                    </label>
                    Custom Widgets
                    <?php $retriever->getCount(get_option('widgetid'), "Custom"); ?>
                </p>
                <div class="widget-list">
                    <?php $retriever->get_widgets_type(get_option('widgetid'), "Custom", TRUE); ?>
                </div>
            </div><!-- End Panel #3 -->
        </div>

        <div class="wm-full-width" style="text-align:left; margin-top: 20px;">
            <?php
            if (defined('WPWM_DEBUG') && WPWM_DEBUG == 1) {
                include(plugin_dir_path(dirname(__FILE__)) . 'debug/debugView.php');
            }
            ?>
        </div>
    </form>

    <div class="wm-full-width centeredText" style="margin-top: 20px;">
        <a href="#" title="Go to Top">Go to Top</a>
    </div>
</div><!-- end of container -->

<?php include('modal.php'); ?>
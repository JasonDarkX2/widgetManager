<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class theWidget{

        function make_widget($keys){
    $widget =array(
        'key' => $keys, 
        'name' => $this->get_name($keys), 
        'Description' => $this->get_description($keys), 
        'id' => $this->get_id($keys),
        'type' => $this->get_type($keys), 
        'status' => TRUE);
    return $widget;
}
function make_customWiget($key){
    $index=$this->getWidgetClass($key);
   $widget=array('key' => $index , 
        'class' => $index, 
        'name' => $this->get_name($index), 
        'file' => $key, 
       'type' =>'Custom', 
        'status' => true);

   return $widget;
}
function getCustomWidgets($dir) {
    $customwidgets = array();
    $widgetdir = get_option('widgetdir');
    if (file_exists($dir)) {
        $cdir = scandir($dir);
    } else {
        return;
    }

    foreach ($cdir as $d) {

        if ($d == "." || $d == ".." || $d == ".svn" || $d == "README.md") {
         continue;
        }
        if (is_dir($widgetdir . '/' . $d) == TRUE) {
            $dirFile = scandir($widgetdir . '/' . $d);
            foreach ($dirFile as $dir) {
                $info = new SplFileInfo($dir);
                if (is_dir($dir) == FALSE && $info->getExtension() == 'php') {
                    $file = $d . '/' . $dir;
                    array_push($customwidgets, $file);
                }
            } 
        } else {
            if (is_dir($d) == FALSE) {
                array_push($customwidgets, $d);
            }
        }
    }
    return $customwidgets;
}

function getWidgetClass($file) {
            $widget_class='';
    $c = get_option('custom-widget');
    $dir = get_option('widgetdir');
    if ($file != "") {
        if (file_exists($dir . $file))
            $file = file_get_contents($dir . $file);
        $t = token_get_all($file);
        $class_token = false;
        foreach ($t as $token) {
            if (is_array($token)) {
                if ($token[0] == T_CLASS) {
                    $class_token = true;
                } else if ($class_token && $token[0] == T_STRING) {
                    $widget_class = $token[1];
                    $class_token = false;
                }
            }
        }
    }
    return $widget_class;
}

function get_type($keys) {
    static $refreshed = false;
    $c = get_option('custom-widget');

    // Refresh custom-widget option once per page load if empty OR if this key isn't in it yet
    if (!$refreshed && (empty($c) || !is_array($c) || !array_key_exists($keys, $c))) {
        $wc = new WidgetController();
        $wc->addCustomWidgets();
        $c = get_option('custom-widget');
        $refreshed = true;
    }

    if ($c == null) {
        $c = get_option('widgetid');
    }

    if (preg_match("/WP_(Widget|Nav)/", $keys)) {
        $type = "Default";
    } else if (!is_array($c)) {
        $type = "Plugin";
    } else if (array_key_exists($keys, $c) == FALSE) {
        $type = "Plugin";
    } else {
        $type = "Custom";
    }

    return $type;
}

function get_name($key) {

            $name="placholder";
    $wid = ($GLOBALS['wp_widget_factory']->widgets);
    if (array_key_exists($key, $wid)){
    $name = $wid[$key]->name;
}

    return $name;
}

function get_id($key) {
            $id=NULL;
    $wid = ($GLOBALS['wp_widget_factory']->widgets);
    if (array_key_exists($key, $wid)) {
        $id = $wid[$key]->id;
    }

    return $id;
}

function get_description($key) {
            $description="place holder Description";
    $wid = ($GLOBALS['wp_widget_factory']->widgets);

    if (array_key_exists($key, $wid)) {
        $description=$wid[$key]->widget_options['description'];
    }
    return $description;
}

}
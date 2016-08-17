<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 11.05.2016
 * Time: 23:52
 */

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();



$includable = array("/engine/parts/pages/cart.php");

//$headSlider = file_get_contents($_SERVER['DOCUMENT_ROOT']."/engine/parts/head_slider.php");
include_once($_SERVER['DOCUMENT_ROOT']."/engine/parts/page_template.php");


?>
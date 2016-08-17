<?php

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();



$includable = array("/engine/parts/head_slider.php","/engine/parts/pages/actions.php");
$current_page = PAGE_ACTIONS;
include_once($_SERVER['DOCUMENT_ROOT']."/engine/parts/page_template.php");
?>
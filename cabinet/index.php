<?php

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();



$includable = array("/engine/parts/pages/cabinet.php");


include_once($_SERVER['DOCUMENT_ROOT']."/engine/parts/page_template.php");


?>
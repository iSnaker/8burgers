<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 18.05.2016
 * Time: 22:05
 */

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();



$includable = array("/engine/parts/pages/contacts.php");
$current_page = PAGE_CONTACTS;
include_once($_SERVER['DOCUMENT_ROOT']."/engine/parts/page_template.php");
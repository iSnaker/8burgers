<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 03.05.2016
 * Time: 14:47
 */

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();

if (isset($_GET['id'])){
    // load product
    if ($_GET['id'] == "random"){
       // $random_product
    } else {
        $url = $_GET['id'];
    }
    $url = $_GET['id'];
    $categories = $app->db->get("*", "categories", "WHERE `parent_id` = '0'");
    $product = $app->db->getProduct($url, 1);

    $products = $app->db->getProduct(array(15,16,18,19));

    $includable = array("/engine/parts/pages/product.php");
} else {
    // 404
    $includable = array("/engine/parts/pages/404.php");
}

$current_page = PAGE_MENU;


include_once($_SERVER['DOCUMENT_ROOT']."/engine/parts/page_template.php");
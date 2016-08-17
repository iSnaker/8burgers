
<?php

include_once($_SERVER['DOCUMENT_ROOT']."/admin/engine/classes/App.php");
$app = new Admin_app();

if (Admin_app::isLoggedIn()){
    $header = "header.php";
    if (isset($_POST['ingr_name'])){
        $input=$_POST;
        $app->db->add(array(name),array($input['ingr_name']),"ingredients","");
        header("Location: /admin/ingredients");
    }

    $ingredients=$app->db->get("*","ingredients","");
    $includable = array('/admin/pages/ingredients.php');
} else {
    $includable = array('/admin/pages/login.php');
}



include_once($_SERVER['DOCUMENT_ROOT']."/admin/page_template_admin.php");


?>





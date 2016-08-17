
<?php

include_once($_SERVER['DOCUMENT_ROOT']."/admin/engine/classes/App.php");
$app = new Admin_app();

if (Admin_app::isLoggedIn()) {
    $header = "header.php";
    if (isset($_POST['cour_name']))
    {
        $input=$_POST;
        $app->db->add(array('name','last_name','free'),array($input['cour_name'],$input['cour_lastname'],1),"courier","");
        header("Location: /admin/couriers");
    }

    $couriers=$app->db->get("*","courier","");
    $includable = array('/admin/pages/couriers.php');


} else {
    $includable = array('/admin/pages/login.php');
}


include_once($_SERVER['DOCUMENT_ROOT']."/admin/page_template_admin.php");

?>





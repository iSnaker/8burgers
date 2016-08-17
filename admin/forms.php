<?php

include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");
$app = new App();

$input = $_POST;
$response = array();

if(isset($input['action'])){
    $response['action'] = $input['action'];

    switch($input['action']){
        case "disabled_product":

            $id=$input['id'];
            $dis=$input['dis'];
            $response['response']=$app->db->set(array("disabled"),array($dis),"products","WHERE `id`='$id'");
            break;
    }
}

?>
<?php
/**
 * Created by PhpStorm.
 * User: Alex
 * Date: 17.11.2015
 * Time: 20:50
 */

require ($_SERVER['DOCUMENT_ROOT'].'/engine/phpmailer/PHPMailerAutoload.php');
include_once($_SERVER['DOCUMENT_ROOT']."/engine/classes/App.php");

$app = new App();

$input = $_POST;
$response = array();

if (isset($input['action'])){
    $response['action'] = $input['action'];
    $response['message'] = $input['message'];

    switch ($input['action']){

    }
    print json_encode($response);
}

// set up mailer

function sendMail($data){
    $mail = new PHPMailer;
    $mail->CharSet="utf-8";
    $mail->setFrom('robot@ecotechresurs.ru');
   // $mail->addReplyTo('mail@ecotechresurs.ru', 'ЭкоТехРесурс');/
    $mail->addAddress('mick-st1975@yandex.ru', 'ЭкоТехРесурс');
    //$mail->addAddress('mail@snapix.ru', 'ЭкоТехРесурс');
    if (isset($data['heading'])){$mail->Subject = $data['heading'];} else {
        $mail->Subject = 'Новая заявка!';
    }
    $mail->msgHTML($data['message']);

    if(!$mail->send()) {
        return 'Message could not be sent.'.$mail->ErrorInfo;
    } else {
        return 'Message has been sent';
    }
}



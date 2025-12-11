<?php 

// function send_mail(){
  
//   // if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['recaptcha_response'])) {
//     // Build POST request:
//     $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
//     $recaptcha_secret = '6LcOopwdAAAAAP_zKnImMtkALk5gjHw1-GqjKqlK';
//     $recaptcha_response = $_POST['recaptcha_response'];

//     // Make and decode POST request:
//     $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
//     $recaptcha = json_decode($recaptcha);

//     wp_send_json($recaptcha_response);
//     // Take action based on the score returned:
//     // if ($recaptcha->success === true) {


//     // } else {

//     //   wp_send_json($recaptcha_response);

//     // }
//   // }

// }
// add_action("wp_ajax_send_mail", "send_mail");
// add_action("wp_ajax_nopriv_send_mail", "send_mail");


function send_mail(){

  $captcha;
  if(isset($_POST['token'])){
    $captcha=$_POST['token'];
  }

  $secretKey = "6LcOopwdAAAAAP_zKnImMtkALk5gjHw1-GqjKqlK";
  $ip = $_SERVER['REMOTE_ADDR'];
  $url =  'https://www.google.com/recaptcha/api/siteverify?secret=' . $secretKey .  '&response=' . $_POST['token'];
  $response = file_get_contents($url);
  $responseKeys = json_decode($response,true);
  header('Content-type: application/json');

  if($responseKeys["success"] && $responseKeys["score"] >= 0.9) {
  // if($responseKeys["success"]) {
    echo json_encode(array('success' => 'true', 'om_score' => $responseKeys["score"], 'token' => $_POST['token']));
  
    $admin_email = get_option('admin_email');

    /* Забираем отправленные данные */
    

    if( isset( $_POST['page_link'] ) ){
      $page_link = $_POST['page_link'];
    } else {
      $page_link = '';
    }

    if( isset( $_POST['title'] ) ){
      $title = $_POST['title'];
    } else {
      $title = '';
    }

    $name = $_POST['name'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];
    $msg = $_POST['message'];


    $attachments = array();  // initialize attachment array 
    $upload_dir = wp_upload_dir();  // look for this function in wordpress documentation at codex 
    $upload_dir = $upload_dir['basedir'] . '/formtemp';

   //  wp_send_json($_FILES);

    if(isset($_FILES)){

      foreach ($_FILES as $key => $value) {
         /* Getting file name */
         $filename = $value['name'];
     
         /* Location */
         $location = $upload_dir . "/" . $filename;
         $imageFileType = pathinfo($location,PATHINFO_EXTENSION);
         $imageFileType = strtolower($imageFileType);
      
         /* Valid extensions */
         $valid_extensions = array("jpg","jpeg","png","pdf","doc","docx","xls","xlsx");
      
         $response = [];
         /* Check file extension */
         if(in_array(strtolower($imageFileType), $valid_extensions)) {
            /* Upload file */
            if(move_uploaded_file($value['tmp_name'],$location)){
               $response = $location;
               $attachments[] = $response;
            }
         }
      
         
      }

     }



    /* Отправляем нам письмо */
    $emailTo = $admin_email;
    $subject = $title;
    $headers = "Content-type: text/html; charset=\"utf-8\"";
    $mailBody = "Имя: $name <br/> Телефон: $tel <br/> Email: $email <br/> Сообщение: $msg <br/> Страница: $page_link";

    wp_mail($emailTo, $subject, $mailBody, $headers, $attachments );
    
  } else {
    echo json_encode(array('success' => 'false', 'om_score' => 'ебаный рот', 'token' => $_POST['token']));
  }

  die;
    // add_filter( 'wp_mail_content_type', 'set_html_content_type' ); // allow html tags in mail

    
    // if( wp_mail($emailTo, $subject, $mailBody, $headers, $attachments ) ) {
    //     wp_send_json( [
    //         'message' => esc_html__( 'Сообщение принято', 'mk' )
    //     ]);
    // } else {
    //     wp_send_json( [
    //         'message' => esc_html__( 'Отправка не удалась', 'mk' )
    //     ]);
    // }

    // remove_filter( 'wp_mail_content_type', 'set_html_content_type' );  // remove filter to avoid conflicts 

    // if(!empty($attachments)) {
    //     foreach($attachments as $attachment) {
    //         @unlink($attachment); // delete files after sending them
    //     }
    // }

}
add_action("wp_ajax_send_mail", "send_mail");
add_action("wp_ajax_nopriv_send_mail", "send_mail");
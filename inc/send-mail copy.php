<?php 

function send_mail(){

    $admin_email = get_option('admin_email');

    /* Забираем отправленные данные */
    $title = $_POST['title'];
    $name = $_POST['name'];
    $tel = $_POST['tel'];
    $email = $_POST['email'];
    $msg = $_POST['message'];
    // $attachment = $_POST['attachment'];


//     if ( !empty( $_FILES['attachment']['tmp_name'] ) and $_FILES['attachment']['error'] == 0 ) {
//         $filepath = $_FILES['attachment']['tmp_name'];
//         $filename = $_FILES['attachment']['name'];
//       } else {
//         $filepath = '';
//         $filename = '';
//       }


//       $attachments = '';
//   if ( !empty( $filepath ) ) {
//     $fp = fopen($filepath, "r");
//     if ( $fp ) {
//       $content = fread($fp, filesize($filepath));
//       fclose($fp);
//       $attachments .= "--".$boundary."\r\n";
//       $attachments .= "Content-Type: application/octet-stream\r\n";
//       $attachments .= "Content-Transfer-Encoding: base64\r\n";
//       $attachments .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n\r\n";
//       $attachments .= chunk_split(base64_encode($content))."\r\n";
//     }
//   }

    if ( isset( $_FILES ) ) {
        if ( ! function_exists( 'wp_handle_upload' ) ) {
            require_once( ABSPATH . 'wp-admin/includes/image.php' );
	        require_once( ABSPATH . 'wp-admin/includes/file.php' );
	        require_once( ABSPATH . 'wp-admin/includes/media.php' );
        }


        $uploadedfile = $_FILES['file'];

        $upload_overrides = array( 'test_form' => false );

        $movefile = wp_handle_upload( $uploadedfile, $upload_overrides );

        if ( $movefile && ! isset( $movefile['error'] ) ) { 
                $movefile['url'];
        }

        $attachments = array($movefile['file'] );
    }

    // $attachments = array();  // initialize attachment array 
    // $upload_dir = wp_upload_dir();  // look for this function in wordpress documentation at codex 
    // $upload_dir = $upload_dir['path'];


    // if(isset($_FILES['file']['name'])){

    //     /* Getting file name */
    //     $filename = $_FILES['file']['name'];
     
    //     /* Location */
    //     $location = $upload_dir . "/" . $filename;
    //     $imageFileType = pathinfo($location,PATHINFO_EXTENSION);
    //     $imageFileType = strtolower($imageFileType);
     
    //     /* Valid extensions */
    //     $valid_extensions = array("jpg","jpeg","png");
     
    //     $response = 0;
    //     /* Check file extension */
    //     if(in_array(strtolower($imageFileType), $valid_extensions)) {
    //        /* Upload file */
    //        if(move_uploaded_file($_FILES['file']['tmp_name'],$location)){
    //           $response = $location;
    //        }
    //     }
     
    //     $attachments = $response;
    //  }


    // foreach ($_FILES["attachment"]["error"] as $key => $error) {
    //     if ($error == UPLOAD_ERR_OK) {

    //         $tmp_name = $_FILES["attachment"]["tmp_name"][$key]; // Get temp name of uploaded file
    //         $name = time().'_'.$_FILES["attachment"]["name"][$key];  // rename it to whatever
    //         move_uploaded_file($tmp_name, $upload_dir . "/" . $name); // move file to new location 
    //         $attachments[] =  $upload_dir . "/" . $name;  //  push the new uploaded file in attachment array
    //     }
    // }

    
    


    /* Отправляем нам письмо */
    $emailTo = $admin_email;
    $subject = $title;
    $headers = "Content-type: text/html; charset=\"utf-8\"";
    $mailBody = "Имя: $name <br/> Телефон: $tel <br/> Email: $email <br/> Сообщение: $msg ";

    wp_mail($emailTo, $subject, $mailBody, $headers);

    // add_filter( 'wp_mail_content_type', 'set_html_content_type' ); // allow html tags in mail

    
    if( wp_mail($emailTo, $subject, $mailBody, $headers ) ) {
        wp_send_json( [
            'message' => esc_html__( 'Сообщение принято', 'mk' )
        ]);
    } else {
        wp_send_json( [
            'message' => esc_html__( 'Отправка не удалась', 'mk' )
        ]);
    }

    // remove_filter( 'wp_mail_content_type', 'set_html_content_type' );  // remove filter to avoid conflicts 

    // if(!empty($attachments)) {
    //     foreach($attachments as $attachment) {
    //         @unlink($attachment); // delete files after sending them
    //     }
    // }

}
add_action("wp_ajax_send_mail", "send_mail");
add_action("wp_ajax_nopriv_send_mail", "send_mail");
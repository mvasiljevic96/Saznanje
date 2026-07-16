<?php
/**
* Author: Miloš Jevtić
* Email: saznanje@saznanje.rs
* URL: http://saznanje.rs
* Version: 1.0.0 
**/

//vars
$subject = $_POST['subject'];
$to = explode(',', $_POST['to'] );

$from = $_POST['email'];

//data
$msg = "Ime: "  .$_POST['name']    ."<br>\n";
$msg .= "Mejl: "  .$_POST['email']    ."<br>\n";
$msg .= "Naslov poruke: "  .$_POST['web']    ."<br>\n";
$msg .= "Poruka: "  .$_POST['comments']    ."<br>\n";

//Headers
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: <".$from. ">" ;


//send for each mail
foreach($to as $mail){
   mail($mail, $subject, $msg, $headers);
}

?>

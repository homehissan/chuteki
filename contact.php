<?php
//*mail form by website*/

$name = $_POST ['name'];
$email = $_POST ['email'];
$phone = $_POST ['phone'];
$country = $_POST ['country'];
$message = $_POST ['message'];

$email_from = 'teofilo kisanji teachers college';
$email_subject = 'New Message From teofilo kisanji teachers college';
$email_body =	"Name: $name.\n".
				"Email: $email.\n".
				"phone: $phone.\n".
				"country: $country.\n".
				"Message: $message.\n";			

$to ="daudhissan@gmail";
$headers .= "From: $email_from \r\n";
$headers .= "Reply-to: $email \r\n";

mail($to, $email_subject,$email_body, $headers);
header("location: index.html");
echo "Email has been sent. Thank you $name";
?>
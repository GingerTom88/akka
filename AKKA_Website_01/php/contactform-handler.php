<?php

$errors = '';
$myemail = 'info@randrtherapy.com';//--Email to send from

if(empty($_POST['Name'])  || 
   empty($_POST['Email']) || 
   empty($_POST['Message']))
{
    $errors .= "\n Error: all fields are required";
}

$name = $_POST['Name']; 
$honeypot = $_POST['Firstname']; 
$email_address = $_POST['Email']; 
$phone = $_POST['Phone']; 
//$CCform = $_POST['CCform']; 
$message = $_POST['Message']; 

if (!preg_match(
"/^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/i", 
$email_address))
{
    $errors .= "\n Error: Invalid email address";
}

if( empty($errors))
{
	$to = $myemail; 
	$email_subject = "Website Enquiry: $name";
	$email_body = "You have received a new enquiry. ".
	" Here are the details:\n Name: $name \n Phone: $phone \n Email: $email_address \n Message \n $message \n "; 
	
	$headers = "From: $myemail\n";
//	if($_POST['CCform']=='Yes'){$headers .= "Cc: $email_address\n";}
	$headers .= "Reply-To: $email_address";
	
	if( ! empty( $honeypot ) ){
		header('Location: ../index.html');
	}else{
		mail($to,$email_subject,$email_body,$headers);
		echo ("<script LANGUAGE='JavaScript'>
			window.alert('Message sent. We will be in touch soon.');
			window.location.href='../contact.html';
			</script>");
	}
} 
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd"> 
<html>
<head>
	<title>Contact form errors</title>
</head>

<body>
<!-- This page is displayed only if there is some error -->
<?php
echo nl2br($errors);
?>


</body>
</html>
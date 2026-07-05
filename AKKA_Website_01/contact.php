<!doctype html>
<!-- Website Template by freewebsitetemplates.com -->

<?php
$errors = '';
$myemail = 'info@akka.com';//--Email to send from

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
	" Here are the details:\n Name: $name \n Phone: $phone \n Email: $email_address \n Message: \n $message \n "; 
	
	$headers = "From: $myemail\n";
	$headers .= "Reply-To: $email_address";
	
	if( ! empty( $honeypot ) ){
		header('Location: ../index.html');
	}else{
		mail($to,$email_subject,$email_body,$headers);
		echo "<script>
			alert('Thank you for your message. We will be in touch soon.');
			window.location.href='../contact.php';
			</script>";
	}
} 
?>

<html>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Contact - AKKA</title>
    <link rel="icon" href="/images/icon.png">
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link rel="stylesheet" type="text/css" href="css/mobile.css" media="screen and (max-width : 568px)">
	<script type="text/javascript" src="js/mobile.js"></script>
</head>
<body>

	<a href="index.html" class="logo">
			<img src="images/AKKA_logo-01.png" alt="">
		</a>
    <div id="mobile-navigation">
    	Menu
    </div>
    <div id="header">
		<ul id="navigation">
			<li>
				<a href="index.html">home</a>
			</li>
			<li>
				<a href="about.html">about</a>
			</li>
			<li>
				<a href="services.html">services</a>
			</li>
			<li class="selected">
				<a href="contact.php">contact</a>
			</li>
		</ul>
	</div>
	<div id="body">
		<h1><span>Contact</span></h1>
        <div>
            <div id="contactForm">
                <form autocomplete="on" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
                    <label for="Name">Name</label>
                    <input type="text" name="Name" id="Name" value="" required>
                    <input type="text" name="Firstname" value="" id="honey">
                    <label for="Email">Email</label>
                    <input type="Email" name="Email" id="Email" value="" required>
                    <label for="Phone">Phone number</label>
                    <input type="text" name="Phone" id="Phone" value="">
                    <label for="Message">Message</label>
                    <textarea name="Message" id="Message" required></textarea>
                    <input type="submit" name="send" id="contactButton" value="Send">
                </form>
            </div>
		</div>
	</div>
	<div id="footer">
		<div>
			<p>&copy; 2026 by AKKA. All rights reserved.</p>
	</div>
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD']=='POST') {
$name = $_POST['name'];
$email = $_POST['email']; 
$phone =$_POST['phone']; 
$msg=$_POST['msg'];

//Save visitor name and entered message into one variable:
$formcontent=" Name: $name \r\n Phone No: $phone \r\n Email: $email \r\n msg: $msg ";
$recipient = "info@domain.in";
$subject = "Enquiry From LIVING CONCEPTS";
$mailheader = "From: $email\r\n";
$mailheader .= "Reply-To: $email\r\n";
$mailheader .= "MIME-Version: 1.0\r\n";
$mail=mail($recipient, $subject, $formcontent, $mailheader);
if($mail)
	{?><script>alert('Thank you for contacting us');
	  window.location.href='index.html';
	</script>

	<?php }
else
{
{?><script>alert('Cannot send mail');
	  window.location.href='index.html';
	</script>

	<?php }

}
}else {
	{?><script>alert('Cannot send mail');
		  window.location.href='index.html';
		</script>
	
		<?php }
	
	}
?>
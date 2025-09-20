<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $subjectt=$_POST["subject"];
    $message1 = $_POST["message"];

        $recipient = $email; 
        $recipient1 = 'constructionllcsotuba@gmail.com';
        $subject = 'Contact Us Form Information';
        $message = "The credentials you entered are safe with us:\n Name: .$name.\n Email: .$email.\n Phone: .$phone.\n Subject: .$subjectt.\n Message: .$message1";
        $messagee = "A user visited your website:\n Name: .$name.\n Email: .$email.\n Phone: .$phone.\n Subject: .$subjectt.\n Message: .$message1";
        $fromEmail = 'support@sotubaconstructionllc.com'; 
        $fromName = 'Sotuba Construction LLC'; 
    
        $headers = "From: $fromName <$fromEmail>\r\n";
        $headers .= "Reply-To: $fromName <$fromEmail>\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/plain; charset=utf-8\r\n";
    
        if (mail($recipient, $subject, $message, $headers)) {
            mail($recipient1,$subject,$messagee,$headers);
            echo "Email sent successfully!";
            
        } else {
            echo "Failed to send email. Please try again later.";
        }
    }
    ?>
    
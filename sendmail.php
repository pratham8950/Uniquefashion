<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    $to = "prathamsareen786@gmail.com";   // 🔥 PUT YOUR EMAIL HERE

    $email_subject = "New Contact Message: " . $subject;

    $email_body = "You have received a new message.\n\n".
                  "Name: $name\n".
                  "Email: $email\n\n".
                  "Message:\n$message";

    $headers = "From: $email";

    if(mail($to, $email_subject, $email_body, $headers)){
        echo "<script>alert('Message sent successfully!'); window.location.href='contact.php';</script>";
    } else {
        echo "Message sending failed.";
    }

}
?>

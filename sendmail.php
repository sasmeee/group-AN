<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "dev.sasmitha@gmail.com";
    $from = $_POST["email"];
    $message = $_POST["message"];
    $subject = "Contact Form Submission from ANStates";
    $headers = "From: " . $from . "\r\n" .
        "Reply-To: " . $from . "\r\n" .
        "X-Mailer: PHP/" . phpversion();

    if (mail($to, $subject, $message, $headers)) {
        echo "Message sent successfully!";
    } else {
        echo "Message failed to send.";
    }
}

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $name = strip_tags(trim($_POST["name"]));
    $message = strip_tags(trim($_POST["message"]));
    
    // Simple validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($name) || empty($message)) {
        header("../forms/error.html");
        exit;
    }

    // Email settings
    $to = "youremail@example.com"; // CHANGE THIS to your email address
    $subject = "New message from website form";
    $body = "You have received a new message from your website form:\n\n" .
            "Name: $name\n" .
            "Email: $email\n\n" .
            "Message:\n$message\n";
    $headers = "From: $email\r\n" .
               "Reply-To: $email\r\n";

    // Send email
    if (mail($to, $subject, $body, $headers)) {
        header("Location: ../forms/thank-you.html");
        exit;
    } else {
        header("Location: ../forms/error.html");
        exit;
    }
}
?>

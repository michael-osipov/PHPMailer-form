<?php
// Turn on error reporting for debugging
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// These files should be in a PHPMailer directory in the same folder as this script
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

// This will be the response we send back to the javascript
$response = ['success' => false, 'message' => 'An unknown error occurred.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize input data
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? htmlspecialchars(trim($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $response['message'] = 'Please fill in all fields.';
        echo json_encode($response);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format.';
        echo json_encode($response);
        exit;
    }

    $mail = new PHPMailer(true);

    try {
        // IMPORTANT: Server settings for GMAIL
        // You MUST create an "App Password" for your Google account for this to work.
        // 1. Go to your Google Account -> Security.
        // 2. Enable 2-Step Verification.
        // 3. Go to "App passwords", create a new one for "Mail" on "Other", and use the generated password below.
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'YOUR_GMAIL_ADDRESS@gmail.com'; // Your full Gmail address
        $mail->Password   = 'YOUR_GMAIL_APP_PASSWORD'; // The 16-character App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Enable SSL encryption
        $mail->Port       = 465; // TCP port to connect to for SSL

        // --- For debugging SMTP issues ---
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
        // ---------------------------------

        // Recipients
        $mail->setFrom('YOUR_GMAIL_ADDRESS@gmail.com', 'Contact Form'); // This MUST be the same as your sending email
        $mail->addAddress('YOUR_RECIPIENT_EMAIL@example.com', 'Your Name'); // The email address where you want to receive messages
        $mail->addReplyTo($email, $name); // Set the reply-to to the person who filled the form

        // Content
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'New Contact Form Submission: ' . $subject;

        // Create the email body
        $mail->Body    = "<h2>New message from your website contact form</h2>" .
                         "<p><b>Name:</b> " . $name . "</p>" .
                         "<p><b>Email:</b> " . $email . "</p>" .
                         "<p><b>Subject:</b> " . $subject . "</p>" .
                         "<hr>" .
                         "<h3>Message:</h3>" .
                         "<p>" . nl2br($message) . "</p>";
        
        $mail->AltBody = "You have received a new message from your contact form.\n\n" .
                         "Name: " . $name . "\n" .
                         "Email: " . $email . "\n" .
                         "Subject: " . $subject . "\n" .
                         "Message: \n" . $message;

        $mail->send();
        $response['success'] = true;
        $response['message'] = 'Message has been sent successfully!';

    } catch (Exception $e) {
        // Don't expose detailed error messages to the client for security.
        // You can log them to a file instead.
        // error_log("Mailer Error: " . $mail->ErrorInfo);
        $response['message'] = 'Message could not be sent. Please try again later.';
    }

} else {
    $response['message'] = 'Invalid request method.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>

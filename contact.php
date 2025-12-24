<?php

header('Access-Control-Allow-Origin: *');
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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
    $mail->SMTPDebug = 2;  // Показывает детали подключения
    $mail->Debugoutput = function($str, $level) {
        error_log("SMTP Debug: $str");
    };


    try {
        // IMPORTANT: Server settings for YANDEX
        // You may need to create an "App Password" for your Yandex account for this to work, especially if you have 2-Step Verification enabled.
        // 1. Go to your Yandex Account security settings: https://passport.yandex.ru/security
        // 2. Go to "App passwords", create a new one, and give it a name (e.g., "Website Contact Form").
        // 3. Use the generated password in the 'Password' field below.
        $mail->isSMTP();
        $mail->Host       = 'smtp.yandex.ru'; // Yandex SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'address'; // Your full Yandex address
        $mail->Password   = 'Password'; // The App Password you generated
        // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Enable SSL encryption
        // $mail->Port       = 465; // TCP port to connect to for SSL
        // $mail->SMTPSecure = 'ssl';
        // $mail->Port       = 465;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;


        // --- For debugging SMTP issues ---
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER; 
        // ---------------------------------

        // Recipients
        $mail->setFrom('email', 'Contact Form'); // This MUST be the same as your sending email
        $mail->addAddress('email', 'Your Name'); // The email address where you want to receive messages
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
        
        // Автоответ посетителю
        $mail->clearAddresses();
        $mail->addAddress($email, $name);
        $mail->Subject = 'Спасибо за ваше сообщение!';
        $mail->Body = "<p>Здравствуйте, $name!</p><p>Мы получили ваше сообщение и скоро ответим.</p>";
        $mail->send();

    } catch (Exception $e) {
        // Don't expose detailed error messages to the client for security.
        // You can log them to a file instead.
        // error_log("Mailer Error: " . $mail->ErrorInfo);
        // $response['message'] = 'Message could not be sent. Please try again later.';
        $response['message'] = 'Error: ' . $mail->ErrorInfo;
    error_log("PHPMailer Error: " . $mail->ErrorInfo);
    }

} else {
    $response['message'] = 'Invalid request method.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>

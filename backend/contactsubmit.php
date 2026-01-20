<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
include 'config.php';
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$response = [];
$db_success = false;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}
$name          = htmlspecialchars(trim($_POST['name'] ?? $_POST['full_name'] ?? ''), ENT_QUOTES, 'UTF-8');
$email         = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
$phone         = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
$message       = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');
$form_type     = trim($_POST['form_type'] ?? '');
$service       = trim($_POST['service'] ?? '');
$preferredDate = trim($_POST['preferredDate'] ?? '');
$area          = htmlspecialchars(trim($_POST['area'] ?? ''), ENT_QUOTES, 'UTF-8');
$subject       = htmlspecialchars(trim($_POST['subject'] ?? ''), ENT_QUOTES, 'UTF-8'); 

if (empty($name) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $response = ['status' => 'error', 'message' => '❌ Please provide a valid name and email address.'];
} else {
    $stmt = null;
   if ($form_type === 'inquiry') {

        $tableName = 'inquiry';
        $stmt = $conn->prepare("INSERT INTO $tableName (full_name, email, phone, service, preferred_date, message) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssss", $name, $email, $phone, $service, $preferredDate, $message);
        }
    } elseif ($form_type === 'contact') {
        $tableName = 'contact_inquiry';
        $stmt = $conn->prepare("INSERT INTO $tableName (name, email, phone, area, message) VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("sssss", $name, $email, $phone, $area, $message);
        }
    } else {
        $response = ['status' => 'error', 'message' => '❌ Invalid form submission type.'];
    }
    if (isset($stmt) && $stmt !== null) {
        if ($stmt->execute()) {
            $db_success = true;
            $response = ['status' => 'success', 'message' => '✅ Your submission has been saved.'];
        } else {
            $response = ['status' => 'error', 'message' => '❌ DB Error: ' . $conn->error];
        }
        $stmt->close();
    } elseif (!isset($response['status'])) {
        $response = ['status' => 'error', 'message' => '❌ Prepared statement failed to initialize.'];
    }
    if ($db_success || $form_type === 'contact') {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $sender_email = 'amirsaifi637577@gmail.com';
            $app_password = 'qxepoptcflqnadou';
            $admin_recipient = 'your_admin_email@example.com';

            $mail->Username = $sender_email;
            $mail->Password = $app_password;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;
            $mail->SMTPDebug = 0;

            $mail->setFrom($sender_email, 'Website Submission');
            $mail->addAddress($admin_recipient, 'Site Admin');
            $mail->addReplyTo($email, $name);
            if ($form_type === 'inquiry') {
                $mail->Subject = 'New SERVICE INQUIRY from ' . $name;
                $mail->Body = "
                     <h3>New Service Inquiry</h3>
                     <p><b>Name:</b> {$name}</p>
                     <p><b>Email:</b> {$email}</p>
                     <p><b>Phone:</b> {$phone}</p>
                     <p><b>Service Requested:</b> {$service}</p>
                     <p><b>Preferred Date:</b> {$preferredDate}</p>
                     <p><b>Area:</b> {$area}</p>
                     <p><b>Message:</b> {$message}</p>
                 ";
            } elseif ($form_type === 'contact') {
                $mail->Subject = 'New CONTACT MESSAGE: ' . $subject;
                $mail->Body = "
                     <h3>New Contact Message</h3>
                     <p><b>Name:</b> {$name}</p>
                     <p><b>Email:</b> {$email}</p>
                     <p><b>Subject:</b> {$subject}</p>
                     <p><b>Message:</b> {$message}</p>
                 ";
            } else {
                $mail->Subject = 'New Submission (Type Unknown) from ' . $name;
                $mail->Body = "
                     <h3>New Submission (Type Unknown)</h3>
                     <p><b>Name:</b> {$name}</p>
                     <p><b>Email:</b> {$email}</p>
                     <p><b>Message:</b> {$message}</p>
                 ";
            }

            $mail->isHTML(true);
            if (!$mail->send()) {
                $mail_error_msg = '❌ Mail Error: ' . $mail->ErrorInfo;
                if ($response['status'] === 'success') {
                    $response['message'] .= ' (Email failed to send: ' . $mail->ErrorInfo . ')';
                } else {
                    $response['message'] .= ' ' . $mail_error_msg;
                }
            } else {

                if ($response['status'] === 'success') {
                    $response['message'] = '✅ Submission saved and Email sent successfully! We will contact you shortly.';
                } else {

                    $response['message'] = '❌ DB Failed, but Email was sent successfully.';
                    $response['status'] = 'partial_success';
                }
            }
        } catch (Exception $e) {
            $mail_error_msg = '❌ Server Error: ' . $mail->ErrorInfo;
            if ($response['status'] === 'success') {
                $response['message'] .= ' (Server Error: ' . $mail->ErrorInfo . ')';
            } else {
                $response['message'] .= ' ' . $mail_error_msg;
            }
        }
    }
}
header('Content-Type: application/json');
echo json_encode($response);
exit;

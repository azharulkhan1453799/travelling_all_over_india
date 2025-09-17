<?php
// Database credentials
$host = 'localhost';
$db   = 'travel_db';
$user = 'root';
$pass = '';

// Admin email
$admin_email = 'azharkhan1430000@gmail.com';

// Get form data safely
$full_name = $_POST['full_name'] ?? '';
$email     = $_POST['email'] ?? '';
$phone     = $_POST['phone'] ?? '';
$check_in  = $_POST['check_in'] ?? '';
$check_out = $_POST['check_out'] ?? '';
$guests    = $_POST['guests'] ?? '';

// 1. Save to database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("INSERT INTO hotel_bookings (full_name, email, phone, check_in, check_out, guests) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$full_name, $email, $phone, $check_in, $check_out, $guests]);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

// 2. Send emails

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';


function send_email($to, $subject, $body, $replyTo = null) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'azharkhan1430000@gmail.com';
        $mail->Password   = 'dfwd glsj mdmr liuh'; // Use App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html';

        $mail->setFrom('azharkhan1430000@gmail.com', 'Luxury Hotel Booking');
        $mail->addAddress($to);
        if ($replyTo) {
            $mail->addReplyTo($replyTo);
        }
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        echo "Email sent to: $to <br>";
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
    }
}


// Email content
$booking_details = "
  <h2>Booking Confirmation</h2>
  <p>Thank you, <strong>$full_name</strong>, for booking with us.</p>
  <p><strong>Check-in:</strong> $check_in<br>
     <strong>Check-out:</strong> $check_out<br>
     <strong>Guests:</strong> $guests<br>
     <strong>Phone:</strong> $phone</p>
";

$admin_details = "
  <h2>New Booking Received</h2>
  <p><strong>Name:</strong> $full_name<br>
     <strong>Email:</strong> $email<br>
     <strong>Phone:</strong> $phone<br>
     <strong>Check-in:</strong> $check_in<br>
     <strong>Check-out:</strong> $check_out<br>
     <strong>Guests:</strong> $guests</p>
";

// Send to user
send_email($email, 'Your Booking Confirmation', $booking_details, $admin_email);

// Send to admin
send_email($admin_email, 'New Booking Received', $admin_details, $email);

// Redirect or success message
echo "<script>alert('Booking successful! A confirmation email has been sent.'); window.location.href='thankyou1.php';</script>";
?>

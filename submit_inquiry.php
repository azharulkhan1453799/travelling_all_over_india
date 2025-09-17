<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Database connection
$conn = new mysqli("localhost","root","","travel_db");
if ($conn->connect_error) die("DB connection failed: ".$conn->connect_error);

// Form data
$name        = $_POST['name'] ?? '';
$email       = $_POST['email'] ?? '';
$phone       = $_POST['phone'] ?? '';
$travelers   = $_POST['travelers'] ?? '';
$destination = $_POST['destination'] ?? '';
$start_date  = $_POST['start_date'] ?? '';
$end_date    = $_POST['end_date'] ?? '';
$budget      = $_POST['budget'] ?? '';
$travel_class= $_POST['travel_class'] ?? '';
$message     = $_POST['message'] ?? '';

// Insert into database
$stmt = $conn->prepare("INSERT INTO inquiries 
(name,email,phone,travelers,destination,start_date,end_date,budget,travel_class,message) 
VALUES (?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("ssssssssss",$name,$email,$phone,$travelers,$destination,$start_date,$end_date,$budget,$travel_class,$message);
$stmt->execute();

// PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'azharkhan1430000@gmail.com';
    $mail->Password   = 'dfwd glsj mdmr liuh';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Mail to user
    $mail->setFrom('azharkhan1430000@gmail.com','Travel Team');
    $mail->addAddress($email,$name);
    $mail->Subject = "Your Travel Inquiry Received";
    $mail->Body    = "Hello $name,\n\nThank you for your inquiry. Our team will contact you shortly.\n\nRegards,\nTravel Team";
    $mail->send();

    // Mail to admin
    $mail->clearAddresses();
    $mail->addAddress('azharkhan1430000@gmail.com','Admin');
    $mail->Subject = "New Travel Inquiry Submitted";
    $adminMsg = "New inquiry:\nName: $name\nEmail: $email\nPhone: $phone\nDestination: $destination\nTravelers: $travelers\nStart: $start_date\nEnd: $end_date\nBudget: $budget\nClass: $travel_class\nMessage: $message";
    $mail->Body = $adminMsg;
    $mail->send();

    echo "<script>alert('Inquiry submitted successfully!'); window.location.href='inquiry.html';</script>";

} catch (Exception $e) {
    echo "Mailer Error: ".$mail->ErrorInfo;
}
?>

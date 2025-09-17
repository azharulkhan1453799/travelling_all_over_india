<?php
// DB connection
$servername = "localhost";
$username   = "root"; // apna username
$password   = "";     // apna password
$dbname     = "travel_db"; // apna database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("DB Connection Failed: " . $conn->connect_error);
}

// Form data
$name    = $_POST['name'];
$email   = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

// 1️⃣ Save to Database
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $subject, $message);
$stmt->execute();
$stmt->close();

// 2️⃣ Send Email (using PHPMailer)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    // SMTP Config
    $mail->isSMTP();
    $mail->Host       = "smtp.gmail.com"; 
    $mail->SMTPAuth   = true;
    $mail->Username   = "azharkhan1430000@gmail.com"; // apna gmail
    $mail->Password   = "dfwd glsj mdmr liuh";  // Gmail app password
    $mail->SMTPSecure = "tls";
    $mail->Port       = 587;

    // Mail to User
    $mail->setFrom("azharkhan1430000@gmail.com", "TravelX");
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "Thank you for contacting TravelX!";
    $mail->Body    = "
        <h3>Hello $name,</h3>
        <p>Thanks for reaching out. We have received your message and will get back soon.</p>
        <p><b>Your Message:</b> $message</p>
        <br>Regards,<br>TravelX Team
    ";
    $mail->send();

    // Mail to Admin
    $mail->clearAddresses();
    $mail->addAddress("azharkhan1430000@gmail.com", "Admin");
    $mail->Subject = "New Contact Form Submission";
    $mail->Body    = "
        <h3>New Query Received</h3>
        <p><b>Name:</b> $name</p>
        <p><b>Email:</b> $email</p>
        <p><b>Subject:</b> $subject</p>
        <p><b>Message:</b> $message</p>
    ";
    $mail->send();

} catch (Exception $e) {
    echo "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
}

// 3️⃣ Send SMS (Admin)
// Example with Fast2SMS API (free signup required)
$apiKey = "YOUR_FAST2SMS_API_KEY";
$adminPhone = "911234567890";

$smsData = [
    "sender_id" => "TXTIND",
    "message"   => "New contact form submission from $name ($email). Subject: $subject",
    "route"     => "v3",
    "numbers"   => $adminPhone
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://www.fast2sms.com/dev/bulkV2",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($smsData),
    CURLOPT_HTTPHEADER => [
        "authorization: $apiKey",
        "accept: */*",
        "cache-control: no-cache",
        "content-type: application/x-www-form-urlencoded"
    ],
]);

$response = curl_exec($ch);
curl_close($ch);

// Redirect with success
header("Location: thankyou.php");
exit;

?>

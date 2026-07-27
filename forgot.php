<?php 
require "process/dbcontroller.php";
$db = new dbcontroller;

// PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'vendor/autoload.php'; // path autoload

$message = '';

if(isset($_POST['send'])){
    $email = $_POST['email'];

    // Check if email exists
    $check = $db->runQuery("SELECT * FROM user WHERE email='$email'");
    if(!$check){
        $message = "Email not found!";
    } else {
        // Generate random token
        $token = bin2hex(random_bytes(32));
        $created = date("Y-m-d H:i:s");

        // Save token to database
        $insert = $db->runQuery("INSERT INTO password_resets(email, token, created_at) 
                       VALUES('$email', '$token', '$created')");
        if($insert){
            // Reset link
            $resetLink = "https://otojadi.xo.je/reset.php?token=$token";

            // Send email via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->SMTPDebug = 3;
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'otojadi@gmail.com';    // ganti email kamu
                $mail->Password   = 'sycgxvucrohucady';     // ganti App Password (tanpa spasi)
                $mail->SMTPSecure = 'ssl';
                $mail->Port       = 465;

                // Bypass SSL verification (localhost)
                $mail->SMTPOptions = [
                    'ssl' => [
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                        'allow_self_signed' => true
                    ]
                ];

                $mail->setFrom('otojadi@gmail.com', 'otojadi');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Reset Your Password';
                $mail->Body    = "Click the link below to reset your password:<br>
                                  <a href='$resetLink'>$resetLink</a>";

                $mail->send();
                $message = "Reset link has been sent to your email!";
            } catch (Exception $e) {
                $message = "Email could not be sent. Mailer Error: {$mail->ErrorInfo}";
            }

        } else {
            $message = "Failed to save reset token. Check DB connection.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="public/images/logo-otojadi.png" type="image/gif" sizes="16x16">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="css/forgot.css">
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        <p>Enter your email to receive the reset link.</p>

        <form id="forgotForm" method="POST">
            <input type="email" id="email" name="email" placeholder="Your Email" required>
            <button type="submit" name="send">Send Reset Link</button>
        </form>

        <!-- PHP message output -->
        <?php if($message != ''): ?>
            <div id="message" class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <a href="login.php" class="back-login">Back to Login</a>
    </div>
</body>
</html>

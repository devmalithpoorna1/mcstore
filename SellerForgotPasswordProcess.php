<?php
include "connection.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require "mail/PHPMailer.php";
require "mail/SMTP.php";
require "mail/Exception.php";

$SelForEmaill = $_GET["SelForEmaill"];

if (empty($SelForEmaill)) {
    echo ("Please Enter your valide Email Adress");
} else {

    $rs = Database::search("SELECT * FROM `seller` WHERE `email`='$SelForEmaill'");
    $num = $rs->num_rows;
    if ($num > 0) {
        $row = $rs->fetch_assoc();
        $Verificationcode = rand(00000000,99999999);

        Database::iud("UPDATE `seller` SET `Verification_code`='$Verificationcode' WHERE `seller_id`='" . $row["seller_id"] . "'");

        $mail = new PHPMailer(true);
        

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'youremail address';
            $mail->Password = 'app password';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('your email address', 'MC STORE');
            $mail->addAddress($SelForEmaill);

            $mail->isHTML(true);
            $mail->Subject = 'Reset Your Account Password';
            $mail->Body = '<style>
    * {
        padding: 0;
        margin: 0;
        box-sizing: border-box;
    }
</style>
<table style="width: 100%; font-family: sans-serif; background: rgb(255, 255, 255); min-height: 100vh;">
    <tbody>
        <tr>
            <td align="center">
                <table style="max-width: 600px;padding: 10px; border-radius: 10px;" align="center">

                    <tr>
                        <td align="center" style="background: blue;">
                            <h1 style="color: white;">MC STORE</h1>
                            
                        </td>
                    </tr>
                    
                    <tr align="center">
                        
                        <td style="width:100%;" align="center">
                            
                            <hr>
                                <img style="width: 150px;border: 15px double black; border-radius: 50%; box-shadow: 1px 1px 10px blue; text-align: center;"
                                    src="https://ornate-sherbet-3b74fe.netlify.app/MC-LOGO.jpg" alt="" align="center">
                            
                        </td>
                    </tr>
                    <tr>
                        <td align="center">
                            <h3 style="font-size: 2em;">Reset Password</h3>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2>Dear <span style="color: red;">' .$row["first_name"]." ".$row["last_name"].',</span>
                            </h2>
                            <h3>' . $SelForEmaill . '</h3>
                        </td>
                    </tr>
                    <tr>
                    <tr>
                        <td>
                            <p>MC STORE has received a request to reset the password for your account. If you did not
                                request to reset your password, please ignore this email.</p>
                            <p style="color: red;">You can copy the received verification code and click on the "Reset
                                Password" button below to change your password.</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <h2>
                                Your Verification code
                            </h2>
                            <h2
                                style="background: aqua;padding: 10px; color: blue; width: 120px; border-radius: 15px;border: 1px solid blue; font-size:0.9em;">
                                ' . $Verificationcode . '</h2>
                            <h4 style="color: red;">Copy this code</h4>
                            <p>You can reset your password by cliking the button below</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div style="margin-top: 30px; width: 100%;" align="center">
                                <a href="http://localhost/mc_store/SellerResetPassword.php?code=' . $Verificationcode . '"
                                    style="background-image: linear-gradient(30deg, #fffb00 , #00f7ff); color: rgb(0, 0, 0); border-radius: 8px;  text-decoration: none;border: 3px dotted blue; font-weight: 600; box-shadow: 6px 6px 15px black; padding: 20px 100px 20px 100px;">
                                    <span>Reset Password</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>


        </tr>


    </tbody>
</table>';

            $mail->send();
            echo 'An your email has been sent to. If this email address is registered to MC STORE, you\'ll receive instructions on how to set a new password.';
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo ("Seller not found with the given email");
    }
}
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'send_email') {
        $recaptchaToken = $_POST['recaptcha_token'];

        if (isset($recaptchaToken)) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $message = $_POST['message'];
            $recaptcha = $recaptchaToken;
            $secretKey = '6LeiObEqAAAAAO-hPhiVbs2RdDlJEbauak5Hf-iS';

            // The data to send to the Google reCAPTCHA API for validation
            $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
            $recaptchaData = [
                'secret' => $secretKey,
                'response' => $recaptchaToken
            ];


            // Initialize cURL to send request to Google
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $recaptchaUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($recaptchaData));

            // Get the response from Google
            $response = curl_exec($ch);
            curl_close($ch);

            // Decode the JSON response
            $recaptchaResponse = json_decode($response);

            if ($recaptchaResponse->success && $recaptchaResponse->score >= 0.5) {
                function sendEmail($recipientEmail, $subject, $body, $ifEmailFuncIsForRavago)
                {
                    $mail = new PHPMailer(true);
                    $mail->Debugoutput = 'html';

                    try {
                        $mail->isSMTP();
                        $mail->Host = 'smtp-relay.gmail.com';
                        $mail->SMTPAuth = false;
                        $mail->SMTPSecure = 'tls';
                        $mail->Port = 587;

                        $mail->setFrom("no-reply@ravago.com.ph", "Ravago Website");
                        $mail->addAddress($recipientEmail);

                        $mail->isHTML(true);
                        $mail->Subject = $subject;
                        $mail->Body = $body;

                        if ($ifEmailFuncIsForRavago) {
                            if ($mail->send()) {
                                echo json_encode([
                                    'success' => true,
                                    'msg' => "Message sent successfully to Ravago"
                                ]);
                            } else {
                                echo json_encode([
                                    'success' => false,
                                    'msg' => "Message could not be sent'"
                                ]);
                            }
                        } else {
                            $mail->send();
                        }
                    } catch (Exception $e) {
                        echo json_encode([
                            'success' => false,
                            'msg' => "Message could not be sent. Mailer Error: {$mail->ErrorInfo}"
                        ]);
                    }
                }

                sendEmail(
                    "ryan.masungsong@ravago.com.ph",
                    "Costumer Message from $email",
                    "Name: $name<br>Contact number: $phone<br>Email: $email<br>Message: $message",
                    true
                );

                sendEmail(
                    $email,
                    "Ravago Equipment Rentals Inc.",
                    "Name: $name<br>Contact number: $phone<br>Email: $email<br>Message: $message",
                    false
                );

                return;
            } else {
                echo json_encode([
                    'success' => false,
                    'msg' => 'Something went wrong, please refresh the page.'
                ]);
                return;
            }
        } else {
            echo json_encode([
                'status' => false,
                'msg' => 'Something went wrong, please refresh the page.'
            ]);
            return;
        }
    }
}

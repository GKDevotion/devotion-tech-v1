
<?php

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Honeypot spam protection
if (!empty($_POST['website'] ?? '')) {
    header('Location: thank-you.php');
    exit;
}

// Get form values
$name     = trim($_POST['name'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$company  = trim($_POST['company'] ?? '');
$referral = trim($_POST['referral'] ?? '');
$message  = trim($_POST['message'] ?? '');
$privacy  = $_POST['privacy'] ?? '';

// Validate required fields
if (
    $name === '' ||
    $phone === '' ||
    $email === '' ||
    $message === '' ||
    $privacy !== 'Yes'
) {
    http_response_code(400);
    exit('Please complete all required fields.');
}

// Validate lengths
if (
    strlen($name) > 100 ||
    strlen($phone) > 25 ||
    strlen($email) > 254 ||
    strlen($company) > 150 ||
    strlen($referral) > 150 ||
    strlen($message) > 10000
) {
    http_response_code(400);
    exit('Please check the length of your submitted information.');
}

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit('Please enter a valid email address.');
}

// Prevent header injection
if (preg_match('/[\r\n]/', $email)) {
    http_response_code(400);
    exit('Invalid email address.');
}

// Receiver details
$to = 'support@dviinternational.com';
$from = 'support@dviinternational.com';

// Email subject
$subject = 'New Business Enquiry - DVI INTERNATIONAL';

// Escape submitted data
$safeName = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$safePhone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$safeCompany = htmlspecialchars($company ?: 'Not provided', ENT_QUOTES, 'UTF-8');
$safeReferral = htmlspecialchars($referral ?: 'Not provided', ENT_QUOTES, 'UTF-8');
$safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

// Email HTML body
$emailBody = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Business Enquiry</title>
</head>

<body style="font-family:Arial,sans-serif;background:#f5f5f5;padding:20px;">

    <div style="max-width:650px;margin:auto;background:#ffffff;border:1px solid #ddd;">

        <div style="background:#1D3154;padding:25px;color:#ffffff;">
            <h2 style="margin:0;">DVI INTERNATIONAL</h2>
            <p style="margin:8px 0 0;">New Website Business Enquiry</p>
        </div>

        <div style="padding:25px;">

            <h3 style="color:#1D3154;">Enquiry Details</h3>

            <table width="100%" cellpadding="10" cellspacing="0"
                   style="border-collapse:collapse;">

                <tr>
                    <td style="border-bottom:1px solid #eee;"><strong>Name</strong></td>
                    <td style="border-bottom:1px solid #eee;">' . $safeName . '</td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;"><strong>Phone</strong></td>
                    <td style="border-bottom:1px solid #eee;">' . $safePhone . '</td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;"><strong>Email</strong></td>
                    <td style="border-bottom:1px solid #eee;">' . $safeEmail . '</td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;"><strong>Company</strong></td>
                    <td style="border-bottom:1px solid #eee;">' . $safeCompany . '</td>
                </tr>

                <tr>
                    <td style="border-bottom:1px solid #eee;"><strong>Referral Source</strong></td>
                    <td style="border-bottom:1px solid #eee;">' . $safeReferral . '</td>
                </tr>

            </table>

            <h3 style="color:#1D3154;margin-top:25px;">Message</h3>

            <div style="background:#f8f9fa;padding:15px;border-radius:5px;">
                ' . $safeMessage . '
            </div>

            <hr style="border:0;border-top:1px solid #eee;margin-top:25px;">

            <p style="font-size:12px;color:#888;">
                This enquiry was submitted through the DVI INTERNATIONAL website.
            </p>

        </div>
    </div>

</body>
</html>
';

// Email headers
$headers = [];
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/html; charset=UTF-8';
$headers[] = 'From: DVI INTERNATIONAL <' . $from . '>';
$headers[] = 'Reply-To: ' . $email;
$headers[] = 'X-Mailer: PHP/' . phpversion();

// Send email without SMTP
try {

    $sent = mail(
        $to,
        $subject,
        $emailBody,
        implode("\r\n", $headers)
    );

} catch (Throwable $e) {

    $sent = false;

}

// Success / Failure
if ($sent) {

    header('Location: thank-you.php');
    exit;

} else {

    http_response_code(500);

    echo 'Sorry! Your enquiry could not be sent. Please try again later.';

}

?>

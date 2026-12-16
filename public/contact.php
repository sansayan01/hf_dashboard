<?php
/**
 * Humanity Foundation — contact form handler.
 * Receives POST from /contact and emails the message to info@hforg.in.
 */

$to = 'info@hforg.in';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: /contact');
    exit;
}

// Honeypot: silently pretend success for bots.
if (!empty($_POST['website'] ?? '')) {
    header('Location: /contact?status=sent#form');
    exit;
}

$clean = static function ($value): string {
    $value = is_string($value) ? $value : '';
    $value = trim(strip_tags($value));
    $value = str_replace(["\r", "\n"], ' ', $value);
    return $value;
};

$name    = $clean($_POST['name'] ?? '');
$email   = trim((string) ($_POST['email'] ?? ''));
$phone   = $clean($_POST['phone'] ?? '');
$subject = $clean($_POST['subject'] ?? 'General enquiry');
$message = trim(strip_tags((string) ($_POST['message'] ?? '')));

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: /contact?status=error#form');
    exit;
}

if (!preg_match('/^[A-Za-z0-9 .\'\-]{1,100}$/', $subject)) {
    $subject = 'General enquiry';
}

$mailSubject = 'Website enquiry: ' . $subject . ' — ' . $name;

$body = "You have received a new message from the Humanity Foundation website.\n\n"
      . "Name:    {$name}\n"
      . "Email:   {$email}\n"
      . "Phone:   " . ($phone !== '' ? $phone : '—') . "\n"
      . "Subject: {$subject}\n\n"
      . "Message:\n{$message}\n\n"
      . "—\nSent from hforg.in on " . date('d M Y, H:i') . " IST\n";

$headers = [
    'From' => 'Humanity Foundation Website <no-reply@hforg.in>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
    'X-Mailer' => 'PHP/' . phpversion(),
];

$sent = @mail($to, $mailSubject, $body, $headers, '-fno-reply@hforg.in');

header('Location: /contact?status=' . ($sent ? 'sent' : 'error') . '#form');
exit;

<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $email === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?contact=error#contact');
    exit;
}

$to = 'yolandanebdidummy@gmail.com';
$subject = 'New message from Yolanda Nebdi website';
$body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
$headers = [
    'From: ' . $to,
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];

// Best-effort mail; hosting must allow mail()
@mail($to, $subject, $body, implode("\r\n", $headers));

header('Location: index.php?contact=sent#contact');
exit;

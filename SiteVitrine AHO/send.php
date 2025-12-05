<?php
declare(strict_types=1);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Méthode non autorisée.");
}

// ---------- ANTI-SPAM : HONEYPOT ----------
if (!empty($_POST['website'])) {
    http_response_code(400);
    exit("Spam détecté.");
}

// ---------- FONCTION DE NETTOYAGE SÉCURISÉE ----------
function cleanInput(string $input): string {
    // Supprime les sauts de ligne (protection contre l'injection d'en-têtes SMTP)
    $clean = preg_replace('/[\r\n\t]/', ' ', $input);
    // Supprime les espaces multiples
    $clean = preg_replace('/\s+/', ' ', $clean);
    return trim($clean);
}

// ---------- RÉCUPÉRATION ET VALIDATION ----------
$fullName = cleanInput($_POST['fullName'] ?? '');
$company  = cleanInput($_POST['company'] ?? '');
$email    = cleanInput($_POST['email'] ?? '');
$phone    = cleanInput($_POST['phone'] ?? '');
$service  = cleanInput($_POST['service'] ?? '');
$message  = cleanInput($_POST['message'] ?? '');

// Champs obligatoires
if (empty($fullName) || empty($email) || empty($message)) {
    http_response_code(400);
    exit("Veuillez remplir tous les champs obligatoires.");
}

// Validation e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Adresse e-mail invalide.");
}

// Limite la taille du message (anti-abus)
if (strlen($message) > 2000) {
    http_response_code(400);
    exit("Message trop long.");
}

// ---------- PRÉPARATION DE L’E-MAIL ----------
$to = "contact@scibinternational.fr";
$from = "contact@scibinternational.fr"; // ⚠️ Doit exister sur ton hébergeur
$subject = "Nouveau message depuis le formulaire de contact";

$body = "Nouveau message reçu :\n\n";
$body .= "Nom complet : $fullName\n";
$body .= "Entreprise : $company\n";
$body .= "Email : $email\n";
$body .= "Téléphone : $phone\n";
$body .= "Service d'intérêt : $service\n\n";
$body .= "Message :\n$message";

$headers = "From: $from\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

// ---------- ENVOI ----------
if (mail($to, $subject, $body, $headers)) {
    header("HTTP/1.1 303 See Other");
    header("Location: thank-you.html");
    exit();
} else {
    error_log("Échec d'envoi du formulaire de contact | IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'inconnue'));
    http_response_code(500);
    exit("Une erreur interne est survenue. Veuillez réessayer plus tard.");
}
<?php
// Local CLI only; never expose an admin-provisioning endpoint.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/db.php';
$reset = in_array('--reset', $argv, true);
echo $reset ? "Email of existing local account to reset: " : "Email for a new local demo admin: ";
$email = trim((string)fgets(STDIN));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Valid email required.\n");
    exit(1);
}
$password = bin2hex(random_bytes(16));
$hash = password_hash($password, PASSWORD_DEFAULT);
if ($reset) {
    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
    $stmt->bind_param('ss', $hash, $email);
} else {
    $stmt = $conn->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
    $stmt->bind_param('ss', $email, $hash);
}
try {
    $stmt->execute();
    if ($stmt->affected_rows !== 1) {
        fwrite(STDERR, "No account changed. Check the email and database.\n");
        exit(1);
    }
    echo "Local account configured. Store this generated password securely; it is shown only now:\n" . $password . "\n";
} catch (Throwable $error) {
    fwrite(STDERR, "No account changed; verify the schema or whether this account exists.\n");
    exit(1);
}
$stmt->close();
$conn->close();

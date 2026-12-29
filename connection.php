<?php
// Shared bootstrap: database connection, output escaping, CSRF protection, passwords.
// Requires PHP 8.2+ (mysqli::execute_query).
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'edoc';
$dbport = (int)(getenv('DB_PORT') ?: 3306);

try {
    $database = new mysqli($servername, $username, $password, $dbname, $dbport);
    $database->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    error_log('Database connection failed: '.$ex->getMessage());
    http_response_code(500);
    exit('Няма връзка с базата данни.');
}
unset($servername, $username, $password, $dbname, $dbport);

/** Escape a value for HTML output. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_field(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return '<input type="hidden" name="csrf" value="'.$_SESSION['csrf'].'">';
}

/** Check a password; accounts from before hashing still hold plain text. */
function password_matches(string $given, ?string $stored): bool
{
    if ($stored === null || $stored === '') {
        return false;
    }
    if (password_get_info($stored)['algo'] === null) {
        return hash_equals($stored, $given);
    }
    return password_verify($given, $stored);
}

/** Send the visitor to the login page unless they have the given role; returns their email. */
function require_user(string $type): string
{
    if (empty($_SESSION['user']) || ($_SESSION['usertype'] ?? '') !== $type) {
        header('location: ../login.php');
        exit;
    }
    return $_SESSION['user'];
}

// Every POST request that reaches a page using the database must carry the session's token.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST'
    && !(isset($_SESSION['csrf'], $_POST['csrf']) && is_string($_POST['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403);
    exit('Невалидна или изтекла форма. Върнете се назад и опитайте отново.');
}

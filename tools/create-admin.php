<?php
// Command-line only: create or reset a staff login.
//   php tools/create-admin.php <username>     create the login, or reset its password and re-activate it
//   php tools/create-admin.php --hash-only    print a bcrypt hash only (no database), for a phpMyAdmin UPDATE
// The password is typed at the terminal (hidden where the terminal allows), never passed as an argument,
// so it is not kept in shell history. Uses the website's config/database (../newgen-config.php or api/config.php).
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

function ask_hidden(string $prompt): string {
    fwrite(STDERR, $prompt);                                   // prompts on stderr: stdout carries only the result
    $hide = DIRECTORY_SEPARATOR === '/' && function_exists('shell_exec') && stream_isatty(STDIN);
    if ($hide) shell_exec('stty -echo');
    $v = rtrim((string)fgets(STDIN), "\r\n");
    if ($hide) { shell_exec('stty echo'); fwrite(STDERR, "\n"); }
    return $v;
}

function ask_new_password(): string {
    $pw = ask_hidden('New password (min 12 characters): ');
    if (mb_strlen($pw) < 12) { fwrite(STDERR, "Password too short.\n"); exit(1); }
    if ($pw !== trim($pw)) { fwrite(STDERR, "Password must not start or end with a space.\n"); exit(1); }
    if (ask_hidden('Repeat the password: ') !== $pw) { fwrite(STDERR, "Passwords do not match. Nothing changed.\n"); exit(1); }
    return $pw;
}

$arg = $argv[1] ?? '';
if ($arg === '--hash-only') {
    echo password_hash(ask_new_password(), PASSWORD_DEFAULT), "\n";
    exit(0);
}

require __DIR__ . '/../api/bootstrap.php';
$pdo = db();
$q = $pdo->prepare('SELECT id FROM admin_users WHERE username = ?');
$q->execute([$arg]);
$id = $arg === '' ? false : $q->fetchColumn();
// New logins: simple usernames only (no spaces or symbols that are easy to mistype). An existing login,
// whatever its name, can always be reset.
if (!$id && !preg_match('/^[A-Za-z0-9._-]{3,40}$/', $arg)) {
    fwrite(STDERR, "Usage: php tools/create-admin.php <username>   (new usernames: 3-40 letters, digits, . _ -)\n"
                 . "       php tools/create-admin.php --hash-only\n");
    exit(1);
}

$hash = password_hash(ask_new_password(), PASSWORD_DEFAULT);
if ($id) {
    $pdo->prepare('UPDATE admin_users SET password_hash = ?, is_active = 1 WHERE id = ?')->execute([$hash, $id]);
    echo "Password reset for '$arg' (account active).\n";
} else {
    $pdo->prepare('INSERT INTO admin_users (username, password_hash, is_active, created_at) VALUES (?,?,1,?)')->execute([$arg, $hash, time()]);
    echo "Admin '$arg' created.\n";
}
$pdo->prepare("DELETE FROM rate_hits WHERE action = 'login'")->execute();   // clear any lockout from failed attempts

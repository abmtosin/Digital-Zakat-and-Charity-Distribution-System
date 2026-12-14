<?php
session_start();

const ACCESS_CODE  = 'ZakatAdmin@2026';
const ADMIN_DOMAIN = '@zakatcharity.org';
const DEPARTMENTS  = ['Operations', 'Finance', 'Verification'];
const MIN_PASSWORD = 8;

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function account_exists(string $username, string $email): bool
{
    foreach ($_SESSION['users'] ?? [] as $user) {
        if (strcasecmp($user['username'], $username) === 0 || strcasecmp($user['email'], $email) === 0) {
            return true;
        }
    }
    return false;
}

function field(string $name, string $label, string $type, array $old, array $errors): string
{
    $value = $type === 'password' ? '' : e($old[$name] ?? '');
    return "<label for=\"$name\">$label</label>"
         . "<input type=\"$type\" id=\"$name\" name=\"$name\" value=\"$value\">"
         . '<span class="error">' . e($errors[$name] ?? '') . '</span>';
}

function select(string $name, string $label, array $options, array $old, array $errors): string
{
    $html = "<label for=\"$name\">$label</label><select id=\"$name\" name=\"$name\">"
          . '<option value="">-- Select --</option>';
    foreach ($options as $value) {
        $selected = (($old[$name] ?? '') === $value) ? ' selected' : '';
        $html .= '<option value="' . e($value) . "\"$selected>" . e($value) . '</option>';
    }
    return $html . '</select><span class="error">' . e($errors[$name] ?? '') . '</span>';
}

function validate(array $d): array
{
    $errors = [];

    $name = trim($d['full_name'] ?? '');
    if (empty($name)) {
        $errors['full_name'] = 'Full name cannot be empty.';
    } elseif (strlen($name) < 3 || strlen($name) > 60) {
        $errors['full_name'] = 'Full name must be 3 to 60 characters.';
    } elseif (!preg_match("/^[\p{L} .'-]+$/u", $name)) {
        $errors['full_name'] = 'Name may only contain letters, spaces, dots, apostrophes and hyphens.';
    }

    $username = trim($d['username'] ?? '');
    if (empty($username)) {
        $errors['username'] = 'Username cannot be empty.';
    } elseif (!ctype_alnum($username) || strlen($username) < 4 || strlen($username) > 20) {
        $errors['username'] = 'Username must be 4 to 20 letters or digits.';
    }

    $email = trim($d['email'] ?? '');
    if (empty($email)) {
        $errors['email'] = 'Email cannot be empty.';
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address.';
    } elseif (!str_ends_with($email, ADMIN_DOMAIN)) {
        $errors['email'] = 'Admins must use an official ' . ADMIN_DOMAIN . ' email.';
    }

    $password = $d['password'] ?? '';
    if (empty($password)) {
        $errors['password'] = 'Password cannot be empty.';
    } elseif (strlen($password) < MIN_PASSWORD) {
        $errors['password'] = 'Password must be at least ' . MIN_PASSWORD . ' characters.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must include an uppercase letter, a lowercase letter and a number.';
    }

    if (strcmp($password, $d['confirm_password'] ?? '') !== 0) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    if (strcmp(trim($d['access_code'] ?? ''), ACCESS_CODE) !== 0) {
        $errors['access_code'] = 'Invalid admin access code.';
    }

    $staff = trim($d['staff_id'] ?? '');
    if (!str_starts_with($staff, 'ADM-')) {
        $errors['staff_id'] = 'Staff ID must start with ADM-.';
    } elseif (strlen($staff) !== 8 || !ctype_digit(substr($staff, 4))) {
        $errors['staff_id'] = 'Staff ID must end with 4 digits, e.g. ADM-0421.';
    }

    if (!in_array($d['department'] ?? '', DEPARTMENTS, true)) {
        $errors['department'] = 'Please select a valid department.';
    }

    return $errors;
}

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old    = $_POST;
    $errors = validate($_POST);

    if (!$errors && account_exists(trim($_POST['username']), trim($_POST['email']))) {
        $errors['general'] = 'That username or email is already registered.';
    }

    if (!$errors) {
        $_SESSION['users'] ??= [];
        $_SESSION['users'][] = [
            'role'          => 'admin',
            'full_name'     => trim($_POST['full_name']),
            'username'      => trim($_POST['username']),
            'email'         => trim($_POST['email']),
            'password_hash' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'staff_id'      => trim($_POST['staff_id']),
            'department'    => $_POST['department'],
        ];
        header('Location: login.php?registered=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration | Digital Zakat & Charity</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f4; margin: 0; padding: 40px 16px; display: flex; justify-content: center; }
        .box { background: #fff; width: 100%; max-width: 480px; padding: 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-top: 0; color: #1b5e20; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 9px; margin-top: 4px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 6px; }
        .error { color: #c62828; font-size: 13px; min-height: 16px; display: block; }
        .alert { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 10px; }
        .btn { width: 100%; margin-top: 18px; padding: 11px; background: #2e7d32; color: #fff; border: 0; border-radius: 6px; font-size: 16px; cursor: pointer; }
        a { color: #2e7d32; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Admin Registration</h2>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="post" action="register_as_admin.php" novalidate>
            <?= field('full_name', 'Full Name', 'text', $old, $errors) ?>
            <?= field('username', 'Username (4-20 letters or digits)', 'text', $old, $errors) ?>
            <?= field('email', 'Official Email (@zakatcharity.org)', 'email', $old, $errors) ?>
            <?= field('password', 'Password', 'password', $old, $errors) ?>
            <?= field('confirm_password', 'Confirm Password', 'password', $old, $errors) ?>
            <?= field('access_code', 'Admin Access Code', 'password', $old, $errors) ?>
            <?= field('staff_id', 'Staff ID (e.g. ADM-0421)', 'text', $old, $errors) ?>
            <?= select('department', 'Department', DEPARTMENTS, $old, $errors) ?>

            <button class="btn" type="submit">Register</button>
        </form>

        <p>Already registered? <a href="login.php">Log in</a></p>
    </div>
</body>
</html>
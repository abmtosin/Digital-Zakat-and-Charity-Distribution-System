<?php
session_start();

const ROLES = ['admin' => 'Admin', 'donor' => 'Donor', 'beneficiary' => 'Beneficiary'];
const DASHBOARDS = [
    'admin'       => 'register_as_admin.html',
    'donor'       => 'register_as_donor.html',
    'beneficiary' => 'register_as_benificiary.html',
];
const MIN_PASSWORD = 8;

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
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
    foreach ($options as $value => $text) {
        $selected = (($old[$name] ?? '') === $value) ? ' selected' : '';
        $html .= '<option value="' . e($value) . "\"$selected>" . e($text) . '</option>';
    }
    return $html . '</select><span class="error">' . e($errors[$name] ?? '') . '</span>';
}

function validate(array $d): array
{
    $errors = [];
    $identifier = trim($d['identifier'] ?? '');
    $password   = $d['password'] ?? '';
    $role       = $d['role'] ?? '';

    if (empty($identifier)) {
        $errors['identifier'] = 'Username or email cannot be empty.';
    } elseif (str_contains($identifier, '@') && filter_var($identifier, FILTER_VALIDATE_EMAIL) === false) {
        $errors['identifier'] = 'Please enter a valid email address.';
    }

    if (empty($password)) {
        $errors['password'] = 'Password cannot be empty.';
    } elseif (strlen($password) < MIN_PASSWORD) {
        $errors['password'] = 'Password must be at least ' . MIN_PASSWORD . ' characters.';
    }

    if (!array_key_exists($role, ROLES)) {
        $errors['role'] = 'Please select a user category.';
    }

    return $errors;
}

$errors = [];
$old    = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old    = $_POST;
    $errors = validate($_POST);

    if (!$errors) {
        $identifier = trim($_POST['identifier']);
        $found      = null;

        foreach ($_SESSION['users'] ?? [] as $user) {
            $matches = strcasecmp($user['username'], $identifier) === 0
                    || strcasecmp($user['email'], $identifier) === 0;
            if ($matches && $user['role'] === $_POST['role']) {
                $found = $user;
                break;
            }
        }

        if ($found && password_verify($_POST['password'], $found['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name' => $found['full_name'],
                'role' => $found['role'],
            ];
            header('Location: ' . DASHBOARDS[$found['role']]);
            exit;
        }

        $errors['general'] = 'Invalid username/email, password or user category.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In | Digital Zakat & Charity</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f4; margin: 0; padding: 40px 16px; display: flex; justify-content: center; }
        .box { background: #fff; width: 100%; max-width: 480px; padding: 28px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-top: 0; color: #1b5e20; }
        label { display: block; margin-top: 12px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 9px; margin-top: 4px; box-sizing: border-box; border: 1px solid #bbb; border-radius: 6px; }
        .error { color: #c62828; font-size: 13px; min-height: 16px; display: block; }
        .alert { background: #ffebee; color: #c62828; padding: 10px; border-radius: 6px; margin-bottom: 10px; }
        .success { background: #e8f5e9; color: #1b5e20; padding: 10px; border-radius: 6px; margin-bottom: 10px; }
        .btn { width: 100%; margin-top: 18px; padding: 11px; background: #2e7d32; color: #fff; border: 0; border-radius: 6px; font-size: 16px; cursor: pointer; }
        a { color: #2e7d32; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Log In</h2>

        <?php if (isset($_GET['registered'])): ?>
            <div class="success">Registration successful. Please log in.</div>
        <?php endif; ?>

        <?php if (!empty($errors['general'])): ?>
            <div class="alert"><?= e($errors['general']) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <?= select('role', 'User Category', ROLES, $old, $errors) ?>
            <?= field('identifier', 'Username or Email', 'text', $old, $errors) ?>
            <?= field('password', 'Password', 'password', $old, $errors) ?>

            <button class="btn" type="submit">Log In</button>
        </form>

        <p>No account? Register as
            <a href="register_as_admin.php">Admin</a>,
            <a href="register_as_donor.php">Donor</a> or
            <a href="register_as_beneficiaries.php">Beneficiary</a>.
        </p>
    </div>
</body>
</html>
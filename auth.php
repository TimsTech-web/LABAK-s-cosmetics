<?php
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/middleware.php';
require_valid_csrf();

$error = '';
$store = store_read();
$mode = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($action === 'register') {
        $name = trim((string) ($_POST['name'] ?? ''));
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            $error = 'Enter your name, a valid email, and a password of at least 8 characters.';
        } else {
            $accountExists = false;
            foreach ($store['users'] ?? [] as $user) {
                if (($user['email'] ?? '') === $email) {
                    $accountExists = true;
                    break;
                }
            }
            if ($accountExists) {
                $error = 'An account already exists for that email.';
            } else {
                $store['users'][] = ['name' => $name, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'customer'];
                store_write($store);
                session_regenerate_id(true);
                $_SESSION['user'] = ['name' => $name, 'email' => $email, 'role' => 'customer'];
                $_SESSION['last_activity'] = time();
                $_SESSION['session_rotated_at'] = time();
                header('Location: index.php');
                exit;
            }
        }
        $mode = 'register';
    }

    if ($action === 'login') {
        $adminEmail = getenv('LABAK_ADMIN_EMAIL') ?: 'admin@labaks.com';
        $adminPassword = getenv('LABAK_ADMIN_PASSWORD') ?: 'admin123';
        if ($email === strtolower($adminEmail) && hash_equals($adminPassword, $password)) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => 'Administrator', 'email' => $email, 'role' => 'admin'];
            $_SESSION['last_activity'] = time();
            $_SESSION['session_rotated_at'] = time();
            header('Location: admin.php');
            exit;
        }
        $user = null;
        foreach ($store['users'] ?? [] as $candidate) {
            if (($candidate['email'] ?? '') === $email) {
                $user = $candidate;
                break;
            }
        }
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = ['name' => $user['name'], 'email' => $email, 'role' => 'customer'];
            $_SESSION['last_activity'] = time();
            $_SESSION['session_rotated_at'] = time();
            header('Location: index.php');
            exit;
        }
        $error = 'Invalid email or password.';
    }

    if ($action === 'logout') {
        session_destroy();
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Account | Labak's</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-[#F9F5F0] font-[Lato]">
    <main class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:block bg-cover bg-center" style="background-image:linear-gradient(rgba(26,26,26,.35),rgba(26,26,26,.35)),url('image/cosmetics.jpg')">
            <div class="h-full flex items-end p-12 text-white">
                <div><p class="text-[#D4AF37] uppercase tracking-[.3em]">Labak's</p><h1 class="font-serif text-5xl mt-3">Beauty and elegance,<br>curated for you.</h1></div>
            </div>
        </section>
        <section class="flex items-center justify-center p-6">
            <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">
                <a href="index.php" class="text-sm text-gray-500 hover:text-[#D4AF37]"><i class="fa-solid fa-arrow-left mr-2"></i>Back to store</a>
                <h2 class="font-serif text-4xl mt-6"><?= $mode === 'register' ? 'Create account' : 'Welcome back' ?></h2>
                <p class="text-gray-500 mt-2"><?= $mode === 'register' ? 'Join Labak\'s for a personal shopping experience.' : 'Sign in to your customer or administrator account.' ?></p>
                <?php if ($error): ?><div class="mt-5 p-3 rounded bg-red-50 text-red-700 text-sm"><?= esc($error) ?></div><?php endif; ?>
                <form method="post" class="mt-7 space-y-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="<?= esc($mode) ?>">
                    <?php if ($mode === 'register'): ?>
                    <label class="block text-sm font-bold">Full name<input name="name" required class="mt-2 w-full border rounded-lg px-4 py-3"></label>
                    <?php endif; ?>
                    <label class="block text-sm font-bold">Email<input type="email" name="email" required class="mt-2 w-full border rounded-lg px-4 py-3"></label>
                    <label class="block text-sm font-bold">Password<input type="password" name="password" required class="mt-2 w-full border rounded-lg px-4 py-3"></label>
                    <button class="w-full bg-[#1A1A1A] text-white py-3 rounded-lg font-bold hover:bg-[#D4AF37] hover:text-black transition"><?= $mode === 'register' ? 'Register' : 'Login' ?></button>
                </form>
                <p class="text-center text-sm text-gray-500 mt-6">
                    <?= $mode === 'register' ? 'Already have an account?' : 'New to Labak\'s?' ?>
                    <a class="text-[#B5952F] font-bold" href="auth.php?mode=<?= $mode === 'register' ? 'login' : 'register' ?>"><?= $mode === 'register' ? 'Login' : 'Register' ?></a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>

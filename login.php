<?php
/*
 * Full Name: MUHAMMAD AIMAN HAKIM BIN HOSMAN
 * Student Reg. Number: 18DIT25F1010
 * Class: DIT4E
 * Track & Group: SW4_G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */
require_once __DIR__ . '/includes/config.php';

if (!isset($_SESSION['failedAttempts'])) {
    $_SESSION['failedAttempts'] = 0;
}
$error = '';
$waitSeconds = max(0, (int)($_SESSION['loginBlockedUntil'] ?? 0) - time());

if (isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $waitSeconds === 0) {
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $users = require __DIR__ . '/data/users.php';
    $validUser = null;

    foreach ($users as $user) {
        if (hash_equals($user['email'], $email) && password_verify($password, $user['password'])) {
            $validUser = $user;
            break;
        }
    }

    if ($validUser !== null) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'name' => $validUser['name'],
            'email' => $validUser['email']
        ];
        $_SESSION['failedAttempts'] = 0;
        unset($_SESSION['loginBlockedUntil']);
        $_SESSION['lastActivity'] = time();
        header('Location: index.php');
        exit;
    }

    $_SESSION['failedAttempts']++;
    $error = 'Invalid email or password. Please try again.';
    if ($_SESSION['failedAttempts'] >= 3) {
        $_SESSION['loginBlockedUntil'] = time() + 300;
        $waitSeconds = 300;
    }
}

if (isset($_GET['status']) && $_GET['status'] === 'timeout') {
    $error = 'Your session expired after 10 minutes of inactivity. Please log in again.';
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-5" style="max-width: 520px;">
    <h1 class="h3 mb-3">Login to CourtBook</h1>
    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($waitSeconds > 0): ?>
        <div class="alert alert-warning">
            Too many failed attempts. Try again in
            <strong><span id="countdown" data-seconds="<?= $waitSeconds ?>"></span></strong>.
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" type="email" id="email" name="email" required
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" <?= $waitSeconds > 0 ? 'disabled' : '' ?>>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" type="password" id="password" name="password" required <?= $waitSeconds > 0 ? 'disabled' : '' ?>>
        </div>
        <button class="btn btn-primary" type="submit" <?= $waitSeconds > 0 ? 'disabled' : '' ?>>Login</button>
    </form>
</div>
<?php if ($waitSeconds > 0): ?>
<script>
(() => {
    const output = document.getElementById('countdown');
    let remaining = Number(output.dataset.seconds);
    const update = () => {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        output.textContent = `${minutes} minute(s) ${seconds} second(s)`;
        if (remaining > 0) remaining--;
        else window.location.reload();
    };
    update();
    window.setInterval(update, 1000);
})();
</script>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

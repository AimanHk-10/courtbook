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
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$now = time();
$lastActivity = (int)($_SESSION['lastActivity'] ?? $now);
if ($now - $lastActivity > 600) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    session_destroy();
    header('Location: login.php?status=timeout');
    exit;
}
$_SESSION['lastActivity'] = $now;

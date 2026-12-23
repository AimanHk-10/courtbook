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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CourtBook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #262E4D;">
    <div class="container">
        <a class="navbar-brand" href="index.php">CourtBook</a>

        <div class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['user'])): ?>
                <span class="navbar-text me-3">
                    <?= htmlspecialchars($_SESSION['user']['name']) ?>
                </span>
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="booking_form.php">Book</a>
                <a class="nav-link" href="cart.php">Cart</a>
                <a class="nav-link" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="nav-link" href="login.php">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
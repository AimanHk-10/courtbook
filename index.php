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
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/header.php';

$courts = require __DIR__ . '/data/courts.php';
?>
<div class="container py-4">
    <h1 class="mb-3">CourtBook</h1>
    <p>Welcome to the CourtBook booking system.</p>
    <h2 class="h4">Available Courts</h2>
    <div class="row g-3">
        <?php foreach ($courts as $court): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h5"><?= htmlspecialchars($court['name']) ?></h3>
                        <p class="mb-1">Type: <?= htmlspecialchars($court['type']) ?></p>
                        <p class="mb-1">Normal rate: RM<?= number_format($court['normalRate'], 2) ?>/hour</p>
                        <p class="mb-0">Peak rate (17:00–22:00): RM<?= number_format($court['peakRate'], 2) ?>/hour</p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-4">
        <a class="btn btn-primary" href="booking_form.php">Make a Booking</a>
        <a class="btn btn-outline-secondary" href="cart.php">View Cart</a>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

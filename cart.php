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

if (isset($_GET['remove']) && filter_var($_GET['remove'], FILTER_VALIDATE_INT) !== false) {
    $index = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$index])) {
        array_splice($_SESSION['cart'], $index, 1);
    }
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0.0;
foreach ($cart as $item) {
    $total += (float)$item['fee'];
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container py-4">
    <h1 class="h3 mb-3">My Booking Cart</h1>
    <?php if (!$cart): ?>
        <div class="alert alert-info">Your cart is empty.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Court</th><th>Date</th><th>Start</th><th>Hours</th><th>Fee</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $index => $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['courtName']) ?></td>
                            <td><?= htmlspecialchars($item['bookingDate']) ?></td>
                            <td><?= htmlspecialchars($item['startTime']) ?></td>
                            <td><?= (int)$item['hours'] ?></td>
                            <td>RM<?= number_format((float)$item['fee'], 2) ?></td>
                            <td><a class="btn btn-sm btn-danger" href="cart.php?remove=<?= $index ?>">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Total</th><th colspan="2">RM<?= number_format($total, 2) ?></th></tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>
    <a class="btn btn-primary" href="booking_form.php">Add Another Booking</a>
    <a class="btn btn-outline-secondary" href="index.php">Home</a>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
